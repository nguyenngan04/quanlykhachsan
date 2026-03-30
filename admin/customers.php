<?php
require_once __DIR__ . '/../header.php';
if(!is_logged_in() || !in_array(current_user()['role'] ?? '', ['admin', 'staff'])){
    set_flash('Bạn không có quyền truy cập trang này.','danger');
    header('Location: ../index.php'); exit;
}

// Xử lý xóa khách hàng
if(isset($_POST['delete'])){
    $user_id = $_POST['user_id'];
    $pdo->prepare("DELETE FROM users WHERE user_id=? AND role='user'")->execute([$user_id]);
    set_flash('Đã xóa khách hàng!','danger');
    header('Location: customers.php'); exit;
}

// Tìm kiếm
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where_clause = '';
$params = [];

if($search !== ''){
    $where_clause = " AND (full_name LIKE :search OR email LIKE :search OR phone LIKE :search)";
    $params[':search'] = '%' . $search . '%';
}

// Lấy danh sách khách hàng từ bảng users
$sql = "SELECT user_id, full_name, email, phone, created_at FROM users WHERE role='user' $where_clause ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$customers = $stmt->fetchAll();
?>
<div class="py-5">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3>Quản lý khách hàng</h3>
      <div>
        <?php if(current_user()['role'] === 'admin'): ?>
          <a href="revenue.php" class="btn btn-warning">Thống kê</a>
        <?php endif; ?>
        <a href="bookings.php" class="btn btn-primary">Đặt phòng</a>
        <a href="rooms.php" class="btn btn-secondary">Phòng</a>
        <a href="promotions.php" class="btn btn-success">Khuyến mãi</a>
        <a href="../index.php" class="btn btn-outline-secondary">Trang chủ</a>
      </div>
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
    <div class="card shadow">
      <div class="card-header bg-primary">
        <h5 class="mb-0 text-white">Danh sách khách hàng (<?=count($customers)?> khách hàng)</h5>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-bordered table-hover mb-0">
            <thead class="table-light">
              <tr>
                <th>Mã KH</th>
                <th>Tên khách hàng</th>
                <th>Email</th>
                <th>Số điện thoại</th>
                <th>Ngày đăng ký</th>
                <th>Hành động</th>
              </tr>
            </thead>
            <tbody>
              <?php if(empty($customers)): ?>
              <tr>
                <td colspan="6" class="text-center text-muted py-4">Không có khách hàng nào</td>
              </tr>
              <?php else: ?>
              <?php foreach($customers as $c): ?>
              <tr>
                <td><strong><?=htmlspecialchars($c['user_id'])?></strong></td>
                <td><?=htmlspecialchars($c['full_name'] ?? 'N/A')?></td>
                <td><?=htmlspecialchars($c['email'])?></td>
                <td><?=htmlspecialchars($c['phone'] ?? 'N/A')?></td>
                <td><?=date('d/m/Y H:i', strtotime($c['created_at']))?></td>
                <td>
                  <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modal<?=$c['user_id']?>">
                    👁 Chi tiết
                  </button>
                  <form method="POST" style="display:inline" onsubmit="return confirm('Xóa khách hàng này? Tất cả đặt phòng của khách hàng này cũng sẽ bị xóa!')">
                    <input type="hidden" name="user_id" value="<?=$c['user_id']?>">
                    <button name="delete" class="btn btn-danger btn-sm">🗑 Xóa</button>
                  </form>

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
                              <p><strong>Số điện thoại:</strong> <?=htmlspecialchars($c['phone'] ?? 'N/A')?></p>
                              <p><strong>Ngày đăng ký:</strong> <?=date('d/m/Y H:i', strtotime($c['created_at']))?></p>
                            </div>
                            <div class="col-md-6">
                              <?php
                              // Lấy lịch sử đặt phòng của khách hàng
                              $stmt_bookings = $pdo->prepare("
                                SELECT b.*, r.TenPhong 
                                FROM bookings b
                                LEFT JOIN Phong r ON r.MaPhong = b.MaPhong
                                WHERE b.user_id = :user_id
                                ORDER BY b.created_at DESC
                                LIMIT 5
                              ");
                              $stmt_bookings->execute([':user_id' => $c['user_id']]);
                              $customer_bookings = $stmt_bookings->fetchAll();
                              ?>
                              <h6>Lịch sử đặt phòng (<?=count($customer_bookings)?> lần):</h6>
                              <?php if(empty($customer_bookings)): ?>
                              <p class="text-muted">Chưa có đặt phòng nào</p>
                              <?php else: ?>
                              <ul class="list-group">
                                <?php foreach($customer_bookings as $cb): ?>
                                <li class="list-group-item">
                                  <small>
                                    <strong>#<?=$cb['id']?></strong> - <?=htmlspecialchars($cb['TenPhong'] ?? $cb['MaPhong'])?><br>
                                    <?=date('d/m/Y', strtotime($cb['checkin']))?> → <?=date('d/m/Y', strtotime($cb['checkout']))?><br>
                                    <span class="badge bg-<?php 
                                      echo $cb['status']==='confirmed'?'success':($cb['status']==='cancelled'?'danger':'warning');
                                    ?>">
                                      <?php
                                      $status_text = [
                                        'pending' => 'Chờ xác nhận',
                                        'confirmed' => 'Đã xác nhận',
                                        'cancelled' => 'Đã hủy',
                                        'completed' => 'Hoàn thành'
                                      ];
                                      echo $status_text[$cb['status']] ?? $cb['status'];
                                      ?>
                                    </span>
                                  </small>
                                </li>
                                <?php endforeach; ?>
                              </ul>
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
