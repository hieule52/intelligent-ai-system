<?php
require_once __DIR__ . '/../../core/Database.php';

class UserModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    // Đăng ký user mới (giữ nguyên)
    public function register($username, $email, $password)
    {
        // Kiểm tra username/email tồn tại
        $stmt = $this->db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'Username hoặc email đã tồn tại!'];
        }

        // Hash password
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Insert user
        $stmt = $this->db->prepare("INSERT INTO users (username, email, password_hash, created_at) VALUES (?, ?, ?, NOW())");
        $result = $stmt->execute([$username, $email, $password_hash]);

        if ($result) {
            $user_id = $this->db->lastInsertId();
            return ['success' => true, 'message' => 'Đăng ký thành công!', 'id' => $user_id];
        } else {
            return ['success' => false, 'message' => 'Lỗi đăng ký!'];
        }
    }

    // Đăng nhập (cập nhật: chỉ dùng email)
    public function login($email, $password)
    {
        $stmt = $this->db->prepare("SELECT id, username, email, password_hash FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            return ['success' => true, 'user' => $user];
        } else {
            return ['success' => false, 'message' => 'Email hoặc mật khẩu sai!'];
        }
    }

    // Lấy user từ ID (giữ nguyên)
    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT id, username, email, avatar FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
