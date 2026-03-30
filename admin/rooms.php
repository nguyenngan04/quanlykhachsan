<?php
require_once __DIR__ . '/../header.php';
if(!is_logged_in() || !in_array(current_user()['role'] ?? '', ['admin', 'staff'])){
    set_flash('Bạn không có quyền truy cập trang này.','danger');
    header('Location: ../index.php'); exit;
}
// Thêm/sửa phòng
if(isset($_POST['save'])){
    $maphong = trim($_POST['MaPhong']);
    $tenphong = trim($_POST['TenPhong']);
    $dongia = trim($_POST['DonGia']);
    $songuoi = trim($_POST['SoNguoi']);
    $mota = trim($_POST['MoTa']);
    $hinhanh = trim($_POST['HinhAnh']);
    $trangthai = trim($_POST['TrangThai']);
    if(!$maphong || !$tenphong || !$dongia){
        set_flash('Mã, tên phòng và đơn giá là bắt buộc','danger');
        header('Location: rooms.php'); exit;
    }
    if(isset($_POST['editing'])){
        $stmt = $pdo->prepare("UPDATE Phong SET TenPhong=?, DonGia=?, SoNguoi=?, MoTa=?, HinhAnh=?, TrangThai=? WHERE MaPhong=?");
        $stmt->execute([$tenphong, $dongia, $songuoi, $mota, $hinhanh, $trangthai, $maphong]);
        set_flash('Cập nhật phòng thành công!');
    } else {
        $stmt = $pdo->prepare("INSERT INTO Phong (MaPhong, TenPhong, DonGia, SoNguoi, MoTa, HinhAnh, TrangThai) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$maphong, $tenphong, $dongia, $songuoi, $mota, $hinhanh, $trangthai]);
        set_flash('Thêm phòng thành công!');
    }
    header('Location: rooms.php'); exit;
}
// Xóa phòng
if(isset($_POST['delete'])){
    $maphong = $_POST['MaPhong'];
    $pdo->prepare("DELETE FROM Phong WHERE MaPhong=?")->execute([$maphong]);
    set_flash('Đã xóa phòng!','danger');
    header('Location: rooms.php'); exit;
}
// Lấy danh sách phòng
$rooms = $pdo->query("SELECT * FROM Phong ORDER BY MaPhong DESC")->fetchAll();
// Nếu sửa
$edit = null;
if(isset($_GET['edit'])){
    $maphong = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM Phong WHERE MaPhong=?");
    $stmt->execute([$maphong]);
    $edit = $stmt->fetch();
}
?>
<div class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="mb-0">Quản lý phòng</h3>
      <div>
        <?php if(current_user()['role'] === 'admin'): ?>
          <a href="revenue.php" class="btn btn-warning">Thống kê</a>
        <?php endif; ?>
        <a href="bookings.php" class="btn btn-primary">Đặt phòng</a>
        <a href="customers.php" class="btn btn-info">Khách hàng</a>
        <a href="promotions.php" class="btn btn-success">Khuyến mãi</a>
        <a href="../index.php" class="btn btn-outline-secondary">Trang chủ</a>
      </div>
    </div>
    <?=flash()?>
    <div class="card mb-4">
      <div class="card-body">
        <h5><?= $edit ? "Sửa phòng #".$edit['MaPhong'] : "Thêm phòng" ?></h5>
        <form method="POST">
          <input type="hidden" name="editing" value="<?= $edit ? 1 : 0 ?>">
          <div class="row mb-2">
            <div class="col-md-2"><label>Mã phòng</label><input name="MaPhong" class="form-control" value="<?= $edit['MaPhong'] ?? '' ?>" <?= $edit ? 'readonly' : '' ?> required></div>
            <div class="col-md-3"><label>Tên phòng</label><input name="TenPhong" class="form-control" value="<?= $edit['TenPhong'] ?? '' ?>" required></div>
            <div class="col-md-2"><label>Đơn giá</label><input name="DonGia" class="form-control" value="<?= $edit['DonGia'] ?? '' ?>" required></div>
            <div class="col-md-1"><label>Số người</label><input name="SoNguoi" class="form-control" value="<?= $edit['SoNguoi'] ?? '2' ?>"></div>
            <div class="col-md-2"><label>Trạng thái</label><input name="TrangThai" class="form-control" value="<?= $edit['TrangThai'] ?? 'Trống' ?>"></div>
            <div class="col-md-2"><label>Hình ảnh (URL)</label><input name="HinhAnh" class="form-control" value="<?= $edit['HinhAnh'] ?? '' ?>"></div>
          </div>
          <div class="mb-2"><label>Mô tả</label><textarea name="MoTa" class="form-control"><?= $edit['MoTa'] ?? '' ?></textarea></div>
          <button class="btn btn-primary" name="save">Lưu</button>
          <?php if($edit): ?>
          <a href="rooms.php" class="btn btn-secondary">Hủy</a>
          <?php endif; ?>
        </form>
      </div>
    </div>
    <div class="card mb-4 shadow">
      <div class="card-header"> Danh sách phòng</div>
      <div class="card-body p-0">
        <table class="table table-bordered table-hover mb-0">
          <thead class="table-light">
            <tr>
              <th>Mã phòng</th><th>Tên phòng</th><th>Đơn giá</th><th>Số người</th><th>Trạng thái</th><th>Hình ảnh</th><th>Hành động</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($rooms as $r): ?>
            <tr>
              <td><?=htmlspecialchars($r['MaPhong'])?></td>
              <td><?=htmlspecialchars($r['TenPhong'])?></td>
              <td><?=number_format($r['DonGia'])?></td>
              <td><?=htmlspecialchars($r['SoNguoi'])?></td>
              <td><?=htmlspecialchars($r['TrangThai'])?></td>
              <td><?php if($r['HinhAnh']): ?><img src="<?=htmlspecialchars($r['HinhAnh'])?>" style="max-width:60px"><?php endif; ?></td>
              <td>
                <a href="rooms.php?edit=<?=$r['MaPhong']?>" class="btn btn-warning btn-sm">Sửa</a>
                <form method="POST" style="display:inline" onsubmit="return confirm('Xóa phòng này?')">
                  <input type="hidden" name="MaPhong" value="<?=$r['MaPhong']?>">
                  <button name="delete" class="btn btn-danger btn-sm">Xóa</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../footer.php'; ?>
