<?php
namespace App\Core;

class Router {
    private $routes = [];
    private $params = [];
    
    public function add($route, $controller, $method = 'index') {
        $this->routes[$route] = [
            'controller' => $controller,
            'method' => $method
        ];
    }
    
    public function dispatch($url) {
        // Limpiar URL
        $url = $this->cleanUrl($url);
        
        // Buscar ruta
        foreach ($this->routes as $route => $config) {
            if ($this->matchRoute($route, $url)) {
                $controllerName = "App\\Controllers\\{$config['controller']}";
                $method = $config['method'];
                
                if (class_exists($controllerName)) {
                    $controller = new $controllerName();
                    if (method_exists($controller, $method)) {
                        return $controller->$method();
                    }
                }
            }
        }
        
        // 404
        $this->notFound();
    }
    
    private function cleanUrl($url) {
        $url = parse_url($url, PHP_URL_PATH);
        $url = str_replace('/admin', '', $url);
        $url = trim($url, '/');
        return $url ?: 'index';
    }
    
    private function matchRoute($route, $url) {
        // Convertir ruta a regex
        $pattern = preg_replace('/\{([a-z]+)\}/', '([^/]+)', $route);
        $pattern = "#^$pattern$#";
        
        if (preg_match($pattern, $url, $matches)) {
            array_shift($matches);
            $this->params = $matches;
            return true;
        }
        
        return $route === $url;
    }
    
    public function getParams() {
        return $this->params;
    }
    
    private function notFound() {
        http_response_code(404);
        require __DIR__ . '/../../views/errors/404.php';
        exit;
    }
}
