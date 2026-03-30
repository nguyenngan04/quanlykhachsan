<?php
session_start();
require_once __DIR__ . '/config.php';

function is_logged_in() { 
    return !empty($_SESSION['user']); 
}

function current_user() { 
    return $_SESSION['user'] ?? null; 
}

function set_flash($msg, $type='success'){
    $_SESSION['flash'] = ['msg'=>$msg, 'type'=>$type];
}

function flash(){
    if(!empty($_SESSION['flash'])){
        $f = $_SESSION['flash']; 
        unset($_SESSION['flash']);
        return '<div class="alert alert-'.htmlspecialchars($f['type']).'">'
                .htmlspecialchars($f['msg']).'</div>';
    }
    return '';
}

/* ============================
   LẤY DANH SÁCH PHÒNG
   Khớp với bảng: Phong
   Cột: MaPhong, TenPhong, DonGia, SoNguoi, MoTa, HinhAnh, TrangThai
   ============================ */
function get_rooms($q = "") {
    global $pdo;

    if ($q) {
        $stmt = $pdo->prepare("
            SELECT * FROM Phong 
            WHERE TenPhong LIKE ? OR MoTa LIKE ? 
            ORDER BY MaPhong DESC
        ");
        $param = "%".$q."%";
        $stmt->execute([$param, $param]);
    } else {
        $stmt = $pdo->query("SELECT * FROM Phong ORDER BY MaPhong DESC");
    }

    return $stmt->fetchAll();
}

/* ============================
   LẤY PHÒNG THEO ID
   $id = MaPhong
   ============================ */
function get_room($id){
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT * FROM Phong 
        WHERE MaPhong = :id
        LIMIT 1
    ");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

/* ============================
   LẤY DANH SÁCH KHUYẾN MÃI ĐANG HOẠT ĐỘNG
   Trả về mảng các khuyến mãi có `trang_thai = 1` và trong khoảng ngày
   ============================ */
function get_active_promotions(){
    global $pdo;
    $today = date('Y-m-d');
    $stmt = $pdo->prepare(
        "SELECT id_km as id, ma_khuyen_mai as code, ten_chuong_trinh as name, phan_tram_giam as discount_percent, ngay_bat_dau as valid_from, ngay_ket_thuc as valid_to FROM promotions WHERE trang_thai = 1 AND (ngay_bat_dau IS NULL OR ngay_bat_dau <= :today) AND (ngay_ket_thuc IS NULL OR ngay_ket_thuc >= :today) ORDER BY ngay_tao DESC"
    );
    $stmt->execute([':today' => $today]);
    return $stmt->fetchAll();
}
