# 📋 HỆ THỐNG QUẢN LÝ KHÁCH SẠN ROYAL HOTEL

## 🎯 TỔNG QUAN DỰ ÁN

**Tên dự án**: Hệ thống quản lý khách sạn Royal Hotel  
**Mục đích**: Quản lý đặt phòng, khách hàng, phòng và khuyến mãi cho khách sạn  
**Ngôn ngữ**: PHP, MySQL, HTML, CSS, JavaScript

---

## 💻 CÔNG NGHỆ SỬ DỤNG

- **Backend**: PHP 8.0+ với PDO
- **Database**: MySQL 8.0+ (royal_db)
- **Frontend**: 
  - Bootstrap 5.3.2
  - Font Awesome 6.4.0
  - CSS tùy chỉnh
- **Server**: WAMP/XAMPP (Apache + MySQL)
- **Charset**: UTF-8 (utf8mb4)

---

## 📁 CẤU TRÚC THỨ MỤC

```
Thực tập chuyên ngành/
│
├── admin/                      # Trang quản trị (Admin)
│   ├── bookings.php            # Quản lý đặt phòng
│   ├── rooms.php               # Quản lý phòng
│   ├── customers.php           # Quản lý khách hàng
│   ├── promotions.php          # Quản lý khuyến mãi
│   └── users.php               # Quản lý người dùng
│
├── staff/                      # Trang nhân viên
│   ├── dashboard.php           # Dashboard nhân viên
│   ├── bookings.php            # Quản lý đặt phòng (Staff)
│   ├── rooms.php               # Xem phòng
│   └── customers.php           # Quản lý khách hàng
│
├── customer/                   # Trang khách hàng
│   ├── book.php                # Đặt phòng
│   └── my_bookings.php         # Lịch sử đặt phòng
│
├── assets/                     # Tài nguyên
│   ├── css/
│   │   └── style.css           # CSS tùy chỉnh
│   └── img/                    # Hình ảnh
│
├── config.php                  # Cấu hình database
├── functions.php               # Các hàm helper
├── db.sql                      # Script tạo database
├── header.php                  # Header chung
├── footer.php                  # Footer chung
├── index.php                   # Trang chủ
├── login.php                   # Đăng nhập
├── register.php                # Đăng ký
├── logout.php                  # Đăng xuất
├── room.php                    # Chi tiết phòng
├── gioithieu.php               # Giới thiệu
└── lienhe.php                  # Liên hệ
```

---

## 🗄️ CƠ SỞ DỮ LIỆU (Database: royal_db)

### Bảng chính:

1. **users** - Quản lý tài khoản
   - `user_id` (PK): Mã người dùng
   - `email`: Email đăng nhập
   - `password`: Mật khẩu (hash cho user, plain text cho admin/staff)
   - `full_name`: Họ tên
   - `role`: Vai trò (admin/staff/user)
   - `created_at`: Ngày đăng ký

2. **bookings** - Quản lý đặt phòng
   - `id` (PK): Mã đặt phòng
   - `ma_dat_phong`: Mã đặt phòng định dạng (OF+YYMMDD+0001)
   - `user_id` (FK): Mã khách hàng
   - `MaPhong` (FK): Mã phòng
   - `ngay_checkin`: Ngày nhận phòng
   - `ngay_checkout`: Ngày trả phòng
   - `so_khach`: Số khách
   - `tong_tien`: Tổng tiền
   - `trang_thai`: Trạng thái (pending/confirmed/cancelled/completed)
   - `ghi_chu`: Ghi chú (lưu tên khách tại quầy: [KH: Tên])
   - `chi_nhanh`: Chi nhánh (HCM/HN)
   - `ngay_tao`: Ngày tạo

3. **Phong** - Danh sách phòng
   - `MaPhong` (PK): Mã phòng
   - `TenPhong`: Tên phòng
   - `DonGia`: Đơn giá/đêm
   - `SoNguoi`: Số người
   - `MoTa`: Mô tả
   - `HinhAnh`: Đường dẫn hình ảnh
   - `TrangThai`: Trạng thái phòng

4. **promotions** - Khuyến mãi
   - `id_km` (PK): Mã khuyến mãi
   - `ma_khuyen_mai`: Mã khuyến mãi
   - `ten_chuong_trinh`: Tên chương trình
   - `phan_tram_giam`: Phần trăm giảm giá
   - `ngay_bat_dau`: Ngày bắt đầu
   - `ngay_ket_thuc`: Ngày kết thúc
   - `trang_thai`: Trạng thái (1: active, 0: inactive)

5. **KhachHang** - Khách hàng offline
6. **NhanVien** - Nhân viên

---

## 👥 PHÂN QUYỀN HỆ THỐNG

### 🔐 **Admin (role='admin')**
Quyền đầy đủ với tất cả tính năng:
- ✅ Quản lý đặt phòng (xem, thêm, sửa, xác nhận, hủy)
- ✅ Quản lý phòng (thêm, sửa, xóa)
- ✅ Quản lý khách hàng (xem thông tin, lịch sử)
- ✅ Quản lý khuyến mãi (thêm, sửa, xóa, kích hoạt)
- ✅ Quản lý người dùng (admin, staff, user)
- ✅ Thống kê doanh thu
- ✅ Tạo đơn đặt phòng cho khách tại quầy

### 👨‍💼 **Staff (role='staff')**
Quyền hạn chế so với Admin:
- ✅ Quản lý đặt phòng (xem, thêm, xác nhận, hủy)
- ✅ Tạo đơn đặt phòng cho khách tại quầy
- ✅ Xem thông tin phòng
- ✅ Quản lý khách hàng (xem thông tin, lịch sử)
- ✅ Xem khuyến mãi (chỉ xem, không chỉnh sửa)
- ❌ Không có quyền thống kê doanh thu
- ❌ Không có quyền quản lý khuyến mãi
- ❌ Không có quyền quản lý người dùng

### 👤 **User/Customer (role='user')**
Quyền khách hàng cơ bản:
- ✅ Đăng ký tài khoản
- ✅ Đăng nhập/Đăng xuất
- ✅ Xem danh sách phòng
- ✅ Đặt phòng online
- ✅ Xem lịch sử đặt phòng của mình
- ✅ Hủy đặt phòng (nếu trạng thái là 'pending')
- ❌ Không thể chỉnh sửa đơn đã xác nhận

---

## 🚀 HƯỚNG DẪN CÀI ĐẶT

### **Bước 1: Cài đặt môi trường**
1. Tải và cài đặt WAMP hoặc XAMPP
2. Khởi động Apache và MySQL từ Control Panel

### **Bước 2: Tạo database**
1. Mở trình duyệt, truy cập: `http://localhost/phpmyadmin`
2. Tạo database mới tên `royal_db`
3. Chọn tab "Import" và import file `db.sql`
   
   **HOẶC**
   
   Chạy SQL trực tiếp:
   ```sql
   -- Mở file db.sql và copy toàn bộ nội dung
   -- Paste vào tab SQL trong phpMyAdmin
   -- Click "Go" để thực thi
   ```

### **Bước 3: Cấu hình ứng dụng**
1. Mở file `config.php`
2. Kiểm tra cấu hình (thường không cần thay đổi):
   ```php
   define('DB_HOST','localhost');
   define('DB_NAME','royal_db');
   define('DB_USER','root');
   define('DB_PASS','');
   define('BASE_URL', '/Thực tập chuyên ngành/');
   ```
3. Nếu thư mục dự án có tên khác, cập nhật `BASE_URL`

### **Bước 4: Truy cập hệ thống**
Mở trình duyệt và truy cập:
```
http://localhost/Thực tập chuyên ngành/
```

---

## 🔑 TÀI KHOẢN MẶC ĐỊNH

### Admin
- **Email**: `admin@royal.com`
- **Password**: `admin123`
- **Quyền**: Toàn quyền quản trị

### Staff
- **Email**: `staff@royal.com`
- **Password**: `staff123`
- **Quyền**: Nhân viên lễ tân

### Khách hàng
- Đăng ký tài khoản mới từ trang chủ
- Hoặc tạo tài khoản test qua trang Register

---

## 📖 HƯỚNG DẪN SỬ DỤNG

### 👤 **DÀNH CHO KHÁCH HÀNG**

#### 1. Đăng ký tài khoản
1. Truy cập trang chủ
2. Click nút "Đăng ký" (góc phải header)
3. Điền thông tin:
   - Email (unique)
   - Mật khẩu
   - Họ tên
4. Click "Đăng ký"

#### 2. Đăng nhập
1. Click nút "Đăng nhập"
2. Nhập email và mật khẩu
3. Click "Đăng nhập"

#### 3. Đặt phòng
1. Tại trang chủ, xem danh sách phòng
2. Click "Đặt ngay" trên phòng muốn đặt
3. Điền thông tin:
   - Ngày nhận phòng (Check-in)
   - Ngày trả phòng (Check-out)
   - Số khách
   - Chi nhánh (HCM/HN)
4. Click "Đặt phòng"
5. Hệ thống tự động tính tiền = Số ngày × Đơn giá

#### 4. Xem lịch sử đặt phòng
1. Sau khi đăng nhập, click nút **"Lịch sử đặt phòng"** (màu vàng) trên header
2. Xem danh sách các đơn đã đặt với thông tin:
   - Mã đặt phòng
   - Phòng đã đặt
   - Ngày nhận/trả
   - Tổng tiền
   - Trạng thái

#### 5. Hủy đặt phòng
1. Tại trang "Lịch sử đặt phòng"
2. Tìm đơn cần hủy (chỉ hủy được đơn có trạng thái "Chờ xác nhận")
3. Click nút "Hủy đặt phòng"
4. Xác nhận hủy

---

### 👨‍💼 **DÀNH CHO NHÂN VIÊN (STAFF)**

#### 1. Đăng nhập
- Email: `staff@royal.com`
- Password: `staff123`

#### 2. Truy cập trang quản lý
- Sau khi đăng nhập, click nút **"Nhân viên"** (màu vàng) trên header
- Hiển thị Dashboard với:
  - Thống kê truy cập nhanh
  - Danh sách đặt phòng gần đây

#### 3. Quản lý đặt phòng
**Đường dẫn**: Dashboard → Quản lý đặt phòng

**Xem danh sách:**
- Hiển thị tất cả đơn đặt phòng
- Tìm kiếm theo: Tên khách, Email, Phòng, Ghi chú
- Lọc theo: Trạng thái, Địa điểm

**Thêm đặt phòng (khách tại quầy):**
1. Click "Thêm đặt phòng" trên cùng
2. Điền thông tin:
   - **Tên khách hàng** (bắt buộc)
   - Chọn phòng
   - Ngày check-in/check-out
   - Số khách
   - Chi nhánh
3. Hệ thống tự động:
   - Tạo mã đặt phòng (OF+YYMMDD+0001)
   - Tính tổng tiền
   - Lưu tên khách vào ghi chú với format: `[KH: Tên]`

**Xử lý đơn đặt phòng:**
- **Xác nhận**: Click nút ✓ (màu xanh) → Chuyển sang "Đã xác nhận"
- **Hủy**: Click nút ✗ (màu đỏ) → Xóa đơn khỏi hệ thống
- **Hoàn thành**: Click nút ✓ (màu xám) → Chuyển sang "Hoàn thành"
- **Chi tiết**: Click icon mắt → Xem đầy đủ thông tin

#### 4. Quản lý khách hàng
**Đường dẫn**: Dashboard → Quản lý khách hàng

**Chức năng:**
- Xem danh sách khách hàng đã đăng ký
- Tìm kiếm theo tên, email
- Xem chi tiết khách hàng:
  - Thông tin cá nhân
  - Tổng tiền phòng đã đặt
  - Lịch sử đặt phòng đầy đủ (bảng chi tiết)

#### 5. Xem phòng
**Đường dẫn**: Dashboard → Xem phòng
- Xem danh sách tất cả phòng
- Thông tin: Tên, giá, số người, mô tả
- **Lưu ý**: Staff chỉ xem, không chỉnh sửa

---

### 🔐 **DÀNH CHO ADMIN**

#### 1. Đăng nhập
- Email: `admin@royal.com`
- Password: `admin123`

#### 2. Truy cập trang quản trị
- Sau khi đăng nhập, click nút **"Quản trị"** (màu vàng) trên header

#### 3. Quản lý đặt phòng
**Giống như Staff** + thêm quyền:
- Chỉnh sửa thông tin đơn đặt phòng
- Xem thống kê chi tiết hơn

#### 4. Quản lý phòng
**Đường dẫn**: Quản trị → Quản lý phòng

**Thêm phòng mới:**
1. Click "Thêm phòng mới"
2. Điền thông tin:
   - Mã phòng (unique)
   - Tên phòng
   - Đơn giá/đêm
   - Số người tối đa
   - Mô tả
   - Upload hình ảnh
3. Click "Lưu"

**Sửa/Xóa phòng:**
- Click "Sửa" để chỉnh sửa thông tin
- Click "Xóa" để xóa phòng (cẩn thận!)

#### 5. Quản lý khách hàng
**Giống như Staff** với đầy đủ quyền

#### 6. Quản lý khuyến mãi
**Đường dẫn**: Quản trị → Quản lý khuyến mãi

**Thêm khuyến mãi:**
1. Click "Thêm khuyến mãi"
2. Điền thông tin:
   - Mã khuyến mãi (unique, VD: SUMMER2024)
   - Tên chương trình
   - Phần trăm giảm (0-100%)
   - Ngày bắt đầu
   - Ngày kết thúc
3. Click "Lưu"

**Kích hoạt/Tắt:**
- Click nút "Kích hoạt" để bật
- Click nút "Tắt" để vô hiệu hóa

**Lưu ý**: Staff chỉ xem, không chỉnh sửa khuyến mãi

#### 7. Quản lý người dùng
**Đường dẫn**: Quản trị → Quản lý người dùng

**Chức năng:**
- Xem tất cả user (admin, staff, customer)
- Thêm admin/staff mới
- Sửa thông tin người dùng
- Phân quyền (admin/staff/user)
- Xóa tài khoản

---

## ⚙️ TÍNH NĂNG NỔI BẬT

### 1. **Mã đặt phòng tự động**
- Format: `OF` + `YYMMDD` + `0001`
- VD: `OF2412240001` (Đặt phòng ngày 24/12/2024, số thứ tự 0001)
- Tự động tăng số thứ tự trong ngày

### 2. **Tính tiền tự động**
```
Tổng tiền = Số ngày × Đơn giá phòng
```
- Số ngày = Ngày checkout - Ngày checkin
- Hiển thị chi tiết trong lịch sử

### 3. **Đặt phòng khách tại quầy**
- Nhân viên nhập tên khách hàng
- Hệ thống lưu vào `ghi_chu` với format: `[KH: Tên khách hàng]`
- Hiển thị đúng tên khách trong danh sách

### 4. **Tìm kiếm thông minh**
- Tìm theo tên, email, phòng
- Tìm cả tên khách tại quầy (trong ghi chú)
- Lọc theo trạng thái, địa điểm

### 5. **Lịch sử đặt phòng chi tiết**
- Khách hàng: Xem lịch sử đơn của mình
- Staff/Admin: Xem lịch sử của từng khách hàng
- Hiển thị đầy đủ: Mã, phòng, ngày, tiền, trạng thái

### 6. **Phân quyền rõ ràng**
- Mỗi role có quyền riêng
- Bảo mật tốt, không cho phép truy cập trái phép

### 7. **UI Responsive**
- Bootstrap 5 responsive
- Hoạt động tốt trên mobile, tablet, desktop
- Font Awesome icons đẹp mắt

---

## 🎨 GIAO DIỆN

### Trang chủ
- Hero banner với CTA
- Danh sách phòng nổi bật
- Footer với thông tin liên hệ

### Dashboard Admin/Staff
- Truy cập nhanh
- Thống kê tổng quan
- Danh sách đặt phòng gần đây

### Trang quản lý
- Table view với pagination
- Search & Filter
- Action buttons (Sửa, Xóa, Chi tiết)
- Modal cho chi tiết/thêm mới

---

## 🔧 XỬ LÝ LỖI THƯỜNG GẶP

### 1. Không kết nối được database
**Lỗi**: `Database connection failed`

**Giải pháp:**
- Kiểm tra MySQL đã chạy chưa
- Kiểm tra thông tin trong `config.php`
- Đảm bảo database `royal_db` đã được tạo

### 2. Lỗi 404 Not Found
**Giải pháp:**
- Kiểm tra `BASE_URL` trong `config.php`
- Đảm bảo thư mục đúng tên: `Thực tập chuyên ngành`

### 3. Không hiển thị hình ảnh phòng
**Giải pháp:**
- Kiểm tra đường dẫn trong `assets/img/`
- Upload lại hình ảnh
- Kiểm tra quyền thư mục

### 4. Lỗi "Undefined array key"
**Nguyên nhân:** Tên cột database không khớp

**Giải pháp:**
- Kiểm tra tên cột trong database
- Sử dụng đúng tên cột tiếng Việt:
  - `trang_thai` (không phải `status`)
  - `ngay_tao` (không phải `created_at`)
  - `DonGia` (không phải `Gia`)

### 5. Không thể đăng nhập
**Giải pháp:**
- Kiểm tra tài khoản mặc định
- Admin/Staff: Mật khẩu plain text
- User: Mật khẩu hash (PASSWORD_DEFAULT)

---

## 📊 LUỒNG HOẠT ĐỘNG

### Luồng đặt phòng của khách hàng
```
1. Khách truy cập trang chủ
2. Xem danh sách phòng
3. Click "Đặt ngay"
4. Đăng nhập (nếu chưa)
5. Điền thông tin đặt phòng
6. Xác nhận → Tạo đơn (trạng thái: pending)
7. Nhân viên/Admin xác nhận → Chuyển sang confirmed
8. Khách đến nhận phòng
9. Hoàn thành → Chuyển sang completed
```

### Luồng xử lý của nhân viên
```
1. Khách đến quầy
2. Nhân viên đăng nhập
3. Truy cập "Quản lý đặt phòng"
4. Click "Thêm đặt phòng"
5. Nhập tên khách + thông tin phòng
6. Hệ thống tạo mã đặt phòng tự động
7. Tạo đơn (trạng thái: pending)
8. Xác nhận ngay → confirmed
9. Khách thanh toán và nhận phòng
```

---

## 📞 HỖ TRỢ

Nếu gặp vấn đề trong quá trình sử dụng:
1. Kiểm tra lại các bước cài đặt
2. Xem phần "Xử lý lỗi thường gặp"
3. Kiểm tra log lỗi trong PHP error log
4. Liên hệ người phát triển dự án

---

## 📝 GHI CHÚ

- Dự án sử dụng PHP session để quản lý đăng nhập
- Mật khẩu admin/staff là plain text (không hash) để dễ quản lý
- Mật khẩu user được hash bằng `password_hash()`
- Database sử dụng charset utf8mb4 để hỗ trợ tiếng Việt đầy đủ
- BASE_URL phải có dấu `/` ở đầu và cuối

---

## 🎉 KẾT LUẬN

Hệ thống Royal Hotel là một ứng dụng quản lý khách sạn đầy đủ với:
- ✅ Giao diện thân thiện, dễ sử dụng
- ✅ Phân quyền rõ ràng cho từng vai trò
- ✅ Tính năng đặt phòng online/offline
- ✅ Quản lý khách hàng hiệu quả
- ✅ Thống kê và báo cáo chi tiết
- ✅ Responsive trên mọi thiết bị

Chúc bạn sử dụng hệ thống hiệu quả! 🚀
