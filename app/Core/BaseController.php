<?php

namespace App\Core;

class BaseController
{
    protected function view($path, $data = [])
    {
        global $router;
        extract($data);
        $router = $router ?? null;

        require BASE_PATH . "/app/views/{$path}.php";
    }


    protected function redirect($url)
    {
        header("Location: $url");
        exit;
    }
}
