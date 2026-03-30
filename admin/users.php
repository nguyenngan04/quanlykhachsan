<link rel="stylesheet" href="../assets/css/style.css">
<?php
require_once __DIR__ . '/../header.php';

if(!is_logged_in() || current_user()['role'] !== 'admin'){
    set_flash('Bạn không có quyền truy cập trang này.','danger');
    header('Location: ../index.php'); exit;
}

// Xử lý cập nhật user
if(isset($_POST['update_user'])){
    $user_id = $_POST['user_id'];
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $role = $_POST['role'];
    
    try {
        // Kiểm tra email trùng
        $stmt = $pdo->prepare('SELECT user_id FROM users WHERE email = :email AND user_id != :id');
        $stmt->execute([':email' => $email, ':id' => $user_id]);
        if($stmt->fetch()){
            set_flash('Email đã được sử dụng bởi người dùng khác!','danger');
        } else {
            $stmt = $pdo->prepare('UPDATE users SET full_name = :name, email = :email, phone = :phone, role = :role WHERE user_id = :id');
            $stmt->execute([
                ':name' => $full_name,
                ':email' => $email,
                ':phone' => $phone,
                ':role' => $role,
                ':id' => $user_id
            ]);
            set_flash('Cập nhật thông tin thành công!','success');
        }
    } catch(Exception $e){
        set_flash('Lỗi: ' . $e->getMessage(),'danger');
    }
    header("Location: users.php"); exit;
}

// Xử lý xóa user
if(isset($_POST['delete_user'])){
    $user_id = $_POST['user_id'];
    try {
        $stmt = $pdo->prepare('SELECT role FROM users WHERE user_id = :id');
        $stmt->execute([':id' => $user_id]);
        $user = $stmt->fetch();
        
        if($user && $user['role'] !== 'admin'){
            $pdo->prepare("DELETE FROM users WHERE user_id = :id")->execute([':id' => $user_id]);
            set_flash('Đã xóa người dùng!','success');
        } else {
            set_flash('Không thể xóa tài khoản admin!','danger');
        }
    } catch(Exception $e){
        set_flash('Lỗi: ' . $e->getMessage(),'danger');
    }
    header("Location: users.php"); exit;
}

// Lấy danh sách users
$stmt = $pdo->query("
    SELECT u.*, 
           COUNT(DISTINCT b.id) as total_bookings,
           SUM(CASE WHEN b.status = 'pending' THEN 1 ELSE 0 END) as pending_bookings,
           SUM(CASE WHEN b.status = 'confirmed' THEN 1 ELSE 0 END) as confirmed_bookings,
           SUM(b.total_amount) as total_spent
    FROM users u
    LEFT JOIN bookings b ON u.user_id = b.user_id
    GROUP BY u.user_id
    ORDER BY u.user_id DESC
");
$users = $stmt->fetchAll();
?>

<div class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3>Quản lý người dùng</h3>
      <div>
        <a href="bookings.php" class="btn btn-primary">Đặt phòng</a>
        <a href="promotions.php" class="btn btn-success">Khuyến mãi</a>
        <a href="customers.php" class="btn btn-warning">Khách hàng</a>
        <a href="../index.php" class="btn btn-outline-secondary">Trang chủ</a>
      </div>
    </div>

    <?= flash() ?>

    <div class="card shadow">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Danh sách người dùng đã đăng ký</h5>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover table-bordered mb-0">
            <thead class="table-light">
              <tr>
                <th>User ID</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Vai trò</th>
                <th>Tổng ĐP</th>
                <th>Chờ XN</th>
                <th>Đã XN</th>
                <th>Tổng tiền</th>
                <th width="100px">Hành động</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($users as $user): ?>
                <tr class="<?= $user['role'] === 'admin' ? 'table-warning' : '' ?>">
                  <td><strong><?= htmlspecialchars($user['user_id']) ?></strong></td>
                  <td><?= htmlspecialchars($user['full_name']) ?></td>
                  <td><?= htmlspecialchars($user['email']) ?></td>
                  <td>
                    <?php if($user['role'] === 'admin'): ?>
                      <span class="badge bg-danger">Admin</span>
                    <?php elseif($user['role'] === 'staff'): ?>
                      <span class="badge bg-info">Staff</span>
                    <?php else: ?>
                      <span class="badge bg-secondary">User</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center">
                    <span class="badge bg-info"><?= $user['total_bookings'] ?? 0 ?></span>
                  </td>
                  <td class="text-center">
                    <?php if($user['pending_bookings'] > 0): ?>
                      <span class="badge bg-warning"><?= $user['pending_bookings'] ?></span>
                    <?php else: ?>
                      <span class="text-muted">0</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center">
                    <?php if($user['confirmed_bookings'] > 0): ?>
                      <span class="badge bg-success"><?= $user['confirmed_bookings'] ?></span>
                    <?php else: ?>
                      <span class="text-muted">0</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-end">
                    <strong class="text-primary"><?= number_format($user['total_spent'] ?? 0) ?>đ</strong>
                  </td>
                  <td class="text-center">
                    <?php if($user['role'] !== 'admin'): ?>
                      <button type="button" class="btn btn-warning btn-sm me-1" 
                        data-bs-toggle="modal" 
                        data-bs-target="#editModal"
                        data-user-id="<?= $user['user_id'] ?>"
                        data-full-name="<?= htmlspecialchars($user['full_name']) ?>"
                        data-email="<?= htmlspecialchars($user['email']) ?>"
                        data-phone="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                        data-role="<?= $user['role'] ?>"
                        title="Sửa">
              
                      </button>
                      <form method="POST" class="d-inline" onsubmit="return confirm('Xóa user này? Tất cả đặt phòng sẽ bị ảnh hưởng!')">
                        <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
                        <button type="submit" name="delete_user" class="btn btn-danger btn-sm" title="Xóa">
                          
                        </button>
                      </form>
                    <?php else: ?>
                      <span class="text-muted">-</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      <div class="card-footer text-muted">
        <small>Tổng số người dùng: <strong><?= count($users) ?></strong></small>
      </div>
    </div>

    <!-- Thống kê -->
    <?php
    $regular_users = array_filter($users, fn($u) => $u['role'] !== 'admin');
    $total_users = count($regular_users);
    $total_bookings = array_sum(array_column($regular_users, 'total_bookings'));
    $total_revenue = array_sum(array_column($regular_users, 'total_spent'));
    ?>
    <div class="row mt-4">
      <div class="col-md-4">
        <div class="card text-center bg-light">
          <div class="card-body">
            <h3 class="text-primary"><?= $total_users ?></h3>
            <p class="mb-0">Tổng khách hàng</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-center bg-light">
          <div class="card-body">
            <h3 class="text-info"><?= $total_bookings ?></h3>
            <p class="mb-0">Tổng đặt phòng</p>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-center bg-light">
          <div class="card-body">
            <h3 class="text-success"><?= number_format($total_revenue) ?>đ</h3>
            <p class="mb-0">Tổng doanh thu</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal sửa user -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title" id="editModalLabel"> Sửa thông tin người dùng</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form method="POST" action="users.php">
        <div class="modal-body">
          <input type="hidden" name="user_id" id="edit_user_id">
          
          <div class="mb-3">
            <label for="edit_full_name" class="form-label">Họ tên:</label>
            <input type="text" class="form-control" id="edit_full_name" name="full_name" required>
          </div>
          
          <div class="mb-3">
            <label for="edit_email" class="form-label">Email:</label>
            <input type="email" class="form-control" id="edit_email" name="email" required>
          </div>
          
          <div class="mb-3">
            <label for="edit_phone" class="form-label">Số điện thoại:</label>
            <input type="text" class="form-control" id="edit_phone" name="phone">
          </div>
          
          <div class="mb-3">
            <label for="edit_role" class="form-label">Vai trò:</label>
            <select class="form-select" id="edit_role" name="role" required>
              <option value="user">User (Khách hàng)</option>
              <option value="staff">Staff (Nhân viên)</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
          <button type="submit" name="update_user" class="btn btn-warning">Cập nhật</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  // Điền dữ liệu vào modal khi click nút sửa
  const editModal = document.getElementById('editModal');
  editModal.addEventListener('show.bs.modal', function(event) {
    const button = event.relatedTarget;
    
    document.getElementById('edit_user_id').value = button.getAttribute('data-user-id');
    document.getElementById('edit_full_name').value = button.getAttribute('data-full-name');
    document.getElementById('edit_email').value = button.getAttribute('data-email');
    document.getElementById('edit_phone').value = button.getAttribute('data-phone');
    document.getElementById('edit_role').value = button.getAttribute('data-role');
  });
</script>

<?php require_once __DIR__ . '/../footer.php'; ?>
