<link rel="stylesheet" href="../assets/css/style.css">
<?php
require_once __DIR__ . '/../header.php';

if(!is_logged_in() || !in_array(current_user()['role'], ['admin', 'staff'])){
    set_flash('Bạn không có quyền truy cập trang này.','danger');
    header('Location: ../index.php'); exit;
}

// ========== THÊM / SỬA ==========
if(isset($_POST['save'])){
    $id = $_POST['id'] ?? '';
    $customer = $_POST['customer'] ?? null;
    $customer_name = trim($_POST['customer_name'] ?? '');
    $room = $_POST['room'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $guests = $_POST['guests'];
    $notes = trim($_POST['notes'] ?? '');
    $branch = $_POST['branch'] ?? 'HCM';
    
    // Nếu có tên khách hàng (đặt tại quầy), thêm vào ghi chú
    if($customer_name && !$customer){
        $notes = '[KH: '.$customer_name.']' . ($notes ? ' ' . $notes : '');
    }
    
    // Tính tổng tiền = số ngày × giá phòng
    $date1 = new DateTime($checkin);
    $date2 = new DateTime($checkout);
    $days = $date1->diff($date2)->days;
    
    // Lấy giá phòng
    $stmt_room = $pdo->prepare("SELECT DonGia FROM Phong WHERE MaPhong = :room");
    $stmt_room->execute([':room' => $room]);
    $room_price = $stmt_room->fetchColumn();
    
    $total = $days * $room_price;

    if($id==""){ // Thêm mới
        // Tạo mã đặt phòng unique - lấy số lớn nhất trong ngày
        $prefix = 'OF' . date('ymd');
        $stmt_max = $pdo->prepare("SELECT ma_dat_phong FROM bookings WHERE ma_dat_phong LIKE :prefix ORDER BY ma_dat_phong DESC LIMIT 1");
        $stmt_max->execute([':prefix' => $prefix . '%']);
        $last_code = $stmt_max->fetchColumn();
        
        if($last_code){
            // Lấy 4 số cuối và tăng lên 1
            $last_num = intval(substr($last_code, -4));
            $ma_dat_phong = $prefix . str_pad($last_num + 1, 4, '0', STR_PAD_LEFT);
        } else {
            // Chưa có booking nào trong ngày
            $ma_dat_phong = $prefix . '0001';
        }
        
        $stmt = $pdo->prepare("INSERT INTO bookings (ma_dat_phong, user_id, MaPhong, ngay_checkin, ngay_checkout, so_khach, ghi_chu, tong_tien, trang_thai, loai_dat_phong, chi_nhanh) 
                               VALUES(:ma, :customer, :room, :ci, :co, :gu, :nt, :total, 'pending', 'offline', :branch)");
        $stmt->execute([
            ':ma' => $ma_dat_phong,
            ':customer' => $customer ?: null,
            ':room' => $room,
            ':ci' => $checkin,
            ':co' => $checkout,
            ':gu' => $guests,
            ':nt' => $notes,
            ':total' => $total,
            ':branch' => $branch
        ]);
        set_flash('Thêm đặt phòng thành công!','success');
    } else { // Cập nhật
        $stmt = $pdo->prepare("UPDATE bookings SET user_id=:customer, MaPhong=:room, ngay_checkin=:ci, ngay_checkout=:co, so_khach=:gu, ghi_chu=:nt, tong_tien=:total, chi_nhanh=:branch WHERE id=:id");
        $stmt->execute([
            ':customer' => $customer ?: null,
            ':room' => $room,
            ':ci' => $checkin,
            ':co' => $checkout,
            ':gu' => $guests,
            ':nt' => $notes,
            ':total' => $total,
            ':branch' => $branch,
            ':id' => $id
        ]);
        set_flash('Cập nhật đặt phòng thành công!','success');
    }
    header("Location: bookings.php"); exit;
}

// ========== XÁC NHẬN / HỦY ==========
if(isset($_POST['status'])){
    $id = $_POST['id'];
    $status = $_POST['status'];
    $pdo->prepare("UPDATE bookings SET trang_thai=:st WHERE id=:id")
        ->execute([':st'=>$status,':id'=>$id]);
    set_flash('Trạng thái đã cập nhật!','info');
    header("Location: bookings.php"); exit;
}

// ========== XÓA ==========
if(isset($_POST['delete'])){
    $id = $_POST['id'];
    $pdo->prepare("DELETE FROM bookings WHERE id=:id")->execute([':id'=>$id]);
    set_flash('Xóa đặt phòng thành công!','danger');
    header("Location: bookings.php"); exit;
}

// ========== XỬ LÝ TÌM KIẾM VÀ LỌC ==========
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$location_filter = isset($_GET['location']) ? $_GET['location'] : '';

$where_conditions = [];
$params = [];

if($search !== ''){
    $where_conditions[] = "(u.full_name LIKE :search OR u.email LIKE :search OR p.TenPhong LIKE :search OR b.MaPhong LIKE :search OR b.ghi_chu LIKE :search OR b.ma_dat_phong LIKE :search)";
    $params[':search'] = '%' . $search . '%';
}

if($status_filter !== ''){
    $where_conditions[] = "b.trang_thai = :status";
    $params[':status'] = $status_filter;
}

if($location_filter !== ''){
    $where_conditions[] = "b.chi_nhanh = :location";
    $params[':location'] = $location_filter;
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// ========== LẤY DANH SÁCH ==========
$sql = "SELECT b.*, 
    u.full_name as user_name, 
    u.email as user_email,
    p.TenPhong as room_title
    FROM bookings b
    LEFT JOIN users u ON u.user_id = b.user_id
    LEFT JOIN Phong p ON p.MaPhong = b.MaPhong
    $where_clause
    ORDER BY b.ngay_tao DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll();

// Lấy danh sách khách hàng và phòng cho dropdown
$customers = $pdo->query("SELECT user_id, full_name, email FROM users WHERE role='user' ORDER BY full_name")->fetchAll();
$rooms = $pdo->query("SELECT MaPhong, TenPhong, DonGia FROM Phong ORDER BY MaPhong")->fetchAll();

// ========== NẾU ĐANG Sửa ==========
$edit = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE id=:id");
    $stmt->execute([':id'=>$id]);
    $edit = $stmt->fetch();
}
?>

<div class="py-5">
  <div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="mb-0">Quản lý đặt phòng</h3>
      <div>
        <?php if(current_user()['role'] === 'admin'): ?>
          <a href="revenue.php" class="btn btn-warning">Thống kê</a>
        <?php endif; ?>
        <a href="rooms.php" class="btn btn-secondary">Phòng</a>
        <a href="customers.php" class="btn btn-info">Khách hàng</a>
        <a href="promotions.php" class="btn btn-success">Khuyến mãi</a>
        <a href="../index.php" class="btn btn-outline-secondary">Trang chủ</a>
      </div>
    </div>
    <?=flash()?>

<!-- FORM THÊM / SỬA -->
<div class="card mb-4">
  <div class="card-body">
    <h5><?= $edit ? "Sửa đặt phòng #".$edit['id'] : "Thêm đặt phòng" ?></h5>
    <form method="POST">
      <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

      <div class="row mb-3">
        <div class="col-md-3">
            <label>Khách hàng</label>
            <select name="customer" class="form-control">
                <option value="">Đặt tại quầy</option>
                <?php foreach($customers as $c): ?>
                    <option value="<?=$c['user_id']?>"
                        <?= ($edit && $edit['user_id'] == $c['user_id']) ? 'selected' : '' ?>>
                        <?=htmlspecialchars($c['full_name'])?> (<?=htmlspecialchars($c['email'])?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label>Tên khách hàng (nếu đặt tại quầy)</label>
            <input type="text" name="customer_name" class="form-control" 
                   placeholder="Nhập tên khách"
                   value="<?php 
                       if($edit && $edit['ghi_chu'] && strpos($edit['ghi_chu'], '[KH:') !== false){
                           preg_match('/\[KH: ([^\]]+)\]/', $edit['ghi_chu'], $matches);
                           echo htmlspecialchars($matches[1] ?? '');
                       }
                   ?>">
        </div>
        <div class="col-md-4">
            <label>Phòng</label>
            <select name="room" class="form-control" required>
                <?php foreach($rooms as $r): ?>
                    <option value="<?=$r['MaPhong']?>"
                        <?= ($edit && $edit['MaPhong'] == $r['MaPhong']) ? 'selected' : '' ?>>
                        <?=htmlspecialchars($r['TenPhong'])?> - <?=number_format($r['DonGia'])?>VNĐ
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label>Số khách</label>
            <input type="number" name="guests" class="form-control"
            value="<?= $edit['so_khach'] ?? '1' ?>" required>
        </div>
        <div class="col-md-2">
            <label>Chi nhánh</label>
            <select name="branch" class="form-control">
                <option value="HCM" <?= ($edit && $edit['chi_nhanh'] == 'HCM') ? 'selected' : '' ?>>HCM</option>
                <option value="HN" <?= ($edit && $edit['chi_nhanh'] == 'HN') ? 'selected' : '' ?>>Hà Nội</option>
            </select>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-3">
            <label>Ngày nhận</label>
            <input type="date" name="checkin" class="form-control"
            value="<?= $edit['ngay_checkin'] ?? '' ?>" required>
        </div>
        <div class="col-md-3">
            <label>Ngày trả</label>
            <input type="date" name="checkout" class="form-control"
            value="<?= $edit['ngay_checkout'] ?? '' ?>" required>
        </div>
      </div>
      <button class="btn btn-primary" name="save">Lưu</button>
      <?php if($edit): ?>
      <a href="bookings.php" class="btn btn-secondary">Hủy</a>
      <?php endif; ?>
    </form>
  </div>
</div>


<div class="container py-4">
    <?=flash()?>

    <!-- Form tìm kiếm và lọc -->
    <div class="card mb-4 shadow">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Tìm kiếm</label>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Tên khách, email, phòng, mã đặt phòng..." 
                           value="<?=htmlspecialchars($search)?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Trạng thái</label>
                    <select name="status" class="form-control">
                        <option value="">Tất cả</option>
                        <option value="pending" <?= $status_filter === 'pending' ? 'selected' : '' ?>>Chờ xử lý</option>
                        <option value="confirmed" <?= $status_filter === 'confirmed' ? 'selected' : '' ?>>Đã xác nhận</option>
                        <option value="cancelled" <?= $status_filter === 'cancelled' ? 'selected' : '' ?>>Đã hủy</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Chi nhánh</label>
                    <select name="location" class="form-control">
                        <option value="">Tất cả</option>
                        <option value="HCM" <?= $location_filter === 'HCM' ? 'selected' : '' ?>>TP. Hồ Chí Minh</option>
                        <option value="HN" <?= $location_filter === 'HN' ? 'selected' : '' ?>>Hà Nội</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search"></i> Tìm kiếm
                    </button>
                    <a href="bookings.php" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-4 shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Danh sách đặt phòng</span>
            <span class="badge bg-primary"><?= count($bookings) ?> đơn</span>
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Mã ĐP</th>
                        <th>Khách</th>
                        <th>Phòng</th>
                        <th>Chi nhánh</th>
                        <th>Nhận</th>
                        <th>Trả</th>
                        <th>SL</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th width="180px">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(empty($bookings)): ?>
                    <tr>
                        <td colspan="11" class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Không tìm thấy đơn đặt phòng nào</p>
                        </td>
                    </tr>
                <?php else: ?>
                <?php foreach($bookings as $b): ?>
                    <tr>
                        <td><?=$b['id']?></td>
                        <td>
                            <small class="text-primary"><?=htmlspecialchars($b['ma_dat_phong'] ?? 'N/A')?></small>
                        </td>
                        <td>
                            <?php if($b['user_name']): ?>
                                <strong><?=htmlspecialchars($b['user_name'])?></strong><br>
                                <small class="text-muted"><?=htmlspecialchars($b['user_email'])?></small>
                            <?php elseif($b['ghi_chu'] && preg_match('/\[KH: ([^\]]+)\]/', $b['ghi_chu'], $matches)): ?>
                                <strong><?=htmlspecialchars($matches[1])?></strong><br>
                                <small class="text-muted">Đặt tại quầy</small>
                            <?php else: ?>
                                <span class="text-muted">Đặt tại quầy</span>
                            <?php endif; ?>
                        </td>
                        <td><?=htmlspecialchars($b['room_title'] ?? 'N/A')?></td>
                        <td>
                            <?php if($b['chi_nhanh'] === 'HCM'): ?>
                                <span class="badge bg-info">HCM</span>
                            <?php else: ?>
                                <span class="badge bg-warning">Hà Nội</span>
                            <?php endif; ?>
                        </td>
                        <td><?=$b['ngay_checkin']?></td>
                        <td><?=$b['ngay_checkout']?></td>
                        <td><?=$b['so_khach']?></td>
                        <td><strong><?=number_format($b['tong_tien'], 0, ',', '.')?>VNĐ</strong></td>

                        <td>
                            <?php if($b['trang_thai']=='pending'): ?>
                                <span class="badge-status badge-pending">Chờ xử lý</span>
                            <?php elseif($b['trang_thai']=='confirmed'): ?>
                                <span class="badge-status badge-confirmed">Đã xác nhận</span>
                            <?php else: ?>
                                <span class="badge-status badge-cancelled">Đã hủy</span>
                            <?php endif; ?>
                        </td>

                        <td class="action-btns">
                            <div class="btn-group" role="group">
                                <a href="bookings.php?edit=<?=$b['id']?>"
                                   class="btn btn-sm btn-outline-primary" 
                                   title="Chỉnh sửa">
                                    <i class="fas fa-edit"></i> Sửa
                                </a>

                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="id" value="<?=$b['id']?>">
                                    <button name="status" value="confirmed"
                                       class="btn btn-sm btn-outline-success"
                                       title="Xác nhận">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>

                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="id" value="<?=$b['id']?>">
                                    <button name="status" value="cancelled"
                                       class="btn btn-sm btn-outline-secondary"
                                       title="Hủy">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>

                                <form method="POST" style="display:inline;"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa đơn này?')">
                                    <input type="hidden" name="id" value="<?=$b['id']?>">
                                    <button name="delete" 
                                            class="btn btn-sm btn-outline-danger"
                                            title="Xóa">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach;?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
