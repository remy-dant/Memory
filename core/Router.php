<?php
class Router {
    public function dispatch($route) {
        $parts = explode('/', trim($route, '/'));
        $controllerName = !empty($parts[0]) ? ucfirst($parts[0]) . 'Controller' : 'GameController';
        $action = $parts[1] ?? 'index';
        $params = array_slice($parts, 2);

        if (!class_exists($controllerName)) {
            http_response_code(404);
            echo "Controller $controllerName not found";
            return;
        }

        $controller = new $controllerName();
        if (!method_exists($controller, $action)) {
            http_response_code(404);
            echo "Action $action not found in $controllerName";
            return;
        }

        call_user_func_array([$controller, $action], $params);
    }
}
