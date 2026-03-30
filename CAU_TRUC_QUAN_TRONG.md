# 🏗️ CÁC CẤU TRÚC QUAN TRỌNG TRONG DỰ ÁN

## 📑 MỤC LỤC
1. [Cấu trúc Database](#1-cấu-trúc-database)
2. [Cấu trúc Authentication](#2-cấu-trúc-authentication)
3. [Cấu trúc Booking System](#3-cấu-trúc-booking-system)
4. [Cấu trúc File PHP](#4-cấu-trúc-file-php)
5. [Cấu trúc Session Management](#5-cấu-trúc-session-management)
6. [Cấu trúc Phân quyền](#6-cấu-trúc-phân-quyền)
7. [Cấu trúc Helper Functions](#7-cấu-trúc-helper-functions)

---

## 1. CẤU TRÚC DATABASE

### 1.1. Schema Database

```sql
royal_db
├── users              # Tài khoản hệ thống
├── bookings          # Đặt phòng
├── Phong             # Danh sách phòng
├── promotions        # Khuyến mãi
├── KhachHang         # Khách hàng offline
└── NhanVien          # Nhân viên
```

### 1.2. Bảng USERS - Quan trọng nhất

```sql
CREATE TABLE users (
    user_id VARCHAR(10) PRIMARY KEY,         -- Mã người dùng (tự sinh)
    email VARCHAR(191) UNIQUE NOT NULL,      -- Email đăng nhập
    password VARCHAR(255) NOT NULL,          -- Mật khẩu
    full_name VARCHAR(100),                  -- Họ tên
    role VARCHAR(20) DEFAULT 'user',         -- Vai trò: admin/staff/user
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

**Đặc điểm quan trọng:**
- `user_id`: Tự động sinh bởi trigger (U + random 5 số)
- `role`: Quyết định phân quyền trong hệ thống
- `password`: Hash cho user, plain text cho admin/staff

### 1.3. Bảng BOOKINGS - Trung tâm của hệ thống

```sql
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_dat_phong VARCHAR(20) UNIQUE,         -- OF241224001 (tự động)
    user_id VARCHAR(10),                     -- FK users
    MaPhong VARCHAR(10),                     -- FK Phong
    ngay_checkin DATE,                       -- Ngày nhận phòng
    ngay_checkout DATE,                      -- Ngày trả phòng
    so_khach INT,                            -- Số khách
    ghi_chu TEXT,                            -- Lưu tên khách tại quầy: [KH: Tên]
    tong_tien DECIMAL(12,2),                 -- Tổng tiền
    chi_nhanh ENUM('HCM','HN'),              -- Chi nhánh
    trang_thai VARCHAR(20) DEFAULT 'pending', -- pending/confirmed/cancelled/completed
    ngay_tao DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    CONSTRAINT chk_dates CHECK (ngay_checkout > ngay_checkin)
);
```

**Đặc điểm quan trọng:**
- `ma_dat_phong`: Format đặc biệt OF+YYMMDD+0001 (tự động sinh)
- `ghi_chu`: Lưu tên khách tại quầy với format `[KH: Tên]`
- `trang_thai`: Quyết định trạng thái đơn hàng
- `tong_tien`: Tự động tính = số ngày × đơn giá

### 1.4. Bảng PHONG

```sql
CREATE TABLE Phong (
    MaPhong VARCHAR(10) PRIMARY KEY,
    TenPhong VARCHAR(200) NOT NULL,
    DonGia DECIMAL(12,2) NOT NULL,           -- Giá/đêm (quan trọng để tính tiền)
    SoNguoi INT DEFAULT 2,
    MoTa TEXT,
    HinhAnh VARCHAR(255),
    TrangThai VARCHAR(50) DEFAULT 'Trống'
);
```

**Lưu ý:** `DonGia` là cột quan trọng để tính tổng tiền booking

### 1.5. Foreign Keys & Relationships

```
users (user_id) ←─────┐
                       ├─── bookings
Phong (MaPhong) ←──────┘
```

---

## 2. CẤU TRÚC AUTHENTICATION

### 2.1. File config.php - Kết nối Database

```php
<?php
// Constants
define('DB_HOST','localhost');
define('DB_NAME','royal_db');
define('DB_USER','root');
define('DB_PASS','');
define('BASE_URL', '/Thực tập chuyên ngành/');

// PDO Connection
$pdo = new PDO(
    "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",
    DB_USER, 
    DB_PASS,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);
```

**Quan trọng:**
- Charset `utf8mb4` để hỗ trợ tiếng Việt đầy đủ
- PDO Exception mode để bắt lỗi
- FETCH_ASSOC trả về mảng kết hợp

### 2.2. File functions.php - Helper Functions

```php
<?php
require_once 'config.php';
session_start();

// Kiểm tra đăng nhập
function is_logged_in() {
    return isset($_SESSION['user']);
}

// Lấy thông tin user hiện tại
function current_user() {
    return $_SESSION['user'] ?? null;
}

// Flash message
function set_flash($message, $type = 'info') {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function flash() {
    if(isset($_SESSION['flash'])){
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return "<div class='alert alert-{$flash['type']}'>{$flash['message']}</div>";
    }
    return '';
}
```

**Các hàm quan trọng:**
- `is_logged_in()`: Kiểm tra user đã đăng nhập chưa
- `current_user()`: Lấy thông tin user từ session
- Flash message: Hiển thị thông báo 1 lần

### 2.3. Login Process

```php
// File: login.php
if($_POST) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();
    
    if($user) {
        $valid = false;
        
        // Admin và Staff: Plain text password
        if(in_array($user['role'], ['admin','staff'])) {
            $valid = ($password === $user['password']);
        } 
        // User: Hash password
        else {
            $valid = password_verify($password, $user['password']);
        }
        
        if($valid) {
            $_SESSION['user'] = $user;
            
            // Redirect theo role
            if($user['role'] === 'admin') {
                header('Location: admin/bookings.php');
            } elseif($user['role'] === 'staff') {
                header('Location: staff/dashboard.php');
            } else {
                header('Location: index.php');
            }
            exit;
        }
    }
    
    set_flash('Email hoặc mật khẩu không đúng!', 'danger');
}
```

**Đặc điểm:**
- Phân biệt 2 loại mật khẩu (plain text vs hash)
- Redirect theo role
- Session lưu toàn bộ thông tin user

---

## 3. CẤU TRÚC BOOKING SYSTEM

### 3.1. Tạo mã đặt phòng tự động

```php
// Format: OF + YYMMDD + 0001
$prefix = 'OF' . date('ymd');  // VD: OF241224

// Lấy mã đặt phòng lớn nhất trong ngày
$stmt_max = $pdo->prepare("
    SELECT ma_dat_phong 
    FROM bookings 
    WHERE ma_dat_phong LIKE :prefix 
    ORDER BY ma_dat_phong DESC 
    LIMIT 1
");
$stmt_max->execute([':prefix' => $prefix . '%']);
$last_code = $stmt_max->fetchColumn();

if($last_code) {
    // Lấy 4 số cuối và tăng lên 1
    $last_num = intval(substr($last_code, -4));
    $ma_dat_phong = $prefix . str_pad($last_num + 1, 4, '0', STR_PAD_LEFT);
} else {
    // Chưa có booking nào trong ngày
    $ma_dat_phong = $prefix . '0001';
}

// Kết quả: OF2412240001, OF2412240002, ...
```

**Giải thích:**
- `date('ymd')`: Lấy năm (2 số), tháng, ngày → `241224`
- `MAX` logic: Tránh duplicate khi nhiều request đồng thời
- `str_pad`: Đảm bảo luôn có 4 chữ số

### 3.2. Tính tiền tự động

```php
// Tính số ngày
$date1 = new DateTime($checkin);
$date2 = new DateTime($checkout);
$days = $date1->diff($date2)->days;

// Lấy giá phòng
$stmt_room = $pdo->prepare("SELECT DonGia FROM Phong WHERE MaPhong = :room");
$stmt_room->execute([':room' => $room]);
$room_price = $stmt_room->fetchColumn();

// Tổng tiền
$total = $days * $room_price;
```

**Công thức:** `Tổng tiền = Số ngày × Đơn giá`

### 3.3. Lưu tên khách tại quầy

```php
// Khi thêm booking cho khách tại quầy
$customer_name = trim($_POST['customer_name'] ?? '');
$notes = trim($_POST['notes'] ?? '');

// Thêm tên khách vào ghi chú
if($customer_name) {
    $notes = '[KH: ' . $customer_name . ']' . ($notes ? ' ' . $notes : '');
}

// INSERT vào database
// ...
```

**Format trong database:**
```
ghi_chu: "[KH: Nguyễn Văn A] Khách yêu cầu phòng tầng cao"
```

### 3.4. Hiển thị tên khách

```php
// Khi hiển thị danh sách booking
if (!empty($booking['user_name'])) {
    // Khách đã đăng ký
    echo htmlspecialchars($booking['user_name']);
} elseif (!empty($booking['ghi_chu']) && preg_match('/\[KH:\s*([^\]]+)\]/', $booking['ghi_chu'], $matches)) {
    // Khách tại quầy: Extract tên từ ghi chú
    echo htmlspecialchars(trim($matches[1]));
} else {
    echo 'N/A';
}
```

**Regex giải thích:**
- `/\[KH:\s*([^\]]+)\]/`: Tìm pattern `[KH: ...]`
- `([^\]]+)`: Capture group lấy tên (không chứa `]`)
- `$matches[1]`: Lấy tên từ capture group

---

## 4. CẤU TRÚC FILE PHP

### 4.1. Header.php - Cấu trúc chung

```php
<?php
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Royal Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?=BASE_URL?>assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <!-- Navigation content -->
  <?php if(is_logged_in()): ?>
    <!-- Show user menu -->
    <?php if(current_user()['role'] === 'admin'): ?>
      <a href="<?=BASE_URL?>admin/bookings.php">Quản trị</a>
    <?php elseif(current_user()['role'] === 'staff'): ?>
      <a href="<?=BASE_URL?>staff/dashboard.php">Nhân viên</a>
    <?php else: ?>
      <a href="<?=BASE_URL?>customer/my_bookings.php">Lịch sử đặt phòng</a>
    <?php endif; ?>
  <?php else: ?>
    <!-- Show login/register -->
  <?php endif; ?>
</nav>
<main>
```

**Đặc điểm:**
- Include `functions.php` để có session
- Responsive navigation với Bootstrap
- Role-based menu

### 4.2. Cấu trúc trang Admin/Staff

```php
<?php
require_once __DIR__ . '/../header.php';

// 1. Kiểm tra quyền truy cập
if(!is_logged_in() || !in_array(current_user()['role'] ?? '', ['staff', 'admin'])){
    set_flash('Bạn không có quyền truy cập.', 'danger');
    header('Location: ../index.php'); 
    exit;
}

// 2. Xử lý POST request (thêm, sửa, xóa)
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_POST['add'])) {
        // Logic thêm mới
    }
    
    if(isset($_POST['update'])) {
        // Logic cập nhật
    }
    
    if(isset($_POST['delete'])) {
        // Logic xóa
    }
}

// 3. Lấy dữ liệu từ database
$stmt = $pdo->query("SELECT * FROM table ORDER BY created_at DESC");
$data = $stmt->fetchAll();

?>

<!-- 4. HTML hiển thị -->
<div class="py-4">
  <div class="container-fluid">
    <h3>Tiêu đề trang</h3>
    
    <?=flash()?>
    
    <!-- Form thêm/sửa -->
    <form method="POST">
      <!-- Form fields -->
      <button type="submit" name="add">Thêm</button>
    </form>
    
    <!-- Danh sách dữ liệu -->
    <table class="table">
      <thead>
        <tr>
          <th>Cột 1</th>
          <th>Hành động</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($data as $row): ?>
        <tr>
          <td><?=htmlspecialchars($row['column'])?></td>
          <td>
            <button data-bs-toggle="modal" data-bs-target="#modal<?=$row['id']?>">Chi tiết</button>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
```

**Pattern chung:**
1. Include header
2. Kiểm tra quyền
3. Xử lý POST
4. Query data
5. Hiển thị HTML
6. Include footer

---

## 5. CẤU TRÚC SESSION MANAGEMENT

### 5.1. Session Variables

```php
$_SESSION['user'] = [
    'user_id' => 'U12345',
    'email' => 'admin@royal.com',
    'full_name' => 'Admin',
    'role' => 'admin',
    'created_at' => '2024-12-24 10:00:00'
];
```

### 5.2. Session Lifecycle

```php
// 1. Start session (trong functions.php)
session_start();

// 2. Login - Lưu vào session
$_SESSION['user'] = $user_data;

// 3. Sử dụng trong các trang
if(is_logged_in()) {
    $user = current_user();
    echo "Xin chào, " . $user['full_name'];
}

// 4. Logout - Xóa session
session_destroy();
unset($_SESSION['user']);
```

### 5.3. Flash Messages

```php
// Set message
set_flash('Thêm thành công!', 'success');

// Get and display (chỉ hiển thị 1 lần)
echo flash();
```

**Flow:**
1. Action → Set flash
2. Redirect
3. New page → Display flash
4. Flash tự động xóa

---

## 6. CẤU TRÚC PHÂN QUYỀN

### 6.1. Role-Based Access Control (RBAC)

```php
// Kiểm tra quyền cơ bản
if(!is_logged_in()) {
    // Chưa đăng nhập
    header('Location: login.php');
    exit;
}

// Kiểm tra role cụ thể
$role = current_user()['role'];

if($role === 'admin') {
    // Admin có quyền đầy đủ
}

if($role === 'staff') {
    // Staff có quyền hạn chế
}

if($role === 'user') {
    // User chỉ xem được của mình
}
```

### 6.2. Permission Matrix

| Chức năng | Admin | Staff | User |
|-----------|-------|-------|------|
| Quản lý đặt phòng | ✅ Full | ✅ Limited | ❌ |
| Tạo đặt phòng tại quầy | ✅ | ✅ | ❌ |
| Xác nhận đơn | ✅ | ✅ | ❌ |
| Hủy đơn | ✅ Delete | ✅ Delete | ✅ Own only |
| Quản lý phòng | ✅ CRUD | ✅ Read | ❌ |
| Quản lý khuyến mãi | ✅ CRUD | ✅ Read | ❌ |
| Quản lý người dùng | ✅ CRUD | ❌ | ❌ |
| Thống kê doanh thu | ✅ | ❌ | ❌ |
| Xem lịch sử | ✅ All | ✅ All | ✅ Own |

### 6.3. Implementation

```php
// Admin only
if(current_user()['role'] !== 'admin') {
    set_flash('Bạn không có quyền!', 'danger');
    header('Location: dashboard.php');
    exit;
}

// Admin & Staff
if(!in_array(current_user()['role'], ['admin', 'staff'])) {
    header('Location: ../index.php');
    exit;
}

// Own data only (User)
if(current_user()['role'] === 'user') {
    // Chỉ query dữ liệu của user đó
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE user_id = :uid");
    $stmt->execute([':uid' => current_user()['user_id']]);
}
```

---

## 7. CẤU TRÚC HELPER FUNCTIONS

### 7.1. Security Functions

```php
// Escape HTML để tránh XSS
function h($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Sử dụng
echo h($user_input);  // An toàn với XSS
```

### 7.2. Validation Functions

```php
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validate_date($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

function validate_booking_dates($checkin, $checkout) {
    $date1 = new DateTime($checkin);
    $date2 = new DateTime($checkout);
    $today = new DateTime();
    
    // Check-in phải từ hôm nay trở đi
    if($date1 < $today) {
        return ['valid' => false, 'error' => 'Ngày check-in không hợp lệ'];
    }
    
    // Check-out phải sau check-in
    if($date2 <= $date1) {
        return ['valid' => false, 'error' => 'Ngày check-out phải sau check-in'];
    }
    
    return ['valid' => true];
}
```

### 7.3. Formatting Functions

```php
// Format tiền VNĐ
function format_money($amount) {
    return number_format($amount, 0, ',', '.') . ' VNĐ';
}

// Format ngày
function format_date($date) {
    return date('d/m/Y', strtotime($date));
}

function format_datetime($datetime) {
    return date('d/m/Y H:i', strtotime($datetime));
}

// Tính số ngày
function calculate_nights($checkin, $checkout) {
    $date1 = new DateTime($checkin);
    $date2 = new DateTime($checkout);
    return $date2->diff($date1)->days;
}
```

### 7.4. Query Builders

```php
// Build WHERE clause động
function build_where_clause($filters) {
    $conditions = [];
    $params = [];
    
    if(!empty($filters['search'])) {
        $conditions[] = "(name LIKE :search OR email LIKE :search)";
        $params[':search'] = '%' . $filters['search'] . '%';
    }
    
    if(!empty($filters['status'])) {
        $conditions[] = "status = :status";
        $params[':status'] = $filters['status'];
    }
    
    $where = '';
    if(!empty($conditions)) {
        $where = ' WHERE ' . implode(' AND ', $conditions);
    }
    
    return ['where' => $where, 'params' => $params];
}

// Sử dụng
$filters = ['search' => 'John', 'status' => 'confirmed'];
$query_parts = build_where_clause($filters);

$sql = "SELECT * FROM bookings" . $query_parts['where'];
$stmt = $pdo->prepare($sql);
$stmt->execute($query_parts['params']);
```

---

## 8. CẤU TRÚC QUAN TRỌNG KHÁC

### 8.1. Error Handling

```php
try {
    $pdo->beginTransaction();
    
    // Multiple queries
    $stmt1 = $pdo->prepare("INSERT INTO ...");
    $stmt1->execute($data1);
    
    $stmt2 = $pdo->prepare("UPDATE ...");
    $stmt2->execute($data2);
    
    $pdo->commit();
    
    set_flash('Thành công!', 'success');
} catch(PDOException $e) {
    $pdo->rollBack();
    set_flash('Lỗi: ' . $e->getMessage(), 'danger');
}
```

### 8.2. Pagination Structure

```php
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Count total
$total = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$total_pages = ceil($total / $per_page);

// Get page data
$stmt = $pdo->prepare("
    SELECT * FROM bookings 
    ORDER BY ngay_tao DESC 
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $per_page, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$data = $stmt->fetchAll();
```

### 8.3. File Upload Structure

```php
if(isset($_FILES['image'])) {
    $file = $_FILES['image'];
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if(in_array($ext, $allowed)) {
        $filename = uniqid() . '.' . $ext;
        $upload_path = 'assets/img/' . $filename;
        
        if(move_uploaded_file($file['tmp_name'], $upload_path)) {
            // Save path to database
            $image_path = $upload_path;
        }
    }
}
```

---

## 📊 SƠ ĐỒ KIẾN TRÚC TỔNG QUAN

```
┌─────────────────────────────────────────────────────────────┐
│                       USER INTERFACE                        │
│  (Bootstrap 5, HTML, CSS, JavaScript, Font Awesome)        │
└─────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│                     PHP APPLICATION LAYER                   │
│                                                             │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐    │
│  │   header.php │  │  functions   │  │   footer.php │    │
│  │   (navbar)   │  │  (helpers)   │  │   (scripts)  │    │
│  └──────────────┘  └──────────────┘  └──────────────┘    │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐  │
│  │              BUSINESS LOGIC                         │  │
│  │  • Authentication   • Booking Management            │  │
│  │  • Authorization    • Room Management               │  │
│  │  • Validation       • Customer Management           │  │
│  │  • Calculation      • Promotion Management          │  │
│  └─────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│                      PDO (Database Layer)                   │
│                     (config.php)                            │
└─────────────────────────────────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────┐
│                    MySQL DATABASE (royal_db)                │
│                                                             │
│  users | bookings | Phong | promotions | KhachHang        │
└─────────────────────────────────────────────────────────────┘
```

---

## 🔑 NHỮNG ĐIỂM QUAN TRỌNG CẦN NHỚ

### ✅ Database
1. Charset `utf8mb4` - Bắt buộc cho tiếng Việt
2. Tên cột tiếng Việt: `trang_thai`, `ngay_tao`, không dùng `status`, `created_at`
3. Foreign Keys để đảm bảo tính toàn vẹn

### ✅ Authentication
1. Session-based authentication
2. Password hash cho user, plain text cho admin/staff
3. Role-based redirect sau login

### ✅ Booking System
1. Mã đặt phòng tự động: OF+YYMMDD+0001
2. Tính tiền: số ngày × đơn giá
3. Lưu tên khách tại quầy: `[KH: Tên]` trong ghi_chu

### ✅ Security
1. Always use `htmlspecialchars()` khi hiển thị user input
2. Prepared statements cho SQL queries
3. Session validation trước mọi action
4. CSRF protection (nếu cần thêm)

### ✅ Code Organization
1. Separation of concerns (header, logic, view, footer)
2. Reusable functions trong functions.php
3. Consistent naming conventions
4. Comments cho logic phức tạp

---

## 🎯 KẾT LUẬN

Hiểu rõ các cấu trúc trên sẽ giúp:
- ✅ Bảo trì code dễ dàng
- ✅ Mở rộng tính năng mới
- ✅ Debug lỗi nhanh chóng
- ✅ Bảo mật tốt hơn
- ✅ Performance tối ưu

Những cấu trúc này là nền tảng của toàn bộ hệ thống Royal Hotel! 🚀
