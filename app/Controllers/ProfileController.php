<?php
// Không cần session_start() (đã ở index.php)

require_once __DIR__ . '/../Models/UserModel.php';

class ProfileController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        // Check login
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }

    // Hiển thị profile
    public function index()
    {
        $user_id = $_SESSION['user_id'];
        $user = $this->userModel->getFullUser($user_id);
        if (!$user) {
            header('Location: /');  // Nếu lỗi
            exit;
        }
        // Cập nhật session username nếu thay đổi
        $_SESSION['username'] = $user['username'];
        require_once __DIR__ . '/../Views/profile.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /profile');
            return;
        }

        $user_id = $_SESSION['user_id'];
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $avatar_path = null;  // Path mới

        if (empty($username) || empty($email)) {
            $error = 'Vui lòng điền đầy đủ thông tin!';
            $user = $this->userModel->getFullUser($user_id);
            require_once __DIR__ . '/../Views/profile.php';
            return;
        }

        // Xử lý upload avatar nếu có file
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['avatar'];
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $max_size = 2 * 1024 * 1024;  // 2MB

            if (!in_array($file['type'], $allowed_types)) {
                $error = 'Chỉ chấp nhận file JPG, PNG, GIF!';
                $user = $this->userModel->getFullUser($user_id);
                require_once __DIR__ . '/../Views/profile.php';
                return;
            }

            if ($file['size'] > $max_size) {
                $error = 'File quá lớn! Tối đa 2MB.';
                $user = $this->userModel->getFullUser($user_id);
                require_once __DIR__ . '/../Views/profile.php';
                return;
            }

            // Rename file: user_id_timestamp.ext
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $avatar_path = $user_id . '_' . time() . '.' . $ext;

            // Đường dẫn thư mục upload
            $upload_dir = __DIR__ . '/../../public/assets/avatars/';

            // TỰ TẠO THƯ MỤC NẾU CHƯA CÓ (sửa lỗi chính)
            if (!is_dir($upload_dir)) {
                if (!mkdir($upload_dir, 0755, true)) {
                    $error = 'Không thể tạo thư mục avatars! Kiểm tra quyền thư mục public.';
                    $user = $this->userModel->getFullUser($user_id);
                    require_once __DIR__ . '/../Views/profile.php';
                    return;
                }
            }

            // Debug đường dẫn (TẠM, xóa sau khi test OK)
            // echo "Upload dir: " . $upload_dir . $avatar_path . "<br>";  // Uncomment để test

            // Move file
            if (!move_uploaded_file($file['tmp_name'], $upload_dir . $avatar_path)) {
                $error = 'Lỗi upload file! Kiểm tra quyền thư mục avatars.';
                $user = $this->userModel->getFullUser($user_id);
                require_once __DIR__ . '/../Views/profile.php';
                return;
            }

            // Xóa avatar cũ nếu có
            $old_user = $this->userModel->getById($user_id);
            if ($old_user['avatar'] && file_exists($upload_dir . $old_user['avatar'])) {
                unlink($upload_dir . $old_user['avatar']);
            }
        }

        $result = $this->userModel->updateProfile($user_id, $username, $email, $avatar_path);
        if ($result['success']) {
            $_SESSION['success'] = $result['message'];
            header('Location: /profile');
            exit;
        } else {
            $error = $result['message'];
            $user = $this->userModel->getFullUser($user_id);
            require_once __DIR__ . '/../Views/profile.php';
        }
    }
}
