<?php
require_once __DIR__ . '/header.php';

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if($name === '') $errors[] = 'Vui lòng nhập tên.';
    if($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Vui lòng nhập email hợp lệ.';
    if($message === '') $errors[] = 'Vui lòng nhập nội dung liên hệ.';

    if(empty($errors)){
        try{
            // create contacts table if missing
            $pdo->exec("CREATE TABLE IF NOT EXISTS contacts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(150) NOT NULL,
                email VARCHAR(200) NOT NULL,
                phone VARCHAR(60) DEFAULT NULL,
                message TEXT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

            $stmt = $pdo->prepare('INSERT INTO contacts (name,email,phone,message) VALUES (:name,:email,:phone,:message)');
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':phone' => $phone,
                ':message' => $message,
            ]);

            set_flash('Cảm ơn bạn! Tin nhắn đã được gửi.', 'success');
            header('Location: lienhe.php');
            exit;
        } catch (Exception $e){
            $errors[] = 'Lỗi lưu dữ liệu: ' . $e->getMessage();
        }
    }
}
?>

<div class="py-5">
  <div class="container">
    <h2>Liên hệ</h2>

    <?php if(!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach($errors as $err): ?>
            <li><?=htmlspecialchars($err)?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?=flash()?>

    <div class="row mt-4">
      <div class="col-md-7">
        <form method="post" action="lienhe.php" novalidate>
          <div class="mb-3">
            <label class="form-label">Họ và tên</label>
            <input type="text" name="name" class="form-control" value="<?=htmlspecialchars($_POST['name'] ?? '')?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?=htmlspecialchars($_POST['email'] ?? '')?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control" value="<?=htmlspecialchars($_POST['phone'] ?? '')?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Nội dung</label>
            <textarea name="message" rows="6" class="form-control" required><?=htmlspecialchars($_POST['message'] ?? '')?></textarea>
          </div>
          <button class="btn btn-cta" type="submit">Gửi</button>
        </form>
      </div>
      <div class="col-md-5">
        <div class="card p-4">
          <h5>Thông tin liên hệ</h5>
          <p class="mb-1"><strong>Điện thoại:</strong> (+84) 0123456567</p>
          <p class="mb-1"><strong>Email:</strong> info@royalhotel.example</p>
          <p class="mb-1"><strong>Địa chỉ:</strong> 180 Cao Lỗ, Phường 1, Quận 8. Thành phố Hồ Chí Minh</p>
          <hr>
          <p>Gọi trực tiếp để đặt phòng nhanh hoặc yêu cầu hỗ trợ ngay.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
