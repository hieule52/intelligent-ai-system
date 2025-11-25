<?php

class HomeController
{
    public function index()
    {
        // Có thể thêm logic lấy dữ liệu ở đây
        require_once __DIR__ . '/../Views/home.php';
    }

    // Method để test database (tùy chọn)
    // public function testDB()
    // {
    //     try {
    //         $db = Database::connect();
    //         $stmt = $db->query("SELECT * FROM users LIMIT 5");
    //         $users = $stmt->fetchAll();
    //         echo "<pre>";
    //         print_r($users);
    //         echo "</pre>";
    //     } catch (Exception $e) {
    //         echo "Database error: " . $e->getMessage();
    //     }
    // }
}
