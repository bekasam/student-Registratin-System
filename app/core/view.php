<?php

class View {

    public static function render($viewPath, $data = []) {

        // Make array keys available as variables in views
        extract($data);

        $view = __DIR__ . '/../views/' . $viewPath . '.php';

        if (!file_exists($view)) {
            die("View not found: " . $viewPath);
        }

        require __DIR__ . '/../views/layouts/main.php';
    }
}
