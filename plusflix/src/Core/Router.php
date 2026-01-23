<?php

namespace Core;

class Router {
    protected $routes = [];

    public function add($method, $uri, $controller) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'uri' => $uri,
            'controller' => $controller
        ];
    }
    
    public function get($uri, $controller) {
        $this->add('GET', $uri, $controller);
    }
    
    public function post($uri, $controller) {
        $this->add('POST', $uri, $controller);
    }

    public function resolve() {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];

        // Normalize URI (remove trailing slash unless it's just /)
        if ($uri !== '/' && substr($uri, -1) === '/') {
            $uri = rtrim($uri, '/');
        }

        foreach ($this->routes as $route) {
            if ($route['uri'] === $uri && $route['method'] === $method) {
                return $this->dispatch($route['controller']);
            }
        }
        
        // Handle 404
        http_response_code(404);
        echo "404 Not Found";
    }

    protected function dispatch($controllerAction) {
        // Expected format: ControllerName@methodName
        $parts = explode('@', $controllerAction);
        $controllerName = "Controllers\\" . $parts[0];
        $method = $parts[1] ?? 'index';

        if (class_exists($controllerName)) {
            $controller = new $controllerName();
            if (method_exists($controller, $method)) {
                return $controller->$method();
            }
        }
        
        echo "Controller or method not found: $controllerAction";
    }
}
