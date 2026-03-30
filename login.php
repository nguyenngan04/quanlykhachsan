<?php
require_once 'header.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    if(!$email || !$password){ set_flash('Vui lòng điền email và mật khẩu','danger'); header('Location: login.php'); exit; }
   $stmt = $pdo->prepare('SELECT user_id, email, password, full_name, role FROM users WHERE email=:email');
    $stmt->execute([':email'=>$email]);
    $user = $stmt->fetch();
    
    if(!$user){
        set_flash('Email hoặc mật khẩu không đúng','danger'); header('Location: login.php'); exit;
    }
    
    // Kiểm tra password: admin và staff dùng plain text, user dùng hash
    $password_valid = false;
    if($user['role'] === 'admin' || $user['role'] === 'staff'){
        $password_valid = ($password === $user['password']);
    } else {
        $password_valid = password_verify($password, $user['password']);
    }
    
    if(!$password_valid){
        set_flash('Email hoặc mật khẩu không đúng','danger'); header('Location: login.php'); exit;
    }
    unset($user['password']);
    // Regenerate session id to avoid session fixation and ensure a fresh session
    session_regenerate_id(true);
    $_SESSION['user'] = $user;
    set_flash('Đăng nhập thành công');
    
    // Redirect theo role
    if($user['role'] === 'admin'){
        header('Location: admin/bookings.php'); exit;
    } elseif($user['role'] === 'staff'){
        header('Location: staff/bookings.php'); exit;
    } else {
        header('Location: index.php'); exit;
    }
}
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-4">
      <h3 class="mb-3">Đăng nhập</h3>
      <form method="post">
        <div class="mb-2"><label>Email</label><input name="email" type="email" class="form-control" required></div>
        <div class="mb-2"><label>Mật khẩu</label><input name="password" type="password" class="form-control" required></div>
        <button class="btn btn-cta w-100">Đăng nhập</button>
      </form>
    </div>
  </div>
</div>
<?php require_once 'footer.php'; ?>
