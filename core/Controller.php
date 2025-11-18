<?php

namespace Core;

class Controller
{
    public function view($view, $data = [])
    {
        extract($data);

        $viewPath = __DIR__ . '/../src/Views/' . $view . '.php';
        $layout = __DIR__ . '/../src/Views/layout.php';

        if (!file_exists($viewPath)) {
            die("View não encontrada: $viewPath");
        }

        require $layout;
    }
}
