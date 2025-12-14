<?php
/**
 * View Class for Template Rendering
 */

class View {
    private $template;
    private $data = [];
    private $layout = 'main';

    public function __construct($template, $data = []) {
        $this->template = $template;
        $this->data = $data;
    }

    public function render() {
        extract($this->data);
        
        // Start output buffering for the view content
        ob_start();
        
        // Include the template file
        $templateFile = __DIR__ . '/../../templates/' . str_replace('.', '/', $this->template) . '.php';
        
        if (file_exists($templateFile)) {
            include $templateFile;
        } else {
            echo "<div class='container'><h1>Template not found: {$this->template}</h1></div>";
        }
        
        // Get the template content
        $templateContent = ob_get_clean();
        
        // Start output buffering for the final output
        ob_start();
        
        // Make content available to the layout
        $content = $templateContent;
        
        // Include the layout
        $layoutFile = __DIR__ . '/../../templates/layouts/' . $this->layout . '.php';
        
        if (file_exists($layoutFile)) {
            include $layoutFile;
        } else {
            throw new Exception("Layout file not found: {$this->layout}");
        }
        
        return ob_get_clean();
    }

    public static function make($template, $data = []) {
        return new self($template, $data);
    }

    public function with($key, $value = null) {
        if (is_array($key)) {
            $this->data = array_merge($this->data, $key);
        } else {
            $this->data[$key] = $value;
        }
        return $this;
    }

    public function layout($layout) {
        $this->layout = $layout;
        return $this;
    }

    public function __toString() {
        return $this->render();
    }
}