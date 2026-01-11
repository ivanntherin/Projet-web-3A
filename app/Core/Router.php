<?php
namespace App\Core;

use App\Controllers\HomeController;

class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function resolve()
    {
        $requestUri = $_SERVER['REQUEST_URI'];
        $basePath = dirname($_SERVER['SCRIPT_NAME']);
        
        $basePath = str_replace('\\', '/', $basePath);
        
        if ($basePath !== '/' && strpos($requestUri, $basePath) === 0) {
            $path = substr($requestUri, strlen($basePath));
        } else {
            $path = $requestUri;
        }
        
        $path = parse_url($path, PHP_URL_PATH);
        
        if (empty($path)) {
            $path = '/';
        }

        $method = $_SERVER['REQUEST_METHOD'];

        if (isset($this->routes[$method])) {
            foreach ($this->routes[$method] as $routePath => $handler) {
                
                $pattern = preg_replace('/\{[a-zA-Z0-9_]+\}/', '([^/]+)', $routePath);
                $pattern = "#^" . $pattern . "$#";

                if (preg_match($pattern, $path, $matches)) {
                    array_shift($matches);
                    
                    [$controllerClass, $methodName] = $handler;
                    $controller = new $controllerClass();
                    
                    call_user_func_array([$controller, $methodName], $matches);
                    return;
                }
            }
        }

        (new HomeController())->error404();
    }
}