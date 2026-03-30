DROP DATABASE IF EXISTS royal_db;
CREATE DATABASE royal_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
USE royal_db;

SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE KhachHang (
    MaKH VARCHAR(10) PRIMARY KEY,
    TenKH VARCHAR(100) NOT NULL,
    Email VARCHAR(100),
    SDT VARCHAR(20),
    DiaChi VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE NhanVien (
    MaNV VARCHAR(10) PRIMARY KEY,
    TenNV VARCHAR(100) NOT NULL,
    ChucVu VARCHAR(50),
    Email VARCHAR(100),
    SDT VARCHAR(20)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/* ==============================
   3. BẢNG PHÒNG
================================ */
CREATE TABLE Phong (
    MaPhong VARCHAR(10) PRIMARY KEY,
    TenPhong VARCHAR(200) NOT NULL,
    DonGia DECIMAL(12,2) NOT NULL,
    SoNguoi INT DEFAULT 2,
    MoTa TEXT,
    HinhAnh VARCHAR(255),
    TrangThai VARCHAR(50) DEFAULT 'Trống'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==============================
-- BẢNG KHUYẾN MÃI (PROMOTIONS)
-- ==============================
CREATE TABLE promotions (
    id_km INT AUTO_INCREMENT PRIMARY KEY,
    ma_khuyen_mai VARCHAR(50) UNIQUE NOT NULL,
    ten_chuong_trinh VARCHAR(200) NOT NULL,
    phan_tram_giam INT NOT NULL CHECK (phan_tram_giam BETWEEN 0 AND 100),
    ngay_bat_dau DATE,
    ngay_ket_thuc DATE,
    trang_thai TINYINT(1) DEFAULT 1,
    ngay_tao DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX(ma_khuyen_mai),
    INDEX(trang_thai)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
    user_id VARCHAR(10) PRIMARY KEY,
    email VARCHAR(191) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    phone VARCHAR(20),
    role VARCHAR(20) DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==============================
-- BẢNG BOOKINGS (Đặt phòng - Hợp nhất online và offline)
-- ==============================
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_dat_phong VARCHAR(20) UNIQUE,
    loai_dat_phong ENUM('online','offline') DEFAULT 'online',
    user_id VARCHAR(10),
    customer_id VARCHAR(10),
    MaPhong VARCHAR(10),
    chi_nhanh ENUM('HCM','HN') DEFAULT 'HCM',
    ngay_dat DATETIME DEFAULT CURRENT_TIMESTAMP,
    ngay_checkin DATE,
    ngay_checkout DATE,
    so_khach INT,
    ghi_chu TEXT,
    tong_tien DECIMAL(12,2) DEFAULT 0,
    promotion_id INT,
    staff_id VARCHAR(10),
    trang_thai VARCHAR(20) DEFAULT 'pending',
    ngay_tao DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    CONSTRAINT chk_dates CHECK (ngay_checkout > ngay_checkin),
    
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    FOREIGN KEY (customer_id) REFERENCES KhachHang(MaKH) ON DELETE SET NULL,
    FOREIGN KEY (MaPhong) REFERENCES Phong(MaPhong) ON DELETE SET NULL,
    FOREIGN KEY (promotion_id) REFERENCES promotions(id_km) ON DELETE SET NULL,
    FOREIGN KEY (staff_id) REFERENCES NhanVien(MaNV) ON DELETE SET NULL,
    
    INDEX(ma_dat_phong),
    INDEX(trang_thai),
    INDEX(loai_dat_phong)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==============================
-- TRIGGER: Tự động tạo mã đặt phòng
-- ==============================
DELIMITER //
CREATE TRIGGER before_booking_insert
BEFORE INSERT ON bookings
FOR EACH ROW
BEGIN
    IF NEW.ma_dat_phong IS NULL OR NEW.ma_dat_phong = '' THEN
        SET NEW.ma_dat_phong = CONCAT(
            CASE NEW.loai_dat_phong 
                WHEN 'online' THEN 'ON'
                ELSE 'OF'
            END,
            DATE_FORMAT(NEW.ngay_dat, '%y%m%d'),
            LPAD(NEW.id, 4, '0')
        );
    END IF;
END//
DELIMITER ;

-- ==============================
-- BẢNG HÓA ĐƠN
-- ==============================
CREATE TABLE HoaDon (
    MaHD VARCHAR(10) PRIMARY KEY,
    booking_id INT NOT NULL,
    NgayLap DATETIME NOT NULL,
    TongTien DECIMAL(12,2),
    MaNV VARCHAR(10),
    promotion_id INT,

    FOREIGN KEY (booking_id) REFERENCES bookings(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (MaNV) REFERENCES NhanVien(MaNV)
        ON UPDATE CASCADE ON DELETE SET NULL,
    FOREIGN KEY (promotion_id) REFERENCES promotions(id_km)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==============================
-- DỮ LIỆU USERS (Admin & Staff)
-- ==============================
INSERT INTO users (user_id, email, password, full_name, role) VALUES
('U01', 'admin@royalhotel.local', 'admin123', 'Administrator', 'admin');

-- Tài khoản nhân viên (Staff) - Mật khẩu: staff123
INSERT INTO users (user_id, email, password, full_name, phone, role) VALUES
('STAFF01', 'nhanvien1@royalhotel.com', 'staff123', 'Nguyễn Văn A', '0901234567', 'staff'),
('STAFF02', 'nhanvien2@royalhotel.com', 'staff123', 'Trần Thị B', '0902345678', 'staff'),
('STAFF03', 'nhanvien3@royalhotel.com', 'staff123', 'Lê Văn C', '0903456789', 'staff');
-- ==============================
-- DỮ LIỆU PHÒNG (Giá 20-50tr/đêm - Khách sạn 5 sao cao cấp)
-- ==============================
INSERT INTO Phong (MaPhong, TenPhong, DonGia, SoNguoi, MoTa, HinhAnh) VALUES
('P001','Phòng Deluxe 1 giường đôi - Royal',22500000,2,'Phòng tiện nghi, view thành phố','https://i.pinimg.com/1200x/b0/37/e7/b037e7dc4209ff8bef77c8dba3b29e52.jpg'),
('P002','Family Suite',45000000,5,'Dành cho gia đình','https://i.pinimg.com/1200x/d4/6f/88/d46f88696e03fb649d98c09e1d1e0e6e.jpg'),
('P003','Executive Suite',38000000,2,'Suite cao cấp, có phòng khách','https://i.pinimg.com/736x/c0/89/94/c089945ddf2a69ce6a30cb9a91c6d718.jpg'),
('P004','Presidential Suite',49000000,4,'Phòng cao cấp nhất','https://i.pinimg.com/736x/83/fc/32/83fc3220bcd444f20d879a555a2d5682.jpg'),
('P005','Twin Room',20500000,2,'2 giường đơn','https://i.pinimg.com/736x/60/b8/a0/60b8a0d5412b2a4cc24706444422f3b7.jpg'),
('P006','Single Room',21000000,1,'Phòng đơn','https://i.pinimg.com/736x/d2/c0/92/d2c09261ff026c98baf9bc2271c1d014.jpg'),
('P007','Junior Suite',32000000,2,'Junior suite','https://i.pinimg.com/1200x/06/a0/7d/06a07dfdec1271355f77d8742a82782e.jpg'),
('P008','Honeymoon Suite',47500000,2,'Không gian lãng mạn','https://i.pinimg.com/736x/07/bc/8d/07bc8da1af2e1615ed8be6ae1056a7fa.jpg'),
('P009','Deluxe Double',25000000,2,'Deluxe view đẹp','https://i.pinimg.com/736x/b4/e7/81/b4e7810c6be9c954d7ea25460135b285.jpg'),
('P010','Penthouse Suite',49800000,4,'Penthouse cao cấp','https://i.pinimg.com/736x/bb/39/00/bb39003f7c7c0254db4a5c7afe226720.jpg'),
('P011','Studio Room',28000000,2,'Studio có bếp','https://i.pinimg.com/736x/f7/b9/1c/f7b91cb0c047d5db1230aeec29ba10b4.jpg'),
('P012','Business Room',24000000,2,'Khách công tác','https://i.pinimg.com/736x/8c/57/89/8c57895df467f228d88b8d18619f7b96.jpg'),
('P013','Balcony Room',29500000,2,'Có ban công','https://i.pinimg.com/1200x/fe/58/9f/fe589f0527e6f9576febd2d726781a24.jpg'),
('P014','Garden View Room',23500000,2,'View sân vườn','https://i.pinimg.com/1200x/5b/cd/0f/5bcd0fccf62ace52b5b2124365862189.jpg'),
('P015','Sea View Room',42000000,2,'View biển','https://i.pinimg.com/1200x/5c/79/dc/5c79dc19ae305cc53b57a3fd793787d7.jpg');



SET FOREIGN_KEY_CHECKS = 1;