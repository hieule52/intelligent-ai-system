<?php

//lấy env
use App\Core\Env;

require_once __DIR__ . '/../core/Env.php';
Env::load(__DIR__ . '/../.env');
session_start();
// Autoload nếu dùng composer
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}

// Load Database trước
require_once __DIR__ . '/../core/Database.php';

// Load Router
require_once __DIR__ . '/../core/Router.php';
    
// Tạo router
$router = new Router();

// Load routes (CHÚ Ý: phải gọi sau khi tạo router)
require_once __DIR__ . '/../routes/web.php';

// Run
$router->run();
