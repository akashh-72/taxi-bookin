<?php
/**
 * Simple Autoloader for PSR-4 compatible class loading
 */

spl_autoload_register(function ($className) {
    // Base directory for namespace prefixes
    $baseDir = __DIR__ . '/../src/';
    
    // Check if class uses namespace
    if (strpos($className, '\\') !== false) {
        $namespace = $className;
        
        // Map namespace to directory
        $namespaceMap = [
            'App\\' => $baseDir,
            'Controllers\\' => $baseDir . 'controllers/',
            'Models\\' => $baseDir . 'models/',
            'Views\\' => $baseDir . 'views/'
        ];
        
        foreach ($namespaceMap as $prefix => $dir) {
            $len = strlen($prefix);
            if (strncmp($prefix, $namespace, $len) !== 0) {
                continue;
            }
            
            $relativeClass = substr($namespace, $len);
            $file = $dir . str_replace('\\', '/', $relativeClass) . '.php';
            
            if (file_exists($file)) {
                require $file;
                return;
            }
        }
    } else {
        // Fallback for non-namespaced classes
        $file = $baseDir . $className . '.php';
        if (file_exists($file)) {
            require $file;
        }
    }
});

// Manual includes for core classes
require_once __DIR__ . '/router.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/helpers.php';