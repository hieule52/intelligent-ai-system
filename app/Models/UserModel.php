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
    // Lấy full info user (thêm count bạn bè từ friendships)
    public function getFullUser($user_id)
    {
        $stmt = $this->db->prepare("
            SELECT u.id, u.username, u.email, u.avatar, u.created_at,
                   COUNT(f.friend_id) as friend_count
            FROM users u
            LEFT JOIN friendships f ON u.id = f.user_id AND f.status = 'accepted'
            WHERE u.id = ?
            GROUP BY u.id
        ");
        $stmt->execute([$user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update profile (username, email, avatar)
    public function updateProfile($user_id, $username, $email, $avatar = null)
    {
        // Kiểm tra username/email mới (nếu thay đổi, tránh duplicate)
        $current_user = $this->getById($user_id);  // Method cũ
        if ($username !== $current_user['username']) {
            $stmt = $this->db->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
            $stmt->execute([$username, $user_id]);
            if ($stmt->rowCount() > 0) {
                return ['success' => false, 'message' => 'Username đã tồn tại!'];
            }
        }
        if ($email !== $current_user['email']) {
            $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $user_id]);
            if ($stmt->rowCount() > 0) {
                return ['success' => false, 'message' => 'Email đã tồn tại!'];
            }
        }

        // Update
        $sql = "UPDATE users SET username = ?, email = ? WHERE id = ?";
        $params = [$username, $email, $user_id];
        if ($avatar) {
            $sql = "UPDATE users SET username = ?, email = ?, avatar = ? WHERE id = ?";
            $params = [$username, $email, $avatar, $user_id];
        }
        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute($params);

        if ($result) {
            return ['success' => true, 'message' => 'Cập nhật thành công!'];
        } else {
            return ['success' => false, 'message' => 'Lỗi cập nhật!'];
        }
    }
}
