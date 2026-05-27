<?php
class Router {
    private $routes = [];

    public function add($method, $path, $controller, $action) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'controller' => $controller,
            'action' => $action
        ];
    }

    public function dispatch($requestMethod, $requestUri) {
        // Enlève le préfixe du chemin (ex: /backend/index.php)
        $uri = parse_url($requestUri, PHP_URL_PATH);
        $uri = str_replace('/backend/index.php', '', $uri);
        $uri = rtrim($uri, '/');

        foreach ($this->routes as $route) {
            $pattern = preg_replace('#:([\w]+)#', '([^/]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';

            if ($route['method'] === $requestMethod && preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                $controllerName = $route['controller'];
                $actionName = $route['action'];

                require_once __DIR__ . "/../controllers/$controllerName.php";
                $controller = new $controllerName();
                call_user_func_array([$controller, $actionName], $matches);
                return;
            }
        }
        http_response_code(404);
        echo json_encode(['error' => 'Route non trouvée']);
    }
}