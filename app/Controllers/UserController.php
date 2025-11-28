<?php
// Không cần session_start() nữa (đã start ở index.php)

require_once __DIR__ . '/../Models/UserModel.php';

class UserController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // Hiển thị form đăng ký (giữ nguyên)
    public function showRegister()
    {
        $error = '';
        require_once __DIR__ . '/../Views/auth/register.php';
    }

    // Xử lý POST đăng ký (cập nhật: thêm flash message và redirect về /login)
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /register');
            return;
        }

        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($email) || empty($password)) {
            $error = 'Vui lòng điền đầy đủ thông tin!';
            require_once __DIR__ . '/../Views/auth/register.php';
            return;
        }

        $result = $this->userModel->register($username, $email, $password);
        if ($result['success']) {
            // Set flash message cho success
            $_SESSION['success'] = 'Đăng ký thành công! Vui lòng đăng nhập để tiếp tục.';
            // Có thể lưu username vào session tạm nếu cần, nhưng không cần thiết
            header('Location: /login');  // Redirect về login với message
            exit;
        } else {
            $error = $result['message'];
            require_once __DIR__ . '/../Views/auth/register.php';
        }
    }

    // Hiển thị form đăng nhập (cập nhật: hiển thị success message nếu có)
    public function showLogin()
    {
        $error = '';
        // Hiển thị success message nếu có (từ register)
        if (isset($_SESSION['success'])) {
            // Có thể pass vào view, nhưng ở đây tôi sẽ handle ở view
        }
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    // Xử lý POST đăng nhập (cập nhật: clear success message sau login)
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /login');
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = 'Vui lòng điền đầy đủ thông tin!';
            require_once __DIR__ . '/../Views/auth/login.php';
            return;
        }

        $result = $this->userModel->login($email, $password);
        if ($result['success']) {
            $_SESSION['user_id'] = $result['user']['id'];
            $_SESSION['username'] = $result['user']['username'];
            // Clear success message nếu có (để không show nữa)
            unset($_SESSION['success']);
            header('Location: /');  // Redirect về home sau thành công
            exit;
        } else {
            $error = $result['message'];
            require_once __DIR__ . '/../Views/auth/login.php';
        }
    }

    // Logout (thêm: clear success nếu có, nhưng không cần)
    public function logout()
    {
        session_destroy();
        header('Location: /');
        exit;
    }
}
