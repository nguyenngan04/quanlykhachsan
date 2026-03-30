<?php
require_once __DIR__ . '/../header.php';

if(!is_logged_in()){
    set_flash('Vui lòng đăng nhập để xem lịch sử đặt phòng.','warning');
    header('Location: ' . BASE_URL . 'login.php'); exit;
}

// Xử lý hủy phòng
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking'])){
    $booking_id = (int)$_POST['booking_id'];
    $user = current_user();
    
    // Kiểm tra booking có thuộc về user này không
    $stmt = $pdo->prepare('SELECT * FROM bookings WHERE id = :id AND user_id = :user_id');
    $stmt->execute([':id' => $booking_id, ':user_id' => $user['user_id']]);
    $booking = $stmt->fetch();
    
    if($booking && $booking['trang_thai'] === 'pending'){
        // Chỉ cho phép hủy nếu trạng thái là pending
        $stmt = $pdo->prepare('UPDATE bookings SET trang_thai = "cancelled" WHERE id = :id');
        $stmt->execute([':id' => $booking_id]);
        set_flash('Đã hủy đặt phòng thành công.', 'success');
    } else {
        set_flash('Không thể hủy đặt phòng này.', 'danger');
    }
    header('Location: ' . BASE_URL . 'customer/my_bookings.php'); exit;
}

// Lấy danh sách đặt phòng của user
$user = current_user();
$stmt = $pdo->prepare('
    SELECT b.*, p.TenPhong, p.DonGia, p.HinhAnh 
    FROM bookings b 
    LEFT JOIN Phong p ON b.MaPhong = p.MaPhong 
    WHERE b.user_id = :user_id 
    ORDER BY b.ngay_tao DESC
');
$stmt->execute([':user_id' => $user['user_id']]);
$bookings = $stmt->fetchAll();

?>

<div class="py-5">
  <div class="container">
    <div class="page-title d-flex align-items-center mb-4">
      <div class="brand-mark" style="width:56px;height:56px;"></div>
      <div class="ms-3">
        <h2 class="mb-0">Lịch sử đặt phòng</h2>
        <div class="text-muted small">Quản lý các phòng bạn đã đặt</div>
      </div>
    </div>

    <?= flash() ?>

    <?php if(empty($bookings)): ?>
      <div class="alert alert-info">
        <p class="mb-0">Bạn chưa có đặt phòng nào. <a href="<?= BASE_URL ?>index.php" class="alert-link">Đặt phòng ngay</a></p>
      </div>
    <?php else: ?>
      <div class="row g-4">
        <?php 
        if(empty($bookings)){
          echo '<div class="col-12"><div class="alert alert-info">Bạn chưa có đặt phòng nào.</div></div>';
        }
        foreach($bookings as $booking): 
          $checkin_date = new DateTime($booking['ngay_checkin']);
          $checkout_date = new DateTime($booking['ngay_checkout']);
          $num_nights = $checkout_date->diff($checkin_date)->days;
          $today = new DateTime();
          $can_cancel = ($booking['trang_thai'] === 'pending' && $checkin_date > $today);

          $status_colors = [
            'pending' => 'warning',
            'confirmed' => 'success',
            'cancelled' => 'danger'
          ];
          $status_labels = [
            'pending' => 'Chờ xác nhận',
            'confirmed' => 'Đã xác nhận',
            'cancelled' => 'Đã hủy'
          ];
          $status_color = $status_colors[$booking['trang_thai']] ?? 'secondary';
          $status_label = $status_labels[$booking['trang_thai']] ?? $booking['trang_thai'];
        ?>
        <div class="col-md-6 col-lg-4">
          <div class="card h-100 shadow-sm">
            <div style="position:relative;">
              <img src="<?=htmlspecialchars($booking['HinhAnh'])?>" 
                   class="card-img-top" 
                   alt="<?=htmlspecialchars($booking['TenPhong'])?>"
                   style="height:200px; object-fit:cover;"
                   onerror="this.src='https://source.unsplash.com/1200x800/?hotel,bedroom';">
              <span class="badge bg-<?=$status_color?> position-absolute top-0 end-0 m-2">
                <?=$status_label?>
              </span>
            </div>
            
            <div class="card-body">
              <h5 class="card-title"><?=htmlspecialchars($booking['TenPhong'])?></h5>
              
              <div class="mb-3">
                <small class="text-muted">
                  <i class="bi bi-geo-alt"></i> <?=$booking['chi_nhanh'] === 'HCM' ? 'TP. Hồ Chí Minh' : 'Hà Nội'?>
                </small>
              </div>

              <div class="row g-2 mb-3">
                <div class="col-6">
                  <small class="text-muted d-block">Nhận phòng</small>
                  <strong><?=date('d/m/Y', strtotime($booking['ngay_checkin']))?></strong>
                </div>
                <div class="col-6">
                  <small class="text-muted d-block">Trả phòng</small>
                  <strong><?=date('d/m/Y', strtotime($booking['ngay_checkout']))?></strong>
                </div>
              </div>

              <div class="mb-2">
                <small class="text-muted">Số đêm:</small>
                <strong><?=$num_nights?> đêm</strong>
              </div>

              <div class="mb-2">
                <small class="text-muted">Số khách:</small>
                <strong><?=$booking['so_khach']?> người</strong>
              </div>

              <?php if($booking['ghi_chu']): ?>
                <div class="mb-2">
                  <small class="text-muted d-block">Ghi chú:</small>
                  <small><?=htmlspecialchars($booking['ghi_chu'])?></small>
                </div>
              <?php endif; ?>

              <hr>

              <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted">Tổng tiền:</span>
                <strong class="text-primary h5 mb-0"><?=number_format($booking['tong_tien'] ?? ($num_nights * $booking['DonGia']))?>đ</strong>
              </div>

              <small class="text-muted d-block mb-2">
                Đặt lúc: <?=date('d/m/Y H:i', strtotime($booking['ngay_tao']))?>
              </small>

              <?php if($can_cancel): ?>
                <form method="post" onsubmit="return confirm('Bạn có chắc muốn hủy đặt phòng này?');">
                  <input type="hidden" name="booking_id" value="<?=$booking['id']?>">
                  <button type="submit" name="cancel_booking" class="btn btn-danger btn-sm w-100">
                     Hủy đặt phòng
                  </button>
                </form>
              <?php elseif($booking['trang_thai'] === 'cancelled'): ?>
                <div class="alert alert-danger mb-0 py-2">
                  <small> Đặt phòng này đã bị hủy</small>
                </div>
              <?php elseif($booking['trang_thai'] === 'confirmed'): ?>
                <div class="alert alert-success mb-0 py-2">
                  <small> Đặt phòng đã được xác nhận (không thể hủy)</small>
                </div>
              <?php elseif($booking['trang_thai'] === 'pending' && $checkin_date <= $today): ?>
                <div class="alert alert-warning mb-0 py-2">
                  <small> Đã qua ngày nhận phòng (không thể hủy)</small>
                </div>
              <?php else: ?>
                <div class="alert alert-secondary mb-0 py-2">
                  <small>Không thể hủy đặt phòng này</small>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
