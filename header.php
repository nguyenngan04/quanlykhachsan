<?php
require_once __DIR__ . '/functions.php';
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Royal Hotel</title>
  <link rel="preconnect" href="https://fonts.gstatic.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="<?=BASE_URL?>assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="<?=BASE_URL?>index.php">
      <div class="brand-mark"></div>
      <span class="ms-2 hotel-name">Royal Hotel</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?=BASE_URL?>index.php">Trang chủ</a></li>
        <li class="nav-item"><a class="nav-link" href="<?=BASE_URL?>index.php#rooms">Phòng</a></li>
        <li class="nav-item"><a class="nav-link" href="<?=BASE_URL?>lienhe.php">Liên hệ</a></li>
        <li class="nav-item"><a class="nav-link" href="<?=BASE_URL?>gioithieu.php">Giới thiệu</a></li>
      </ul>
      <div class="d-flex align-items-center">
        <?php if(is_logged_in()): ?>
          <div class="me-3 text-white">Xin chào, <?=htmlspecialchars(current_user()['full_name'] ?? current_user()['email'])?></div>
          <?php if(in_array(current_user()['role'], ['admin', 'staff'])): ?>
            <?php if(current_user()['role'] === 'admin'): ?>
              <a class="btn btn-warning me-2" href="<?=BASE_URL?>admin/bookings.php">Quản trị</a>
            <?php else: ?>
              <a class="btn btn-warning me-2" href="<?=BASE_URL?>staff/dashboard.php">Nhân viên</a>
            <?php endif; ?>
          <?php else: ?>
            <a class="btn btn-warning me-2" href="<?=BASE_URL?>customer/my_bookings.php">
              <i class="fas fa-history"></i> Lịch sử đặt phòng
            </a>
          <?php endif; ?>
          <a class="btn btn-outline-light" href="<?=BASE_URL?>logout.php">Đăng xuất</a>
        <?php else: ?>
          <a class="btn btn-login me-2" href="<?=BASE_URL?>login.php">Đăng nhập</a>
          <a class="btn btn-outline-light" href="<?=BASE_URL?>register.php">Đăng ký</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<header class="hero">
  <div class="container">
    <div class="hero-inner">
      <h1>Royal Hotel</h1>
      <p class="lead">Trải nghiệm sự sang trọng — Tiện nghi hoàn hảo cho hành trình của bạn</p>
      <a href="<?=BASE_URL?>index.php#rooms" class="btn btn-cta">Xem phòng</a>
    </div>
  </div>
</header>
<main class="container my-5">
<?=flash()?>
