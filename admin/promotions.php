<?php
require_once __DIR__ . '/../header.php';
if(!is_logged_in() || !in_array(current_user()['role'] ?? '', ['admin', 'staff'])){
    set_flash('Bạn không có quyền truy cập trang này.','danger');
    header('Location: ../index.php'); exit;
}

// Bảng promotions đã được tạo trong db.sql với tên cột tiếng Việt

// Xử lý thêm mã khuyến mãi
if(isset($_POST['add_promo']) && current_user()['role'] === 'admin'){
    $code = strtoupper(trim($_POST['code']));
    $name = trim($_POST['name']);
    $discount = (int)$_POST['discount'];
    $valid_from = trim($_POST['valid_from']);
    $valid_to = trim($_POST['valid_to']);
    
    if($code && $name && $discount > 0 && $discount <= 100){
        try {
            $stmt = $pdo->prepare('INSERT INTO promotions (ma_khuyen_mai, ten_chuong_trinh, phan_tram_giam, ngay_bat_dau, ngay_ket_thuc) VALUES (:code, :name, :discount, :from, :to)');
            $stmt->execute([
                ':code' => $code,
                ':name' => $name,
                ':discount' => $discount,
                ':from' => $valid_from ?: null,
                ':to' => $valid_to ?: null
            ]);
            set_flash('Đã thêm mã khuyến mãi thành công!', 'success');
        } catch(Exception $e){
            set_flash('Lỗi: ' . $e->getMessage(), 'danger');
        }
    } else {
        set_flash('Vui lòng điền đầy đủ thông tin hợp lệ!', 'danger');
    }
    header('Location: promotions.php'); exit;
}

// Xử lý sửa mã khuyến mãi
if(isset($_POST['update_promo']) && current_user()['role'] === 'admin'){
    $id = (int)$_POST['id'];
    $name = trim($_POST['name']);
    $discount = (int)$_POST['discount'];
    $valid_from = trim($_POST['valid_from']);
    $valid_to = trim($_POST['valid_to']);
    
    if($name && $discount > 0 && $discount <= 100){
        try {
            $stmt = $pdo->prepare('UPDATE promotions SET ten_chuong_trinh = :name, phan_tram_giam = :discount, ngay_bat_dau = :from, ngay_ket_thuc = :to WHERE id_km = :id');
            $stmt->execute([
                ':name' => $name,
                ':discount' => $discount,
                ':from' => $valid_from ?: null,
                ':to' => $valid_to ?: null,
                ':id' => $id
            ]);
            set_flash('Đã cập nhật mã khuyến mãi thành công!', 'success');
        } catch(Exception $e){
            set_flash('Lỗi: ' . $e->getMessage(), 'danger');
        }
    } else {
        set_flash('Vui lòng điền đầy đủ thông tin hợp lệ!', 'danger');
    }
    header('Location: promotions.php'); exit;
}

// Xử lý xóa
if(isset($_POST['delete']) && current_user()['role'] === 'admin'){
    $id = (int)$_POST['id'];
    $pdo->prepare('DELETE FROM promotions WHERE id_km = ?')->execute([$id]);
    set_flash('Đã xóa mã khuyến mãi!', 'success');
    header('Location: promotions.php'); exit;
}

// Xử lý bật/tắt
if(isset($_POST['toggle']) && current_user()['role'] === 'admin'){
    $id = (int)$_POST['id'];
    $pdo->prepare('UPDATE promotions SET trang_thai = NOT trang_thai WHERE id_km = ?')->execute([$id]);
    set_flash('Đã cập nhật trạng thái!', 'success');
    header('Location: promotions.php'); exit;
}

// Lấy danh sách khuyến mãi
$promos = $pdo->query('SELECT id_km as id, ma_khuyen_mai as code, ten_chuong_trinh as name, phan_tram_giam as discount_percent, ngay_bat_dau as valid_from, ngay_ket_thuc as valid_to, trang_thai as is_active, ngay_tao as created_at FROM promotions ORDER BY ngay_tao DESC')->fetchAll();
?>

<div class="py-5">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3>Quản lý mã khuyến mãi</h3>
      <div>
        <?php if(current_user()['role'] === 'admin'): ?>
          <a href="revenue.php" class="btn btn-warning">Thống kê</a>
        <?php endif; ?>
        <a href="bookings.php" class="btn btn-primary">Đặt phòng</a>
        <a href="rooms.php" class="btn btn-secondary">Phòng</a>
        <a href="customers.php" class="btn btn-info">Khách hàng</a>
        <a href="../index.php" class="btn btn-outline-secondary">Trang chủ</a>
      </div>
    </div>

    <?= flash() ?>

    <!-- Form thêm mã khuyến mãi - Chỉ admin -->
    <?php if(current_user()['role'] === 'admin'): ?>
    <div class="card shadow mb-4">
      <div class="card-header bg-success">
        <h5 class="mb-0 text-white">Thêm mã khuyến mãi mới</h5>
      </div>
      <div class="card-body">
        <form method="POST" class="row g-3">
          <div class="col-md-3">
            <label class="form-label">Mã khuyến mãi <span class="text-danger">*</span></label>
            <input type="text" name="code" class="form-control text-uppercase" placeholder="VD: SUMMER2025" required>
            <small class="text-muted">Chữ hoa, không dấu, không khoảng trắng</small>
          </div>
          <div class="col-md-3">
            <label class="form-label">Tên chương trình <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" placeholder="VD: Khuyến mãi mùa hè" required>
          </div>
          <div class="col-md-2">
            <label class="form-label">Giảm giá (%) <span class="text-danger">*</span></label>
            <input type="number" name="discount" class="form-control" min="1" max="100" placeholder="10" required>
          </div>
          <div class="col-md-2">
            <label class="form-label">Từ ngày</label>
            <input type="date" name="valid_from" class="form-control">
          </div>
          <div class="col-md-2">
            <label class="form-label">Đến ngày</label>
            <input type="date" name="valid_to" class="form-control">
          </div>
          <div class="col-12">
            <button type="submit" name="add_promo" class="btn btn-success">
              Thêm mã khuyến mãi
            </button>
          </div>
        </form>
      </div>
    </div>
    <?php endif; ?>

    <!-- Danh sách mã khuyến mãi -->
    <div class="card shadow">
      <div class="card-header bg-primary">
        <h5 class="mb-0 text-white">Danh sách mã khuyến mãi (<?= count($promos) ?>)</h5>
      </div>
      <div class="card-body p-0">
        <?php if(empty($promos)): ?>
          <div class="alert alert-info m-3">Chưa có mã khuyến mãi nào. Hãy thêm mới!</div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover table-bordered mb-0">
              <thead class="table-light">
                <tr>
                  <th width="50px">ID</th>
                  <th>Mã</th>
                  <th>Tên chương trình</th>
                  <th width="100px">Giảm giá</th>
                  <th>Thời gian hiệu lực</th>
                  <th width="100px">Trạng thái</th>
                  <th width="150px">Hành động</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach($promos as $p): ?>
                  <?php
                  $today = date('Y-m-d');
                  $status = 'active'; // mặc định là hoạt động
                  
                  if($p['valid_from'] && $today < $p['valid_from']) {
                      $status = 'not_started'; // chưa bắt đầu
                  } elseif($p['valid_to'] && $today > $p['valid_to']) {
                      $status = 'expired'; // đã hết hạn
                  }
                  ?>
                  <tr class="<?= $p['is_active'] && $status === 'active' ? '' : 'table-secondary' ?>">
                    <td><?= $p['id'] ?></td>
                    <td>
                      <strong class="text-primary"><?= htmlspecialchars($p['code']) ?></strong>
                    </td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td class="text-center">
                      <span class="badge bg-success fs-6"><?= $p['discount_percent'] ?>%</span>
                    </td>
                    <td>
                      <?php if($p['valid_from'] || $p['valid_to']): ?>
                        <?= $p['valid_from'] ? date('d/m/Y', strtotime($p['valid_from'])) : '...' ?>
                        →
                        <?= $p['valid_to'] ? date('d/m/Y', strtotime($p['valid_to'])) : '...' ?>
                      <?php else: ?>
                        <span class="text-muted">Không giới hạn</span>
                      <?php endif; ?>
                    </td>
                    <td class="text-center">
                      <?php if($p['is_active'] && $status === 'active'): ?>
                        <span class="badge bg-success">Hoạt động</span>
                      <?php elseif($status === 'not_started'): ?>
                        <span class="badge bg-info">Chưa bắt đầu</span>
                      <?php elseif($status === 'expired'): ?>
                        <span class="badge bg-warning">Hết hạn</span>
                      <?php else: ?>
                        <span class="badge bg-secondary">Tắt</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if(current_user()['role'] === 'admin'): ?>
                      <button type="button" class="btn btn-sm btn-info me-1" 
                        data-bs-toggle="modal" 
                        data-bs-target="#editModal"
                        data-id="<?= $p['id'] ?>"
                        data-code="<?= htmlspecialchars($p['code']) ?>"
                        data-name="<?= htmlspecialchars($p['name']) ?>"
                        data-discount="<?= $p['discount_percent'] ?>"
                        data-from="<?= $p['valid_from'] ?>"
                        data-to="<?= $p['valid_to'] ?>"
                        title="Sửa">
                        Sửa
                      </button>
                      <form method="POST" class="d-inline">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <button type="submit" name="toggle" class="btn btn-sm btn-warning" title="Bật/Tắt">
                          <?= $p['is_active'] ? 'Tắt' : 'Bật' ?>
                        </button>
                      </form>
                      <form method="POST" class="d-inline" onsubmit="return confirm('Xóa mã khuyến mãi này?')">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <button type="submit" name="delete" class="btn btn-sm btn-danger" title="Xóa">
                          Xóa
                        </button>
                      </form>
                      <?php else: ?>
                        <span class="text-muted">Chỉ xem</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Modal sửa mã khuyến mãi -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-info text-white">
            <h5 class="modal-title" id="editModalLabel">Sửa mã khuyến mãi</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form method="POST" action="promotions.php">
            <div class="modal-body">
              <input type="hidden" name="id" id="edit_id">
              
              <div class="mb-3">
                <label class="form-label">Mã khuyến mãi</label>
                <input type="text" id="edit_code" class="form-control" readonly disabled>
                <small class="text-muted">Mã khuyến mãi không thể thay đổi</small>
              </div>
              
              <div class="mb-3">
                <label class="form-label">Tên chương trình <span class="text-danger">*</span></label>
                <input type="text" name="name" id="edit_name" class="form-control" required>
              </div>
              
              <div class="mb-3">
                <label class="form-label">Giảm giá (%) <span class="text-danger">*</span></label>
                <input type="number" name="discount" id="edit_discount" class="form-control" min="1" max="100" required>
              </div>
              
              <div class="mb-3">
                <label class="form-label">Từ ngày</label>
                <input type="date" name="valid_from" id="edit_from" class="form-control">
              </div>
              
              <div class="mb-3">
                <label class="form-label">Đến ngày</label>
                <input type="date" name="valid_to" id="edit_to" class="form-control">
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
              <button type="submit" name="update_promo" class="btn btn-info">Cập nhật</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="alert alert-info mt-4">
      <h6>Hướng dẫn:</h6>
      <ul class="mb-0">
        <li>Mã khuyến mãi phải là chữ HOA, không dấu, không khoảng trắng</li>
        <li>Giảm giá từ 1% đến 100%</li>
        <li>Có thể thiết lập thời gian hiệu lực hoặc để trống (không giới hạn)</li>
        <li>Bật/Tắt trạng thái để kiểm soát việc sử dụng mã</li>
        <li>Khách hàng chỉ có thể sử dụng mã đang hoạt động và còn hiệu lực</li>
      </ul>
    </div>

  </div>
</div>

<script>
  // Điền dữ liệu vào modal khi click nút sửa
  const editModal = document.getElementById('editModal');
  if(editModal){
    editModal.addEventListener('show.bs.modal', function(event) {
      const button = event.relatedTarget;
      
      document.getElementById('edit_id').value = button.getAttribute('data-id');
      document.getElementById('edit_code').value = button.getAttribute('data-code');
      document.getElementById('edit_name').value = button.getAttribute('data-name');
      document.getElementById('edit_discount').value = button.getAttribute('data-discount');
      document.getElementById('edit_from').value = button.getAttribute('data-from') || '';
      document.getElementById('edit_to').value = button.getAttribute('data-to') || '';
    });
  }
</script>

<?php require_once __DIR__ . '/../footer.php'; ?>

