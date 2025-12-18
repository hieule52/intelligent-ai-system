<?php

namespace App\Controllers;

use App\Core\Controller;

class ManagementController extends Controller
{
    public function dashboard()
    {
        if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== 1) {
            $_SESSION['error'] = 'Bạn không có quyền truy cập trang này!';
            return header('Location: /');
        }

        return $this->view("admin/dashboard", [
        ]);
    }
}
