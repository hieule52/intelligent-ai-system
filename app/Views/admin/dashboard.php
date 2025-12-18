<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý - AI Study Hub</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/navbar.css">
    <link rel="stylesheet" href="/assets/css/home.css">
    <link rel="stylesheet" href="/assets/css/footer.css">
</head>

<body>
    <?php include __DIR__ . '/../layouts/navbar.php'; ?> <!-- Sửa path: Lên 1 level từ admin/ → Views/layouts/ -->

    <!-- Hero Section (tùy chỉnh cho Admin) -->
    <section class="hero">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h1 class="display-3 fw-bold mb-4">🔧 Trang Quản lý Admin</h1>
                    <p class="fs-4 mb-4">Chào mừng bạn đến với bảng điều khiển quản trị. Quản lý người dùng, nội dung và hơn thế nữa.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="#admin-features" class="cta-button">👑 Bắt đầu quản lý</a>
                        <a href="/profile" class="cta-button secondary">👤 Hồ sơ cá nhân</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section (Admin Tools) -->
    <section class="py-5" style="background: white;">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center mb-5">
                    <h2 class="display-4 fw-bold mb-4">✨ Công cụ quản lý</h2>
                    <p class="fs-5 text-muted">
                        Các tính năng mạnh mẽ để kiểm soát nền tảng một cách dễ dàng
                    </p>
                </div>
            </div>

            <div class="row g-4">
                <!-- Quản lý Users -->
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card h-100">
                        <span class="feature-icon">👥</span>
                        <h3>Quản lý Người dùng</h3>
                        <p>Xem danh sách, chỉnh sửa quyền (Admin/VIP), khóa/mở tài khoản.</p>
                    </div>
                </div>

                <!-- Quản lý Nội dung -->
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card h-100">
                        <span class="feature-icon">📚</span>
                        <h3>Quản lý Nội dung</h3>
                        <p>Kiểm duyệt bài viết, chat, hình ảnh AI; theo dõi hoạt động hệ thống.</p>
                    </div>
                </div>

                <!-- Báo cáo & Thống kê -->
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card h-100">
                        <span class="feature-icon">📊</span>
                        <h3>Báo cáo & Thống kê</h3>
                        <p>Xem dữ liệu sử dụng, phân tích xu hướng, export báo cáo.</p>
                    </div>
                </div>

                <!-- Cài đặt Hệ thống -->
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card h-100">
                        <span class="feature-icon">⚙️</span>
                        <h3>Cài đặt Hệ thống</h3>
                        <p>Quản lý API keys, cấu hình tính năng, backup dữ liệu.</p>
                    </div>
                </div>

                <!-- Hỗ trợ User -->
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card h-100">
                        <span class="feature-icon">🆘</span>
                        <h3>Hỗ trợ Người dùng</h3>
                        <p>Xử lý ticket hỗ trợ, gửi thông báo, theo dõi feedback.</p>
                    </div>
                </div>

                <!-- Bảo mật -->
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card h-100">
                        <span class="feature-icon">🔒</span>
                        <h3>Bảo mật & Log</h3>
                        <p>Xem logs đăng nhập, phát hiện hoạt động đáng ngờ, cấu hình quyền.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section (Admin Stats) -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center mb-5">
                    <h2 class="display-4 fw-bold mb-4">📊 Thống kê hệ thống</h2>
                    <p class="fs-5">Dữ liệu thời gian thực về nền tảng</p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6 text-center">
                    <div class="stat-item">
                        <h3 class="display-3 fw-bold">500+</h3>
                        <p class="fs-5">Người dùng đăng ký</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 text-center">
                    <div class="stat-item">
                        <h3 class="display-3 fw-bold">2K+</h3>
                        <p class="fs-5">Tin nhắn chat</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 text-center">
                    <div class="stat-item">
                        <h3 class="display-3 fw-bold">300+</h3>
                        <p class="fs-5">Hình ảnh AI tạo</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 text-center">
                    <div class="stat-item">
                        <h3 class="display-3 fw-bold">99.9%</h3>
                        <p class="fs-5">Uptime hệ thống</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section (Admin Actions) -->
    <section class="py-5" style="background: white;">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-4 fw-bold mb-4">🎯 Hành động tiếp theo?</h2>
                    <p class="fs-5 text-muted mb-4">
                        Chọn công cụ để bắt đầu quản lý nền tảng ngay hôm nay!
                    </p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <?php if (isset($_SESSION['username'])): ?>
                            <a href="/management/users" class="cta-button">👥 Quản lý Users</a> <!-- Route giả định, thêm sau -->
                            <a href="/management/reports" class="cta-button secondary">📊 Xem báo cáo</a> <!-- Route giả định -->
                        <?php else: ?>
                            <!-- Fallback nếu không login (nhưng controller đã check) -->
                            <a href="/login" class="cta-button">🔐 Đăng nhập để quản lý</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../layouts/footer.php'; ?> <!-- Sửa path tương tự navbar -->

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>