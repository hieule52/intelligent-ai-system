📦 team-php-intelligent-ai-system-v1
📁 Cấu trúc thư mục
project/
│
├── public/
│ └── index.php # File vào chính (entry point)
│
├── core/
│ ├── Router.php # Bộ định tuyến xử lý URL
│ └── Database.php # Kết nối database (nếu dùng)
│
├── app/
│ ├── Controllers/
│ │ └── HomeController.php
│ └── Views/
│ ├── home.php # Giao diện trang chủ
│ └── about.php # Giao diện trang giới thiệu
│
└── routes/
└── web.php # Định nghĩa tất cả các route của hệ thống

🗄 Import Database (nếu có)

Nếu project có file SQL, hãy import vào phpMyAdmin / MySQL / XAMPP trước khi chạy web.

🚀 Cách chạy project
1️⃣ Bước 1: Mở terminal và di chuyển vào thư mục public/
cd public

2️⃣ Bước 2: Khởi chạy PHP server
php -S localhost:8000

3️⃣ Bước 3: Mở trình duyệt truy cập

👉 http://localhost:8000
