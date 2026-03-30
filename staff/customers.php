<?php
require_once __DIR__ . '/../header.php';

// Kiểm tra quyền truy cập
if(!is_logged_in() || !in_array(current_user()['role'] ?? '', ['staff', 'admin'])){
    set_flash('Bạn không có quyền truy cập trang này.','danger');
    header('Location: ../index.php'); 
    exit;
}

// Xử lý tìm kiếm
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$where_clause = '';
$params = [];

if($search !== ''){
    $where_clause = " AND (full_name LIKE :search OR email LIKE :search)";
    $params[':search'] = '%' . $search . '%';
}

$sql = "SELECT user_id, full_name, email, created_at
    FROM users
    WHERE role = 'user'
    $where_clause
    ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$customers = $stmt->fetchAll();

?>

<div class="py-4">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>Quản lý khách hàng</h3>
      <a href="dashboard.php" class="btn btn-secondary">Quay lại Dashboard</a>
    </div>
    
    <?=flash()?>
    
    <!-- Tìm kiếm -->
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <form method="GET" class="row g-3">
          <div class="col-md-10">
            <label class="form-label">Tìm kiếm khách hàng</label>
            <input type="text" name="search" class="form-control" placeholder="Tên, email, số điện thoại..." value="<?=htmlspecialchars($search)?>">
          </div>
          <div class="col-md-2">
            <label class="form-label">&nbsp;</label>
            <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Danh sách khách hàng -->
    <div class="card shadow-sm">
      <div class="card-header bg-success">
        <h5 class="mb-0 text-white">Danh sách khách hàng (<?=count($customers)?> khách hàng)</h5>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="table-light">
              <tr>
                <th>Mã KH</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Ngày đăng ký</th>
                <th>Tổng tiền phòng</th>
                <th>Hành động</th>
              </tr>
            </thead>
            <tbody>
              <?php if(empty($customers)): ?>
              <tr>
                <td colspan="6" class="text-center text-muted py-5">
                  Không tìm thấy khách hàng nào
                </td>
              </tr>
              <?php else: ?>
              <?php foreach($customers as $c): ?>
              <?php
              // Tính tổng tiền phòng đã đặt
              $stmt_total = $pdo->prepare("SELECT SUM(tong_tien) as total FROM bookings WHERE user_id = :user_id");
              $stmt_total->execute([':user_id' => $c['user_id']]);
              $total_spent = $stmt_total->fetch()['total'] ?? 0;
              ?>
              <tr>
                <td><strong><?=htmlspecialchars($c['user_id'])?></strong></td>
                <td><?=htmlspecialchars($c['full_name'] ?? 'N/A')?></td>
                <td><?=htmlspecialchars($c['email'])?></td>
                <td><?=date('d/m/Y', strtotime($c['created_at']))?></td>
                <td><strong class="text-success"><?=number_format($total_spent, 0, ',', '.')?> VNĐ</strong></td>
                <td>
                  <button type="button" class="btn btn-outline-info btn-sm" data-bs-toggle="modal" data-bs-target="#modal<?=$c['user_id']?>">
                    <i class="fas fa-eye"></i> Chi tiết
                  </button>

                  <!-- Modal chi tiết -->
                  <div class="modal fade" id="modal<?=$c['user_id']?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title">Chi tiết khách hàng: <?=htmlspecialchars($c['full_name'])?></h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                          <div class="row mb-3">
                            <div class="col-md-6">
                              <h6>Thông tin cá nhân:</h6>
                              <p><strong>Mã khách hàng:</strong> <?=htmlspecialchars($c['user_id'])?></p>
                              <p><strong>Họ tên:</strong> <?=htmlspecialchars($c['full_name'] ?? 'N/A')?></p>
                              <p><strong>Email:</strong> <?=htmlspecialchars($c['email'])?></p>
                              <p><strong>Ngày đăng ký:</strong> <?=date('d/m/Y H:i', strtotime($c['created_at']))?></p>
                              <p><strong>Tổng tiền phòng:</strong> <span class="text-success fw-bold"><?=number_format($total_spent, 0, ',', '.')?> VNĐ</span></p>
                            </div>
                            <div class="col-md-6">
                              <?php
                              // Lấy lịch sử đặt phòng của khách hàng
                              $stmt_bookings = $pdo->prepare("
                                SELECT b.*, r.TenPhong, r.DonGia 
                                FROM bookings b
                                LEFT JOIN Phong r ON r.MaPhong = b.MaPhong
                                WHERE b.user_id = :user_id
                                ORDER BY b.ngay_tao DESC
                              ");
                              $stmt_bookings->execute([':user_id' => $c['user_id']]);
                              $customer_bookings = $stmt_bookings->fetchAll();
                              ?>
                              <h6>Lịch sử đặt phòng (<?=count($customer_bookings)?> đơn):</h6>
                              <?php if(empty($customer_bookings)): ?>
                              <p class="text-muted">Chưa có đặt phòng nào</p>
                              <?php else: ?>
                              <div style="max-height: 400px; overflow-y: auto;">
                                <table class="table table-sm table-bordered">
                                  <thead class="table-light">
                                    <tr>
                                      <th>Mã ĐP</th>
                                      <th>Phòng</th>
                                      <th>Ngày</th>
                                      <th>Tiền</th>
                                      <th>TT</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                    <?php foreach($customer_bookings as $cb): ?>
                                    <?php
                                    // Tính số ngày và tiền phòng
                                    $checkin = new DateTime($cb['ngay_checkin']);
                                    $checkout = new DateTime($cb['ngay_checkout']);
                                    $days = $checkout->diff($checkin)->days;
                                    $room_price = $cb['DonGia'] ?? 0;
                                    $booking_total = $days * $room_price;
                                    ?>
                                    <tr>
                                      <td><strong>#<?=$cb['id']?></strong></td>
                                      <td>
                                        <small><?=htmlspecialchars($cb['TenPhong'] ?? $cb['MaPhong'])?></small>
                                      </td>
                                      <td>
                                        <small>
                                          <?=date('d/m/Y', strtotime($cb['ngay_checkin']))?><br>
                                          <i class="fas fa-arrow-down"></i><br>
                                          <?=date('d/m/Y', strtotime($cb['ngay_checkout']))?>
                                        </small>
                                      </td>
                                      <td>
                                        <small class="text-success fw-bold">
                                          <?=number_format($booking_total, 0, ',', '.')?>đ
                                        </small><br>
                                        <small class="text-muted">(<?=$days?> ngày)</small>
                                      </td>
                                      <td>
                                        <span class="badge bg-<?php 
                                          echo $cb['trang_thai']==='confirmed'?'success':($cb['trang_thai']==='cancelled'?'danger':($cb['trang_thai']==='completed'?'secondary':'warning'));
                                        ?>">
                                          <?php
                                          $status_text = [
                                            'pending' => 'Chờ',
                                            'confirmed' => 'OK',
                                            'cancelled' => 'Hủy',
                                            'completed' => 'Xong'
                                          ];
                                          echo $status_text[$cb['trang_thai']] ?? $cb['trang_thai'];
                                          ?>
                                        </span>
                                      </td>
                                    </tr>
                                    <?php endforeach; ?>
                                  </tbody>
                                </table>
                              </div>
                              <?php endif; ?>
                            </div>
                          </div>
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
