<?php

class Router {
    private $routes = [];
    
    public function addRoute($method, $path, $callback) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'callback' => $callback
        ];
    }
    
    public function dispatch() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod && $this->matchPath($route['path'], $requestUri)) {
                return call_user_func($route['callback']);
            }
        }
        
        http_response_code(404);
        echo "页面未找到";
    }
    
    private function matchPath($pattern, $path) {
        $pattern = preg_replace('/\//', '\\/', $pattern);
        $pattern = preg_replace('/\{:([^\}]+)\}/', '(?P<$1>[^\/]+)', $pattern);
        $pattern = '/^' . $pattern . '$/';
        
        return preg_match($pattern, $path, $matches);
    }
}