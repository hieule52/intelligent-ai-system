<?php

namespace App\Core;

class Controller
{
    public function view($path, $data = [])
    {
        extract($data);
        require __DIR__ . "/../Views/" . $path . ".php";
    }
}
