<?php
require_once __DIR__ . '/../header.php';

// Kiểm tra quyền truy cập
if(!is_logged_in() || !in_array(current_user()['role'] ?? '', ['staff', 'admin'])){
    set_flash('Bạn không có quyền truy cập trang này.','danger');
    header('Location: ../index.php'); 
    exit;
}

// Lấy danh sách phòng
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$where_clause = '';
$params = [];

if($search !== ''){
    $where_clause = " WHERE TenPhong LIKE :search OR MoTa LIKE :search OR MaPhong LIKE :search";
    $params[':search'] = '%' . $search . '%';
}

$sql = "SELECT * FROM Phong $where_clause ORDER BY MaPhong";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rooms = $stmt->fetchAll();

?>

<div class="py-4">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>Danh sách phòng</h3>
      <a href="dashboard.php" class="btn btn-secondary">Quay lại trang chủ</a>
    </div>
    
    <?=flash()?>
    
    <!-- Tìm kiếm -->
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <form method="GET" class="row g-3">
          <div class="col-md-10">
            <label class="form-label">Tìm kiếm phòng</label>
            <input type="text" name="search" class="form-control" placeholder="Tên phòng, mã phòng..." value="<?=htmlspecialchars($search)?>">
          </div>
          <div class="col-md-2">
            <label class="form-label">&nbsp;</label>
            <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Danh sách phòng -->
    <div class="row">
      <?php if(empty($rooms)): ?>
      <div class="col-12">
        <div class="alert alert-info text-center">
          Không tìm thấy phòng nào
        </div>
      </div>
      <?php else: ?>
      <?php foreach($rooms as $room): ?>
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm h-100">
          <?php if($room['HinhAnh']): ?>
          <img src="<?=htmlspecialchars($room['HinhAnh'])?>" class="card-img-top" style="height: 200px; object-fit: cover;" alt="<?=htmlspecialchars($room['TenPhong'])?>">
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title"><?=htmlspecialchars($room['TenPhong'])?></h5>
            <p class="text-muted mb-1"><small>Mã phòng: <strong><?=htmlspecialchars($room['MaPhong'])?></strong></small></p>
            <p class="card-text"><?=htmlspecialchars(substr($room['MoTa'] ?? '', 0, 100))?><?=strlen($room['MoTa'] ?? '')>100?'...':''?></p>
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="badge bg-info">👤 <?=$room['SoNguoi']?> người</span>
              <span class="text-success fw-bold"><?=number_format($room['DonGia'])?> VNĐ/đêm</span>
            </div>
            <div class="mb-2">
              <span class="badge bg-<?=$room['TrangThai']==='Trống'?'success':'danger'?>">
                <?=$room['TrangThai']?>
              </span>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
