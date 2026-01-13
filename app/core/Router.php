<?php

class Router {

    public function dispatch() {
        // Get route from URL: index.php?url=controller/action
        $url = $_GET['url'] ?? 'home/index';
        $parts = explode('/', $url);

        $controllerName = ucfirst($parts[0]) . 'Controller';
        $method = $parts[1] ?? 'index';

        $controllerFile = __DIR__ . '/../controllers/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            http_response_code(404);
            echo "Controller not found";
            return;
        }

        require_once $controllerFile;
        $controller = new $controllerName();

        if (!method_exists($controller, $method)) {
            http_response_code(404);
            echo "Method not found";
            return;
        }

        call_user_func([$controller, $method]);
    }
}
