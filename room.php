<?php
require_once 'header.php';

// MaPhong là VARCHAR (P001…), không được ép (int)
$id = $_GET['id'] ?? '';
$room = get_room($id);

if(!$room){
    echo '<div class="container my-5"><div class="alert alert-warning">Phòng không tồn tại.</div></div>';
    require_once 'footer.php';
    exit;
}

// Gallery fix sẵn
$room_thumbnails = [
    'P001' => [
        "https://i.pinimg.com/1200x/c8/64/e1/c864e1d81a904c1bb7381193738d8653.jpg",
        "https://i.pinimg.com/1200x/cc/12/85/cc1285d498b01fde59afc9f1e8261d30.jpg",
        "https://i.pinimg.com/736x/5c/09/7a/5c097a9c0f287ecfc9fa9eb61a5f282c.jpg",
        "https://i.pinimg.com/736x/32/da/ed/32daed9436740f952c86e22455b8d0d2.jpg",
        "https://i.pinimg.com/736x/79/8e/4e/798e4ecf5e488d81bb435de03c6aff9b.jpg"
    ],

    'P002' => [
        "https://i.pinimg.com/736x/aa/71/3e/aa713e53cf8cc40cadaa507d0c3cb4d8.jpg",
        "https://i.pinimg.com/1200x/b2/ac/87/b2ac87a104a967ca21b59ee70a24c32b.jpg",
        "https://i.pinimg.com/1200x/a6/e8/1e/a6e81edbe6c303b3ee42d77123355dee.jpg",
        "https://i.pinimg.com/736x/c3/ad/38/c3ad3832f4c0138d7d3cf9bd04593389.jpg",
        "https://i.pinimg.com/736x/c5/3a/a5/c53aa5b6c8c2cf3ab2a15b4afca08ac8.jpg"
    ],

    'P003' => [
        "https://i.pinimg.com/1200x/c3/01/ca/c301ca882921034836198cb9f4b51248.jpg",
        "https://i.pinimg.com/736x/78/7c/f1/787cf19fba7ccde249f52e9af7d958e4.jpg",
        "https://i.pinimg.com/736x/79/8e/4e/798e4ecf5e488d81bb435de03c6aff9b.jpg",
        "https://i.pinimg.com/736x/5c/09/7a/5c097a9c0f287ecfc9fa9eb61a5f282c.jpg",
        "https://i.pinimg.com/736x/32/da/ed/32daed9436740f952c86e22455b8d0d2.jpg"
    ],

     'P004' => [
        "https://i.pinimg.com/736x/0c/b4/fc/0cb4fcf650770bf25fb7b8fa4b048da0.jpg",
        "https://i.pinimg.com/1200x/c3/01/ca/c301ca882921034836198cb9f4b51248.jpg",
        "https://i.pinimg.com/1200x/a5/71/90/a5719049e6e1b3da87c0c8237e4e8c4f.jpg",
        "https://i.pinimg.com/1200x/ab/31/03/ab31031c58aaf3161854c5de11661ac0.jpg",
        "https://i.pinimg.com/1200x/47/83/ec/4783eca3e5b0122e6ac8cfd759b24de6.jpg",
        "https://i.pinimg.com/1200x/3e/a6/6e/3ea66eaf3cabef46746a9c06e4b08e81.jpg"
    ],

     'P005' => [
        "https://i.pinimg.com/1200x/4e/3e/16/4e3e167427d35b1c2a88bd546ab97064.jpg",
        "https://i.pinimg.com/736x/9d/2d/c7/9d2dc7351d04efc5f0301eef741b3d08.jpg",
        "https://i.pinimg.com/736x/ee/15/78/ee1578fd108976c257c7da810024c9ea.jpg",
        "https://i.pinimg.com/736x/e5/01/f5/e501f503fb377144655553fca8cc3022.jpg"
    ],

     'P006' => [
        "https://i.pinimg.com/1200x/dc/59/6f/dc596fadf95cef34529eba57dcd6f3f3.jpg",
        "https://i.pinimg.com/736x/9d/2d/c7/9d2dc7351d04efc5f0301eef741b3d08.jpg",
        "https://i.pinimg.com/1200x/10/75/d4/1075d45f31e4a85b215c9f5a1e19caeb.jpg",
        "https://i.pinimg.com/736x/c6/9b/99/c69b9929ffd37af009928f369b93126e.jpg"
    ],

     'P007' => [
        "https://i.pinimg.com/1200x/dc/59/6f/dc596fadf95cef34529eba57dcd6f3f3.jpg",
        "https://i.pinimg.com/1200x/74/07/2f/74072f14571da6ce248414d19a50d2b8.jpg",
        "https://i.pinimg.com/1200x/10/75/d4/1075d45f31e4a85b215c9f5a1e19caeb.jpg",
        "https://i.pinimg.com/736x/c6/9b/99/c69b9929ffd37af009928f369b93126e.jpg"
],

     'P008' => [
        "https://i.pinimg.com/1200x/80/82/fa/8082fa0898b68cbde825c6e86fb8cd1c.jpg",
        "https://i.pinimg.com/1200x/82/f2/b7/82f2b7832d5688c5e4d90c2cb241df1f.jpg",
        "https://i.pinimg.com/736x/3f/55/aa/3f55aa5011bfb4537a5f67af1e9331f3.jpg",
        "https://i.pinimg.com/736x/6c/45/fa/6c45fa77e97da3d596e9aff299b1e0df.jpg"
    ],

     'P009' => [
        "https://i.pinimg.com/736x/ca/a5/25/caa525cb792a80eb153ee2cbe9f75072.jpg",
        "https://i.pinimg.com/1200x/4f/a8/99/4fa8999a3f7d8d36b154a28fe8295ef0.jpg",
        "https://i.pinimg.com/736x/d7/88/4b/d7884bee9a3e2beadd39311f22dac89b.jpg",
        "https://i.pinimg.com/1200x/b8/13/d3/b813d378757e0d948015dae8c983a598.jpg"
    ],

     'P010' => [
        "https://i.pinimg.com/736x/92/d4/4f/92d44fe6bbff791af2c8d174774af6bb.jpg",
        "https://i.pinimg.com/1200x/73/ca/7e/73ca7e111aa5a5f11573953cb6d8ee4a.jpg",
        "https://i.pinimg.com/736x/fe/e0/89/fee089bfd0fc64a8713ab9b7a4e154f1.jpg",
        "https://i.pinimg.com/1200x/57/39/2d/57392dedeb9bada70b8661f63eddc5cd.jpg",
        "https://i.pinimg.com/736x/5b/5e/92/5b5e923833ab1ebbe961b57a41deb974.jpg",
        "https://i.pinimg.com/1200x/54/36/b9/5436b94cafc445c683492f4ae12e2c78.jpg"
    ],

     'P011' => [
        "https://i.pinimg.com/1200x/fa/94/38/fa94384804e1be1350aa2286fe53b4ee.jpg",
        "https://i.pinimg.com/1200x/22/20/e5/2220e5db31e4e730868648cad2d77605.jpg",
        "https://i.pinimg.com/736x/2a/31/d4/2a31d4370011d6946d0928e6f3d9514e.jpg",
        "https://i.pinimg.com/1200x/1a/6d/0b/1a6d0b3e56d4f457ac153d622c732476.jpg"
    ],

     'P012' => [
        "https://i.pinimg.com/1200x/8a/d7/a5/8ad7a5b20bbc799e0601d441f6382846.jpg",
        "https://i.pinimg.com/1200x/fd/b2/52/fdb252a49ca19de05ddf107e21d7f203.jpg",
        "https://i.pinimg.com/1200x/05/de/20/05de209bed6f6dbd7d8eb696a4102623.jpg",
        "https://i.pinimg.com/1200x/d4/a2/66/d4a266426ab1eeb51732c37029951e12.jpg"
    ],

     'P013' => [
        "https://i.pinimg.com/736x/44/78/87/4478874d834e0ebe5f1dd7d65ce89ff2.jpg",
        "https://i.pinimg.com/1200x/42/71/08/427108b77e188d0931b2a91a44175ad4.jpg",
        "https://i.pinimg.com/736x/73/1d/e1/731de1a21799a7bbc1201ad914a8d187.jpg",
        "https://i.pinimg.com/1200x/b4/b8/f3/b4b8f3bf4c2ba13ea25239f9d54d0a8b.jpg"
    ],

     'P014' => [
        "https://i.pinimg.com/736x/98/3d/49/983d4914f4ba9e3d6f737a8937415466.jpg",
        "https://i.pinimg.com/736x/8b/0f/02/8b0f025d9a9b679900ee184ff4804cca.jpg",
        "https://i.pinimg.com/736x/62/cd/b6/62cdb68cddcbb5939f25ffe557614e28.jpg",
        "https://i.pinimg.com/736x/ca/e8/1b/cae81bfcc98ad248dc0e5b161f8c62ff.jpg"
    ],

     'P015' => [
        "https://i.pinimg.com/1200x/7d/5c/e1/7d5ce16f7643a4e39f40bb182689db76.jpg",
        "https://i.pinimg.com/1200x/d7/19/2a/d7192ad5445f4ad334be8f77f8d509bf.jpg",
        "https://i.pinimg.com/736x/7f/2e/7c/7f2e7c088604a59cb59f4f148e5542ac.jpg",
        "https://i.pinimg.com/736x/59/61/c9/5961c9f7c525161397b6569dc7668207.jpg"
    ],
];
// Lấy mảng thumbnail của phòng hiện tại, nếu không có thì để rỗng
$key = strtoupper(trim($room['MaPhong']));
$gallery = $room_thumbnails[$key] ?? [];


?>
<script>
function setMainImage(src, element) {
    document.getElementById('mainImage').src = src;
    document.querySelectorAll('.thumb').forEach(img => img.classList.remove('active'));
    element.classList.add('active');
}
</script>

<div class="py-5">
  <div class="container">

    <div class="d-flex align-items-center mb-4">
      <div class="brand-mark" style="width:48px;height:48px; margin-right:12px;"></div>
      <div>
        <h2 class="mb-0"><?= htmlspecialchars($room['TenPhong']) ?></h2>
        <small class="text-muted">Chi tiết phòng</small>
      </div>
    </div>

    <div class="row g-4">

      <!-- GALLERY -->
      <div class="col-lg-7">

        <div class="mb-3">
          <img id="mainImage"
             src="<?= htmlspecialchars($room['HinhAnh']) ?>"
             alt="<?= htmlspecialchars($room['TenPhong']) ?>"
             onerror="this.src='https://i.pinimg.com/736x/c0/89/94/c089945ddf2a69ce6a30cb9a91c6d718.jpg'">

        </div>

        <div class="gallery-line">

           <img src="<?= htmlspecialchars($room['HinhAnh']) ?>"
                class="thumb active"
                onclick="setMainImage(this.src, this)"
                onerror="this.src='https://i.pinimg.com/736x/c0/89/94/c089945ddf2a69ce6a30cb9a91c6d718.jpg';">
                


  <?php foreach ($gallery as $img): ?>
    <img src="<?= htmlspecialchars($img) ?>" 
         class="thumb"
         onclick="setMainImage(this.src, this)"
         onerror="this.src='https://i.pinimg.com/736x/c0/89/94/c089945ddf2a69ce6a30cb9a91c6d718.jpg'">
<?php endforeach; ?>


        </div>

      </div>

      <!-- DETAILS -->
      <div class="col-lg-5">
        <div class="card shadow-sm">
          <div class="card-body">

            <h3 class="card-title price-tag">
              <?= number_format($room['DonGia'], 0, ',', '.') ?>đ
              <small class="text-muted" style="font-size:0.7em;">/ đêm</small>
            </h3>

            <div class="mb-3">
              <span class="badge bg-accent"
                    style="background-color:var(--accent)!important; color:#ffffff; font-size:1rem; text-shadow: 0 1px 2px rgba(62,53,41,0.3);">
                Sức chứa: <?= $room['SoNguoi'] ?> khách
              </span>
            </div>

            <hr>

            <h5>Mô tả</h5>
            <p style="white-space:pre-wrap; line-height:1.8; font-size:0.95rem;">
              <?= nl2br(htmlspecialchars($room['MoTa'])) ?>
            </p>

            <hr>

            <h5>Tiện nghi</h5>
            <ul class="list-unstyled">
              <li>Wi-Fi miễn phí</li>
              <li>Máy lạnh</li>
              <li>TV màn hình phẳng</li>
              <li>Phòng tắm riêng</li>
              <li>Giường cao cấp</li>
              <li>Dọn phòng hàng ngày</li>
            </ul>

            <hr>

            <?php if(is_logged_in()): ?>
              <a href="<?=BASE_URL?>customer/book.php?MaPhong=<?= urlencode($room['MaPhong']) ?>" 
                 class="btn btn-cta w-100"> Đặt phòng ngay</a>
            <?php else: ?>
              <a href="<?=BASE_URL?>login.php" class="btn btn-outline-secondary w-100">
                Đăng nhập để đặt phòng
              </a>
            <?php endif; ?>

            <a href="<?=BASE_URL?>index.php" class="btn btn-outline-secondary w-100 mt-2">
              Quay lại danh sách
            </a>

          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<style>
  .cursor-pointer { cursor: pointer; transition: transform 0.2s; }
  .cursor-pointer:hover { transform: scale(1.05); }
  #mainImage { transition: opacity 0.3s; }
  
  .gallery-line {
    display: flex;
    gap: 8px;
    margin-top: 15px;
    overflow-x: auto;
    padding-bottom: 8px;
  }
  
  .gallery-line .thumb {
    flex: 0 0 auto;
    width: 140px;
    height: 95px;
    object-fit: cover;
    border-radius: 10px;
    border: 3px solid #d9d5cf;
    cursor: pointer;
    transition: all 0.3s ease;
  }
  
  .gallery-line .thumb:hover {
    transform: scale(1.05);
    border-color: var(--accent);
    box-shadow: 0 5px 15px rgba(168,163,153,0.4);
  }
  
  .gallery-line .thumb.active {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px var(--accent);
  }
  
  .gallery-line::-webkit-scrollbar {
    height: 6px;
  }
  
  .gallery-line::-webkit-scrollbar-thumb {
    background: #b3ada0;
    border-radius: 4px;
  }
  
  .gallery-line::-webkit-scrollbar-thumb:hover {
    background: var(--accent);
  }
</style>

<?php require_once 'footer.php'; ?>
