<?php
require_once 'header.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    if(!$name || !$email || !$password){ set_flash('Vui lòng điền đầy đủ thông tin','danger'); header('Location: register.php'); exit; }

    // check existing
    $stmt = $pdo->prepare('SELECT user_id FROM users WHERE email=:email');
    $stmt->execute([':email'=>$email]);
    if($stmt->fetch()){ set_flash('Email đã được sử dụng','danger'); header('Location: register.php'); exit; }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    
    // Tạo user_id tự động - tìm số lớn nhất và tăng lên
    $stmt_max = $pdo->query("SELECT user_id FROM users WHERE user_id LIKE 'U%' ORDER BY user_id DESC LIMIT 1");
    $max_user = $stmt_max->fetchColumn();
    if($max_user){
        $num = intval(substr($max_user, 1)) + 1;
        $user_id = 'U' . str_pad($num, 2, '0', STR_PAD_LEFT);
    } else {
        $user_id = 'U01';
    }
    
    $stmt = $pdo->prepare('INSERT INTO users (user_id, full_name, email, phone, password, role) VALUES (:id, :name, :email, :phone, :password, :role)');
    $stmt->execute([':id'=>$user_id, ':name'=>$name, ':email'=>$email, ':phone'=>$phone, ':password'=>$hash, ':role'=>'user']);
    set_flash('Đăng ký thành công. Vui lòng đăng nhập.');
    header('Location: login.php'); exit;
}
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <h3 class="mb-3">Tạo tài khoản</h3>
      <form method="post">
        <div class="mb-2"><label>Họ tên</label><input name="name" class="form-control" required></div>
        <div class="mb-2"><label>Email</label><input name="email" type="email" class="form-control" required></div>
        <div class="mb-2"><label>Số điện thoại</label><input name="phone" class="form-control"></div>
        <div class="mb-2"><label>Mật khẩu</label><input name="password" type="password" class="form-control" required></div>
        <button class="btn btn-cta w-100">Đăng ký</button>
      </form>
    </div>
  </div>
</div>
<?php require_once 'footer.php'; ?>
