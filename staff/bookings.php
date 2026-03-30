<?php
require_once __DIR__ . '/../header.php';

// Kiểm tra quyền truy cập
if(!is_logged_in() || !in_array(current_user()['role'] ?? '', ['staff', 'admin'])){
    set_flash('Bạn không có quyền truy cập trang này.','danger');
    header('Location: ../index.php'); 
    exit;
}

// ========== THÊM / SỬA ĐƠN ĐẶT PHÒNG ==========
if(isset($_POST['save'])){
    $customer_name = trim($_POST['customer_name'] ?? '');
    $room = $_POST['room'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $guests = $_POST['guests'];
    $notes = trim($_POST['notes'] ?? '');
    $branch = $_POST['branch'] ?? 'HCM';
    
    // Thêm tên khách hàng vào ghi chú
    if($customer_name){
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
                           VALUES(:ma, NULL, :room, :ci, :co, :gu, :nt, :total, 'pending', 'offline', :branch)");
    $stmt->execute([
        ':ma' => $ma_dat_phong,
        ':room' => $room,
        ':ci' => $checkin,
        ':co' => $checkout,
        ':gu' => $guests,
        ':nt' => $notes,
        ':total' => $total,
        ':branch' => $branch
    ]);
    set_flash('Thêm đặt phòng thành công!','success');
    header("Location: bookings.php"); exit;
}

// Xử lý cập nhật trạng thái hoặc xóa đơn
if(isset($_POST['update_status'])){
    $id = $_POST['id'];
    $status = $_POST['status'];
    
    if($status === 'cancelled'){
        // Nếu hủy đơn thì xóa luôn
        $pdo->prepare("DELETE FROM bookings WHERE id=:id")
            ->execute([':id'=>$id]);
        set_flash('Đã xóa đơn đặt phòng!','success');
    } else {
        // Các trạng thái khác thì cập nhật bình thường
        $pdo->prepare("UPDATE bookings SET trang_thai=:st WHERE id=:id")
            ->execute([':st'=>$status, ':id'=>$id]);
        set_flash('Cập nhật trạng thái thành công!','success');
    }
    
    header("Location: bookings.php"); 
    exit;
}

// Xử lý tìm kiếm và lọc
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$location_filter = isset($_GET['location']) ? $_GET['location'] : '';

$where_conditions = [];
$params = [];

if($search !== ''){
    $where_conditions[] = "(u.full_name LIKE :search OR u.email LIKE :search OR r.TenPhong LIKE :search OR b.MaPhong LIKE :search OR b.ghi_chu LIKE :search OR b.ma_dat_phong LIKE :search)";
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

$where_clause = '';
if(!empty($where_conditions)){
    $where_clause = ' WHERE ' . implode(' AND ', $where_conditions);
}

$sql = "SELECT b.*, u.full_name as user_name, u.email as user_email, u.phone as user_phone, r.TenPhong as room_title, r.DonGia as room_price
    FROM bookings b
    LEFT JOIN users u ON u.user_id=b.user_id
    LEFT JOIN Phong r ON r.MaPhong=b.MaPhong
    $where_clause
    ORDER BY b.ngay_tao DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll();

// Lấy danh sách phòng cho form
$rooms = $pdo->query("SELECT MaPhong, TenPhong, DonGia FROM Phong ORDER BY MaPhong")->fetchAll();

?>
<?php $single_result = count($bookings) === 1; $__bk_i = 0; ?>

<div class="py-4">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>Quản lý đặt phòng</h3>
      <a href="dashboard.php" class="btn btn-secondary">Trang Chủ</a>
    </div>
    
    <?=flash()?>
    
    <!-- Form thêm đặt phòng tại quầy -->
    <div class="card mb-4 shadow-lg card-walkin">
      <div class="card-header bg-walkin text-white">
        <h5 class="mb-0">Tạo đơn đặt phòng tại quầy</h5>
      </div>
      <div class="card-body">
        <form method="POST">
          <div class="row mb-3">
            <div class="col-md-3">
              <label>Tên khách hàng <span class="text-danger">*</span></label>
              <input type="text" name="customer_name" class="form-control" placeholder="Nguyễn Văn A" required>
            </div>
            <div class="col-md-3">
              <label>Phòng <span class="text-danger">*</span></label>
              <select name="room" class="form-select" required>
                <option value="">-- Chọn phòng --</option>
                <?php foreach($rooms as $r): ?>
                <option value="<?=$r['MaPhong']?>"><?=$r['TenPhong']?> - <?=number_format($r['DonGia'])?>đ</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-2">
              <label>Check-in <span class="text-danger">*</span></label>
              <input type="date" name="checkin" class="form-control" value="<?=date('Y-m-d')?>" required>
            </div>
            <div class="col-md-2">
              <label>Check-out <span class="text-danger">*</span></label>
              <input type="date" name="checkout" class="form-control" value="<?=date('Y-m-d', strtotime('+1 day'))?>" required>
            </div>
            <div class="col-md-2">
              <label>Số khách</label>
              <input type="number" name="guests" class="form-control" value="2" min="1">
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-md-3">
              <label>Chi nhánh</label>
              <select name="branch" class="form-select">
                <option value="HCM">TP. Hồ Chí Minh</option>
                <option value="HN">Hà Nội</option>
              </select>
            </div>
          </div>
          <button type="submit" name="save" class="btn btn-success">
            <i class="fas fa-save"></i> Tạo đơn đặt phòng
          </button>
        </form>
      </div>
    </div>
    
    <!-- Bộ lọc và tìm kiếm -->
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <form method="GET" class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Tìm kiếm</label>
            <input type="text" name="search" class="form-control" placeholder="Tên khách, email, phòng, mã đặt phòng..." value="<?=htmlspecialchars($search)?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Trạng thái</label>
            <select name="status" class="form-select">
              <option value="">Tất cả</option>
              <option value="pending" <?=$status_filter==='pending'?'selected':''?>>Chờ xác nhận</option>
              <option value="confirmed" <?=$status_filter==='confirmed'?'selected':''?>>Đã xác nhận</option>
              <option value="cancelled" <?=$status_filter==='cancelled'?'selected':''?>>Đã hủy</option>
              <option value="completed" <?=$status_filter==='completed'?'selected':''?>>Hoàn thành</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Địa điểm</label>
            <select name="location" class="form-select">
              <option value="">Tất cả</option>
              <option value="HCM" <?=$location_filter==='HCM'?'selected':''?>>TP. Hồ Chí Minh</option>
              <option value="HN" <?=$location_filter==='HN'?'selected':''?>>Hà Nội</option>
            </select>
          </div>
          <div class="col-md-2">
            <label class="form-label">&nbsp;</label>
            <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Danh sách đặt phòng -->
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white <?= $single_result ? 'highlight-list-header' : '' ?>">
        <h5 class="mb-0">Danh sách đặt phòng (<?=count($bookings)?> kết quả)</h5>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="table-light">
              <tr>
                <th>ID</th>
                <th>Mã ĐP</th>
                <th>Khách hàng</th>
                <th>Phòng</th>
                <th>Địa điểm</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Khách</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
              </tr>
            </thead>
            <tbody>
              <?php if(empty($bookings)): ?>
              <tr>
                <td colspan="10" class="text-center text-muted py-5">
                  Không tìm thấy đặt phòng nào
                </td>
              </tr>
              <?php else: ?>
              <?php foreach($bookings as $b): ?>
              <?php $is_first_highlight = ($single_result && $__bk_i === 0); ?>
              <tr class="<?= $is_first_highlight ? 'table-row-highlight' : '' ?>">
              <?php $__bk_i++; ?>
                <td><strong>#<?=$b['id']?></strong></td>
                <td><small class="text-primary"><?=htmlspecialchars($b['ma_dat_phong'] ?? 'N/A')?></small></td>
                <td>
                  <?php 
                  // Hiển thị tên khách hàng từ ghi_chu nếu là walk-in
                  if(preg_match('/\[KH:\s*(.+?)\]/', $b['ghi_chu'], $matches)){
                      echo '<strong>' . htmlspecialchars($matches[1]) . '</strong>';
                  } else {
                      echo '<strong>' . htmlspecialchars($b['user_name'] ?? 'N/A') . '</strong>';
                  }
                  ?>
                  <br>
                  <small class="text-muted"><?=htmlspecialchars($b['user_email'] ?? '')?></small>
                </td>
                <td>
                  <strong><?=htmlspecialchars($b['room_title'] ?? $b['MaPhong'])?></strong><br>
                  <small class="text-muted"><?=number_format($b['room_price'] ?? 0)?> VNĐ/đêm</small>
                </td>
                <td>
                  <span class="badge bg-info"><?=$b['chi_nhanh'] === 'HN' ? 'Hà Nội' : 'TP.HCM'?></span>
                </td>
                <td><?=date('d/m/Y', strtotime($b['ngay_checkin']))?></td>
                <td><?=date('d/m/Y', strtotime($b['ngay_checkout']))?></td>
                <td class="text-center"><?=$b['so_khach']?> người</td>
                <td>
                  <?php 
                  $badge_class = [
                    'pending' => 'warning',
                    'confirmed' => 'success',
                    'cancelled' => 'danger',
                    'completed' => 'secondary'
                  ];
                  $status_text = [
                    'pending' => 'Chờ xác nhận',
                    'confirmed' => 'Đã xác nhận',
                    'cancelled' => 'Đã hủy',
                    'completed' => 'Hoàn thành'
                  ];
                  ?>
                  <span class="badge bg-<?=$badge_class[$b['trang_thai']] ?? 'secondary'?>">
                    <?=$status_text[$b['trang_thai']] ?? $b['trang_thai']?>
                  </span>
                </td>
                <td>
                  <div class="btn-group btn-group-sm">
                    <?php if($b['trang_thai'] === 'pending'): ?>
                    <form method="POST" style="display:inline">
                      <input type="hidden" name="id" value="<?=$b['id']?>">
                      <input type="hidden" name="status" value="confirmed">
                      <button name="update_status" class="btn btn-success btn-sm" title="Xác nhận">
                        ✓
                      </button>
                    </form>
                    <form method="POST" style="display:inline" onsubmit="return confirm('Hủy đặt phòng này?')">
                      <input type="hidden" name="id" value="<?=$b['id']?>">
                      <input type="hidden" name="status" value="cancelled">
                      <button name="update_status" class="btn btn-danger btn-sm" title="Hủy">
                        ✗
                      </button>
                    </form>
                    <?php elseif($b['trang_thai'] === 'confirmed'): ?>
                    <form method="POST" style="display:inline">
                      <input type="hidden" name="id" value="<?=$b['id']?>">
                      <input type="hidden" name="status" value="completed">
                      <button name="update_status" class="btn btn-secondary btn-sm" title="Hoàn thành">
                        ✓
                      </button>
                    </form>
                    <?php endif; ?>
                    <button type="button" class="btn btn-outline-info btn-sm" data-bs-toggle="modal" data-bs-target="#modal<?=$b['id']?>" title="Chi tiết">
                      <i class="fas fa-eye"></i>
                    </button>
                  </div>

                  <!-- Modal chi tiết -->
                  <div class="modal fade" id="modal<?=$b['id']?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title">Chi tiết đặt phòng #<?=$b['id']?></h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                          <div class="row">
                            <div class="col-md-6">
                              <h6>Thông tin khách hàng:</h6>
                              <p><strong>Họ tên:</strong> 
                                <?php
                                // Hiển thị tên khách hàng (từ users hoặc ghi_chu)
                                if (!empty($b['user_name'])) {
                                  echo htmlspecialchars($b['user_name']);
                                } elseif (!empty($b['ghi_chu']) && preg_match('/\[KH:\s*([^\]]+)\]/', $b['ghi_chu'], $matches)) {
                                  echo htmlspecialchars(trim($matches[1]));
                                } else {
                                  echo 'N/A';
                                }
                                ?>
                              </p>
                              <p><strong>Email:</strong> <?=htmlspecialchars($b['user_email'] ?? 'N/A')?></p>
                              <p><strong>SĐT:</strong> <?=htmlspecialchars($b['user_phone'] ?? 'N/A')?></p>
                            </div>
                            <div class="col-md-6">
                              <h6>Thông tin đặt phòng:</h6>
                              <p><strong>Phòng:</strong> <?=htmlspecialchars($b['room_title'] ?? $b['MaPhong'])?></p>
                              <p><strong>Mã phòng:</strong> <?=htmlspecialchars($b['MaPhong'])?></p>
                              <p><strong>Địa điểm:</strong> <?=$b['chi_nhanh'] === 'HN' ? 'Hà Nội' : 'TP.HCM'?></p>
                              <p><strong>Số khách:</strong> <?=$b['so_khach']?> người</p>
                            </div>
                          </div>
                          <hr>
                          <div class="row">
                            <div class="col-md-6">
                              <p><strong>Check-in:</strong> <?=date('d/m/Y', strtotime($b['ngay_checkin']))?></p>
                              <p><strong>Check-out:</strong> <?=date('d/m/Y', strtotime($b['ngay_checkout']))?></p>
                            </div>
                            <div class="col-md-6">
                              <p><strong>Ngày đặt:</strong> <?=date('d/m/Y H:i', strtotime($b['ngay_tao']))?></p>
                              <p><strong>Tổng tiền:</strong> <span class="text-success"><?=number_format($b['tong_tien'])?> VNĐ</span></p>
                            </div>
                          </div>
                          <?php if($b['ghi_chu']): ?>
                          <hr>
                          <p><strong>Ghi chú:</strong></p>
                          <p class="text-muted"><?=nl2br(htmlspecialchars($b['ghi_chu']))?></p>
                          <?php endif; ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
