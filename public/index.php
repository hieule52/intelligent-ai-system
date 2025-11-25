<?php
// Autoload composer nếu có
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}

// Load core
require_once __DIR__ . '/../core/Router.php';

// Load routes
require_once __DIR__ . '/../routes/web.php';

// Khởi động router
$router = new Router();
$router->run();
