# VNNews CMS - Hệ Thống Quản Lý Tin Tức & Blog Multi-Author (PHP Thuần MVC + PDO MySQL)

Đồ án học phần **Lập trình Backend 1 (BE1)** — Hệ thống quản lý tin tức & blog nhiều tác giả (**Multi-Author CMS**) xây dựng hoàn chỉnh bằng **100% PHP Thuần (PHP 8.2+ theo kiến trúc MVC tự xây dựng)**, **PDO MySQL (Prepared Statements)**, **Bootstrap 5.3**, **TinyMCE 6** và **Be Vietnam Pro**.

---

## 1. YÊU CẦU HỆ THỐNG

- **XAMPP / Laragon / WAMP**: Có sẵn **Apache** + **PHP >= 8.1** + **MySQL 8.0 / MariaDB 10.4+**
- **PHP Extensions**: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`
- **Không cần cài đặt Composer, Node.js hay bất kỳ Framework bên ngoài nào.**

---

## 2. HƯỚNG DẪN CÀI ĐẶT & CHẠY DỰ ÁN DƯỚI LOCAL

### Cách 1: Chạy trực tiếp trên Apache XAMPP (Khuyên dùng khi báo cáo)
1. Đặt thư mục dự án tại `C:\xampp\htdocs\vnnews`.
2. Mở **XAMPP Control Panel** → Bật **Apache** và **MySQL**.
3. Mở `http://localhost/phpmyadmin`, tạo cơ sở dữ liệu `cms_tin_tuc` (Collation: `utf8mb4_unicode_ci`) và **Import** file [`database/schema.sql`](file:///C:/xampp/htdocs/vnnews/database/schema.sql).
4. Truy cập ngay trên trình duyệt:
   👉 **`http://localhost/vnnews/`**

### Cách 2: Chạy bằng PHP Built-in Server (1 Click)
- Nhấp đúp vào file [`CHAY_PHP_THUAN.bat`](file:///C:/xampp/htdocs/vnnews/CHAY_PHP_THUAN.bat) (hoặc chạy lệnh `php -S 127.0.0.1:8000 router.php`).
- Truy cập: **`http://127.0.0.1:8000`**

---

## 3. PHÂN QUYỀN 3 CẤP (`Admin` / `Author` / `User`) & TÀI KHOẢN DEMO

Hệ thống áp dụng cơ chế phân quyền **RBAC 3 cấp rõ ràng** tại [`core/Auth.php`](file:///C:/xampp/htdocs/vnnews/core/Auth.php):
- **Khách vãng lai (Chưa đăng nhập)**: Chỉ đọc báo, tìm kiếm, xem danh mục/tag. Khi muốn bình luận, hệ thống hiển thị thông báo yêu cầu **Đăng nhập** hoặc **Đăng ký tài khoản Độc giả**.
- **Độc giả (`user`)**: Đăng ký tự do tại `/dang-ky` → Mặc định luôn nhận quyền `user`. Được phép bình luận, trả lời bình luận và cập nhật hồ sơ cá nhân (`/dashboard/profile`). Bị chặn hoàn toàn (`HTTP 403`) nếu cố truy cập trang viết bài hoặc trang quản trị.
- **Tác giả (`author`)**: Không thể tự đăng ký ngoài trang chủ; bắt buộc do **Admin tạo và cấp tài khoản** trong `/dashboard/admin/users`. Được phép viết bài bằng TinyMCE, lưu nháp, gửi duyệt và chỉ được sửa/xóa bài viết của chính mình.
- **Quản trị viên (`admin`)**: Toàn quyền duyệt/từ chối bài viết, quản lý chuyên mục đa cấp, thẻ Tag, bình luận, cấu hình hệ thống và quản lý/cấp quyền tài khoản.

| Vai trò | Họ tên | Email đăng nhập | Mật khẩu | Quyền hạn |
|---|---|---|---|---|
| **Admin** | Nguyễn Trí Phong | `admin@example.com` | `password123` | Quản trị toàn hệ thống, duyệt/từ chối bài, tạo tài khoản Tác giả, quản lý chuyên mục, tag, user, comment |
| **Author 1** | Trần Minh Quân | `author@example.com` | `password123` | Viết bài bằng TinyMCE, tự động lưu nháp 60s, gửi bài chờ duyệt, xem thống kê bài của mình |
| **Author 2** | Lê Hoàng Lan Anh | `author2@example.com` | `password123` | Tác giả chuyên mục Kinh tế số & Fintech |
| **Author 3** | Phạm Quốc Bảo | `author3@example.com` | `password123` | Tác giả chuyên mục Giáo dục & Đời sống |
| **User (Độc giả)** | Độc giả Nguyễn Văn An | `user@example.com` | `password123` | Bình luận bài viết, trả lời bình luận 3 cấp, chỉnh sửa hồ sơ cá nhân |

---

## 4. KIẾN TRÚC THƯ MỤC PHP THUẦN (MVC)

```text
vnnews/
├── index.php                  # Front Controller định tuyến toàn bộ request (Apache .htaccess)
├── router.php                 # Bộ định tuyến cho PHP Built-in Server
├── .htaccess                  # Cấu hình Rewrite URL thân thiện SEO cho Apache XAMPP
├── config/
│   └── database.php           # Kết nối CSDL bằng PDO MySQL (Singleton + UTF8MB4)
├── core/
│   ├── Auth.php               # Xác thực Session, Bcrypt, CSRF Token & Phân quyền RBAC 3 cấp
│   ├── Helpers.php            # Hàm tiện ích (Escape XSS, Slug tiếng Việt, Cắt chuỗi an toàn, Flash message)
│   └── Services.php           # Dịch vụ Lọc XSS (HtmlSanitizer), Đếm View chống F5 (ViewCounter), Upload ảnh
├── controllers/
│   ├── PublicController.php   # Trang chủ, Chuyên mục, Bài viết, Tag, Tìm kiếm FULLTEXT, Gửi bình luận
│   ├── AuthController.php     # Đăng nhập (chống Brute-force 5 lần/phút), Đăng ký Độc giả (user), Đăng xuất
│   ├── AuthorController.php   # Dashboard, CRUD bài viết cá nhân, Autosave AJAX, Hồ sơ cá nhân
│   └── AdminController.php    # Duyệt bài, Quản lý Chuyên mục, Tag, Bình luận, Người dùng, Cài đặt
├── views/                     # Giao diện PHP Native Template chia theo layouts, components, public, auth, dashboard
├── uploads/thumbnails/        # Thư mục lưu trữ ảnh đại diện bài viết (.jpg) và avatar
├── database/schema.sql        # File khởi tạo 7 bảng CSDL và dữ liệu mẫu tiếng Việt
└── bao-cao-do-an/             # Trọn bộ Báo cáo Word, Slide PowerPoint, Kịch bản thuyết trình & Tài liệu Test Case
```

---

## 5. DANH MỤC HỒ SƠ BÁO CÁO & TÀI LIỆU KIỂM THỬ (`bao-cao-do-an/`)

Toàn bộ tài liệu báo cáo, slide thuyết trình và kịch bản kiểm thử đã được đồng bộ 100% theo kiến trúc **PHP Thuần MVC & PDO MySQL**:
- [`bao-cao-do-an/1_Bao_Cao_Do_An_Nhom6_VNNews_CMS.docx`](file:///C:/xampp/htdocs/vnnews/bao-cao-do-an/1_Bao_Cao_Do_An_Nhom6_VNNews_CMS.docx) — Báo cáo đồ án tổng kết hoàn chỉnh.
- [`bao-cao-do-an/2_Slide_Thuyet_Trinh_Nhom6_VNNews_CMS.pptx`](file:///C:/xampp/htdocs/vnnews/bao-cao-do-an/2_Slide_Thuyet_Trinh_Nhom6_VNNews_CMS.pptx) — Slide PowerPoint thuyết trình (16 slides).
- [`bao-cao-do-an/3_Kich_Ban_Thuyet_Trinh_Bo_Tro_PowerPoint_Nhom6.docx`](file:///C:/xampp/htdocs/vnnews/bao-cao-do-an/3_Kich_Ban_Thuyet_Trinh_Bo_Tro_PowerPoint_Nhom6.docx) — Kịch bản lời dẫn thuyết trình chi tiết cho 5 thành viên theo từng slide.
- [`bao-cao-do-an/Tai_Lieu_Kiem_Thu_TestCase_VNNews_CMS.docx`](file:///C:/xampp/htdocs/vnnews/bao-cao-do-an/Tai_Lieu_Kiem_Thu_TestCase_VNNews_CMS.docx) — Tài liệu 25 Test Cases (25/25 PASS) gửi Giảng viên và khách test hệ thống.
