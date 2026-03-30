<?php
require_once __DIR__ . '/../header.php';

// Kiểm tra quyền truy cập
if(!is_logged_in() || !in_array(current_user()['role'] ?? '', ['staff', 'admin'])){
    set_flash('Bạn không có quyền truy cập trang này.','danger');
    header('Location: ../index.php'); 
    exit;
}

// Lấy thống kê
$stats = [
    'total_bookings' => $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn(),
    'pending_bookings' => $pdo->query("SELECT COUNT(*) FROM bookings WHERE trang_thai='pending'")->fetchColumn(),
    'confirmed_bookings' => $pdo->query("SELECT COUNT(*) FROM bookings WHERE trang_thai='confirmed'")->fetchColumn(),
    'total_customers' => $pdo->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn(),
    'total_rooms' => $pdo->query("SELECT COUNT(*) FROM Phong")->fetchColumn(),
];

// Lấy đặt phòng gần đây
$recent_bookings = $pdo->query("
    SELECT b.*, u.full_name as user_name, u.email as user_email, r.TenPhong as room_title, r.DonGia as room_price
    FROM bookings b
    LEFT JOIN users u ON u.user_id=b.user_id
    LEFT JOIN Phong r ON r.MaPhong=b.MaPhong
    ORDER BY b.ngay_tao DESC
    LIMIT 10
")->fetchAll();

?>

<div class="py-4">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2> Trang chủ - Bảng điều khiển Nhân viên</h2>
      <div>
        <span class="badge bg-success">Nhân viên: <?=htmlspecialchars(current_user()['full_name'])?></span>
      </div>
    </div>
    
    <?=flash()?>
    
    <!-- Thống kê tổng quan - Chỉ admin mới xem được -->
    <?php if(current_user()['role'] === 'admin'): ?>
    <div class="row mb-4">
      <div class="col-md-3">
        <div class="card text-center shadow-sm">
          <div class="card-body">
            <h3 class="text-primary"><?=$stats['total_bookings']?></h3>
            <p class="text-muted mb-0">Tổng đặt phòng</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center shadow-sm">
          <div class="card-body">
            <h3 class="text-warning"><?=$stats['pending_bookings']?></h3>
            <p class="text-muted mb-0">Chờ xác nhận</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center shadow-sm">
          <div class="card-body">
            <h3 class="text-success"><?=$stats['confirmed_bookings']?></h3>
            <p class="text-muted mb-0">Đã xác nhận</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center shadow-sm">
          <div class="card-body">
            <h3 class="text-info"><?=$stats['total_customers']?></h3>
            <p class="text-muted mb-0">Khách hàng</p>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Menu nhanh -->
    <div class="row mb-4">
      <div class="col-12">
        <div class="card shadow-sm">
          <div class="card-header bg-primary text-white">
            <h5 class="mb-0"> Truy cập nhanh</h5>
          </div>
          <div class="card-body">
            <div class="row text-center">
              <div class="col-md-3 mb-2">
                <a href="bookings.php" class="btn btn-outline-primary btn-lg w-100">
                   Quản lý đặt phòng
                </a>
              </div>
              <div class="col-md-3 mb-2">
                <a href="customers.php" class="btn btn-outline-success btn-lg w-100">
                   Quản lý khách hàng
                </a>
              </div>
              <div class="col-md-3 mb-2">
                <a href="rooms.php" class="btn btn-outline-info btn-lg w-100">
                   Xem phòng
                </a>
              </div>
              <div class="col-md-3 mb-2">
                <a href="../logout.php" class="btn btn-outline-danger btn-lg w-100">
                   Đăng xuất
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Đặt phòng gần đây -->
    <div class="card shadow-sm">
      <div class="card-header bg-secondary text-white">
        <h5 class="mb-0">Đặt phòng gần đây</h5>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="table-light">
              <tr>
                <th>ID</th>
                <th>Khách hàng</th>
                <th>Phòng</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Tiền phòng</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
              </tr>
            </thead>
            <tbody>
              <?php if(empty($recent_bookings)): ?>
              <tr>
                <td colspan="8" class="text-center text-muted py-4">Chưa có đặt phòng nào</td>
              </tr>
              <?php else: ?>
              <?php foreach($recent_bookings as $b): ?>
              <tr>
                <td><strong>#<?=$b['id']?></strong></td>
                <td>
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
                  <br>
                  <small class="text-muted"><?=htmlspecialchars($b['user_email'] ?? '')?></small>
                </td>
                <td><?=htmlspecialchars($b['room_title'] ?? $b['MaPhong'])?></td>
                <td><?=date('d/m/Y', strtotime($b['ngay_checkin']))?></td>
                <td><?=date('d/m/Y', strtotime($b['ngay_checkout']))?></td>
                <td>
                  <?php
                  // Tính số ngày
                  $checkin = new DateTime($b['ngay_checkin']);
                  $checkout = new DateTime($b['ngay_checkout']);
                  $days = $checkout->diff($checkin)->days;
                  $room_price = $b['room_price'] ?? 0;
                  $total = $days * $room_price;
                  ?>
                  <strong class="text-success"><?=number_format($total, 0, ',', '.')?> VNĐ</strong><br>
                  <small class="text-muted">(<?=$days?> ngày × <?=number_format($room_price, 0, ',', '.')?> VNĐ)</small>
                </td>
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
                  <a href="bookings.php?view=<?=$b['id']?>" class="btn btn-sm btn-info">Chi tiết</a>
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
