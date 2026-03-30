<?php
require_once __DIR__ . '/../header.php';
if(!is_logged_in() || (current_user()['role'] ?? '') !== 'admin'){
    set_flash('Bạn không có quyền truy cập trang này.','danger');
    header('Location: ../index.php'); exit;
}

// Lọc theo khoảng thời gian
$from_date = isset($_GET['from']) ? $_GET['from'] : date('Y-m-01'); // Đầu tháng
$to_date = isset($_GET['to']) ? $_GET['to'] : date('Y-m-d'); // Hôm nay

// Thống kê tổng quan
$stats = $pdo->prepare("
    SELECT 
        COUNT(*) as total_bookings,
        SUM(CASE WHEN trang_thai='confirmed' THEN 1 ELSE 0 END) as confirmed_count,
        SUM(CASE WHEN trang_thai='confirmed' THEN tong_tien ELSE 0 END) as total_revenue,
        SUM(CASE WHEN trang_thai='cancelled' THEN 1 ELSE 0 END) as cancelled_count,
        SUM(CASE WHEN trang_thai='pending' THEN 1 ELSE 0 END) as pending_count
    FROM bookings 
    WHERE ngay_checkin >= :from AND ngay_checkin <= :to
");
$stats->execute([':from' => $from_date, ':to' => $to_date]);
$overview = $stats->fetch();

// Thống kê theo phòng
$room_stats = $pdo->prepare("
    SELECT 
        p.MaPhong,
        p.TenPhong,
        COUNT(b.id) as booking_count,
        SUM(CASE WHEN b.trang_thai='confirmed' THEN b.tong_tien ELSE 0 END) as room_revenue
    FROM bookings b
    JOIN Phong p ON p.MaPhong = b.MaPhong
    WHERE b.ngay_checkin >= :from AND b.ngay_checkin <= :to
    GROUP BY p.MaPhong, p.TenPhong
    ORDER BY room_revenue DESC
");
$room_stats->execute([':from' => $from_date, ':to' => $to_date]);
$rooms = $room_stats->fetchAll();

// Thống kê theo tháng (6 tháng gần nhất)
$monthly_stats = $pdo->query("
    SELECT 
        DATE_FORMAT(ngay_checkin, '%Y-%m') as month,
        COUNT(*) as booking_count,
        SUM(CASE WHEN trang_thai='confirmed' THEN tong_tien ELSE 0 END) as revenue
    FROM bookings 
    WHERE ngay_checkin >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(ngay_checkin, '%Y-%m')
    ORDER BY month ASC
");
$monthly = $monthly_stats->fetchAll();

// Danh sách đơn đã hoàn thành trong khoảng thời gian
$completed = $pdo->prepare("
    SELECT 
        b.*,
        u.full_name as customer_name,
        u.email as customer_email,
        p.TenPhong,
        DATEDIFF(b.ngay_checkout, b.ngay_checkin) as nights
    FROM bookings b
    LEFT JOIN users u ON u.user_id = b.user_id
    LEFT JOIN Phong p ON p.MaPhong = b.MaPhong
    WHERE b.trang_thai = 'confirmed' 
        AND b.ngay_checkin >= :from 
        AND b.ngay_checkin <= :to
    ORDER BY b.ngay_checkin DESC
");
$completed->execute([':from' => $from_date, ':to' => $to_date]);
$completed_bookings = $completed->fetchAll();
?>

<style>
.stat-card {
    border-radius: 10px;
    padding: 20px;
    color: white;
    margin-bottom: 20px;
}
.stat-card h2 {
    font-size: 2.5rem;
    margin: 10px 0;
}
.stat-card p {
    margin: 0;
    opacity: 0.9;
}
.card-revenue { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.card-bookings { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
.card-confirmed { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
.card-pending { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
</style>

<div class="py-5">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3>Thống kê doanh thu</h3>
      <div>
        <a href="bookings.php" class="btn btn-primary">Đặt phòng</a>
        <a href="rooms.php" class="btn btn-secondary">Phòng</a>
        <a href="customers.php" class="btn btn-info">Khách hàng</a>
        <a href="promotions.php" class="btn btn-success">Khuyến mãi</a>
        <a href="../index.php" class="btn btn-outline-secondary">Trang chủ</a>
      </div>
    </div>
    
    <!-- Bộ lọc thời gian -->
    <div class="card mb-4">
      <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
          <div class="col-md-3">
            <label>Từ ngày</label>
            <input type="date" name="from" class="form-control" value="<?= htmlspecialchars($from_date) ?>">
          </div>
          <div class="col-md-3">
            <label>Đến ngày</label>
            <input type="date" name="to" class="form-control" value="<?= htmlspecialchars($to_date) ?>">
          </div>
          <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Lọc</button>
          </div>
          <div class="col-md-2">
            <a href="revenue.php" class="btn btn-secondary w-100">Đặt lại</a>
          </div>
        </form>
      </div>
    </div>

    <!-- Thẻ thống kê tổng quan -->
    <div class="row mb-4">
      <div class="col-md-3">
        <div class="stat-card card-revenue">
          <p>Tổng doanh thu</p>
          <h2><?= number_format($overview['total_revenue'] ?? 0, 0, ',', '.') ?>đ</h2>
          <small>Từ đơn đã hoàn thành</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card card-bookings">
          <p>Tổng đơn đặt</p>
          <h2><?= $overview['total_bookings'] ?? 0 ?></h2>
          <small>Tất cả trạng thái</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card card-confirmed">
          <p>Đã hoàn thành</p>
          <h2><?= $overview['confirmed_count'] ?? 0 ?></h2>
          <small>Đơn đã xác nhận</small>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card card-pending">
          <p>Chờ xử lý</p>
          <h2><?= $overview['pending_count'] ?? 0 ?></h2>
          <small>Đơn pending</small>
        </div>
      </div>
    </div>

    <!-- Thống kê theo tháng -->
    <?php if(count($monthly) > 0): ?>
    <div class="card mb-4">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Doanh thu 6 tháng gần nhất</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Tháng</th>
                <th>Số đơn</th>
                <th>Doanh thu</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($monthly as $m): ?>
              <tr>
                <td><strong><?= date('m/Y', strtotime($m['month'].'-01')) ?></strong></td>
                <td><?= $m['booking_count'] ?> đơn</td>
                <td><strong><?= number_format($m['revenue'], 0, ',', '.') ?>đ</strong></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light">
              <tr>
                <th>Tổng cộng</th>
                <th><?= array_sum(array_column($monthly, 'booking_count')) ?> đơn</th>
                <th><strong><?= number_format(array_sum(array_column($monthly, 'revenue')), 0, ',', '.') ?>đ</strong></th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Thống kê theo phòng -->
    <?php if(count($rooms) > 0): ?>
    <div class="card mb-4">
      <div class="card-header bg-success text-white">
        <h5 class="mb-0">Doanh thu theo phòng</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover">
            <thead class="table-light">
              <tr>
                <th>Mã phòng</th>
                <th>Tên phòng</th>
                <th>Số lượt đặt</th>
                <th>Doanh thu</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($rooms as $r): ?>
              <tr>
                <td><strong><?= htmlspecialchars($r['MaPhong']) ?></strong></td>
                <td><?= htmlspecialchars($r['TenPhong']) ?></td>
                <td><?= $r['booking_count'] ?> lượt</td>
                <td><strong><?= number_format($r['room_revenue'], 0, ',', '.') ?>đ</strong></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Danh sách đơn đã hoàn thành -->
    <div class="card">
      <div class="card-header bg-info">
        <h5 class="mb-0 text-white">Chi tiết đơn đã hoàn thành (<?= count($completed_bookings) ?>)</h5>
      </div>
      <div class="card-body p-0">
        <?php if(count($completed_bookings) > 0): ?>
        <div class="table-responsive">
          <table class="table table-bordered table-hover mb-0">
            <thead class="table-light">
              <tr>
                <th>Mã đơn</th>
                <th>Khách hàng</th>
                <th>Phòng</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Số đêm</th>
                <th>Tổng tiền</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($completed_bookings as $cb): ?>
              <tr>
                <td><strong><?= htmlspecialchars($cb['ma_dat_phong']) ?></strong></td>
                <td>
                  <?php 
                  // Hiển thị tên khách hàng từ ghi_chu nếu là walk-in
                  if(preg_match('/\[KH:\s*(.+?)\]/', $cb['ghi_chu'], $matches)){
                      echo htmlspecialchars($matches[1]);
                  } else {
                      echo htmlspecialchars($cb['customer_name'] ?? $cb['customer_email'] ?? 'N/A');
                  }
                  ?>
                </td>
                <td><?= htmlspecialchars($cb['TenPhong']) ?></td>
                <td><?= date('d/m/Y', strtotime($cb['ngay_checkin'])) ?></td>
                <td><?= date('d/m/Y', strtotime($cb['ngay_checkout'])) ?></td>
                <td><?= $cb['nights'] ?> đêm</td>
                <td><strong><?= number_format($cb['tong_tien'], 0, ',', '.') ?>đ</strong></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light">
              <tr>
                <td colspan="6" class="text-end"><strong>Tổng cộng:</strong></td>
                <td><strong class="text-primary"><?= number_format(array_sum(array_column($completed_bookings, 'tong_tien')), 0, ',', '.') ?>đ</strong></td>
              </tr>
            </tfoot>
          </table>
        </div>
        <?php else: ?>
        <div class="p-5 text-center text-muted">
          <p>Không có đơn đặt phòng nào đã hoàn thành trong khoảng thời gian này.</p>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
