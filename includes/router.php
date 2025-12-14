<?php
/**
 * Simple Router for URL routing
 */

class Router {
    private $routes = [];
    private $middlewares = [];
    private $groupMiddleware = [];

    public function get($path, $handler, $middleware = []) {
        $this->addRoute('GET', $path, $handler, $middleware);
    }

    public function post($path, $handler, $middleware = []) {
        $this->addRoute('POST', $path, $handler, $middleware);
    }

    public function put($path, $handler, $middleware = []) {
        $this->addRoute('PUT', $path, $handler, $middleware);
    }

    public function delete($path, $handler, $middleware = []) {
        $this->addRoute('DELETE', $path, $handler, $middleware);
    }

    public function group($middlewares, $callback) {
        $previousGroup = $this->groupMiddleware;
        $this->groupMiddleware = array_merge($this->groupMiddleware, $middlewares);
        $callback($this);
        $this->groupMiddleware = $previousGroup;
    }

    private function addRoute($method, $path, $handler, $middleware = []) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
            'middleware' => array_merge($this->groupMiddleware, $middleware)
        ];
    }

    public function dispatch($method, $uri) {
        // Remove query string
        $uri = parse_url($uri, PHP_URL_PATH);
        
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            
            $pattern = preg_replace('/\{([^\/]+)\}/', '([^/]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';
            
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                
                // Run middleware
                foreach ($route['middleware'] as $middleware) {
                    if (is_string($middleware) && method_exists($this, $middleware)) {
                        $this->$middleware();
                    } elseif (is_callable($middleware)) {
                        call_user_func($middleware);
                    }
                }
                
                return $this->executeHandler($route['handler'], $matches);
            }
        }
        
        throw new Exception("Route not found: {$method} {$uri}");
    }

    private function executeHandler($handler, $params) {
        if (is_callable($handler)) {
            return call_user_func_array($handler, $params);
        }
        
        if (is_string($handler)) {
            if (strpos($handler, '@') !== false) {
                list($controller, $action) = explode('@', $handler);
                $controllerClass = "Controllers\\{$controller}Controller";
                
                if (class_exists($controllerClass)) {
                    $controllerInstance = new $controllerClass();
                    
                    if (method_exists($controllerInstance, $action)) {
                        return call_user_func_array([$controllerInstance, $action], $params);
                    }
                }
            }
        }
        
        throw new Exception("Invalid handler: " . print_r($handler, true));
    }

    public function getRoutes() {
        return $this->routes;
    }
}