<?php
require_once 'header.php';
$q = $_GET['q'] ?? '';
$rooms = get_rooms($q);
// Lấy khuyến mãi đang hoạt động để hiển thị cho tất cả người dùng (kể cả chưa đăng nhập)
$promos = get_active_promotions();
?>
<?php if(!empty($promos)): ?>
<section id="promotions" class="my-4">
  <h4 class="mb-3">Khuyến mãi hiện có</h4>
  <div class="row g-3">
    <?php foreach($promos as $p): ?>
      <div class="col-md-4">
        <div class="alert alert-success mb-0 position-relative">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <div>
              <strong><?=htmlspecialchars($p['code'])?></strong> — <?=htmlspecialchars($p['name'])?>
            </div>
            <?php if(!empty($p['discount_percent'])): ?>
              <span class="badge bg-danger ms-2" style="font-size: 0.9rem;">Giảm <?=htmlspecialchars($p['discount_percent'])?>%</span>
            <?php endif; ?>
          </div>
          <?php
            $from = !empty($p['valid_from']) ? (new DateTime($p['valid_from']))->format('Y-m-d') : null;
            $to = !empty($p['valid_to']) ? (new DateTime($p['valid_to']))->format('Y-m-d') : null;
          ?>
          <div class="small text-muted">
            <?php if($from && $to): ?>
              Từ <?=htmlspecialchars($from)?> đến <?=htmlspecialchars($to)?>
            <?php elseif($from): ?>
              Bắt đầu: <?=htmlspecialchars($from)?>
            <?php elseif($to): ?>
              Đến: <?=htmlspecialchars($to)?>
            <?php else: ?>
              Không thời hạn
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
<section id="rooms" class="my-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Các phòng nổi bật</h3>
    <form class="d-flex" method="get" action="index.php" style="max-width:420px;">
      <input class="form-control me-2" name="q" value="<?=htmlspecialchars($q)?>" placeholder="Tìm theo tên hoặc mô tả...">
      <button class="btn btn-outline-dark">Tìm</button>
    </form>
  </div>

  <div class="row g-4">
    <?php if(empty($rooms)): ?>
      <div class="col-12"><div class="card p-4">Không tìm thấy phòng phù hợp.</div></div>
    <?php endif; ?>
    <?php foreach($rooms as $r): ?>
      <div class="col-md-4">
        <div class="card room-card overflow-hidden shadow-sm" 
             style="transition: transform 0.3s, box-shadow 0.3s; border:none; height:100%;">

          <div style="position:relative; height:250px; overflow:hidden; background:#f0f0f0;">
            <img src="<?=htmlspecialchars($r['HinhAnh'] ?: 'https://source.unsplash.com/800x600/?hotel,bedroom')?>"
                 alt="<?=htmlspecialchars($r['TenPhong'])?>"
                 style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;"
                 onerror="this.src='https://source.unsplash.com/800x600/?hotel,bedroom';">
          </div>

          <div class="card-body d-flex flex-column">
            <h5 class="card-title" style="color:var(--primary); font-weight:bold;">
              <?=htmlspecialchars($r['TenPhong'])?>
            </h5>

            <p class="card-text text-muted" style="font-size:0.95rem; flex-grow:1;">
              <?=htmlspecialchars(mb_substr($r['MoTa'], 0, 90))?>...
            </p>

            <div class="d-flex justify-content-between align-items-center mt-3">
              <div class="price-tag" 
                   style="color:var(--accent); font-weight:bold; font-size:1.1rem;">
                <?=number_format($r['DonGia'], 0, ',', '.')?> ₫
              </div>

              <a href="room.php?id=<?=$r['MaPhong']?>" 
                 class="btn btn-sm btn-cta">Chi tiết</a>
            </div>

          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php require_once 'footer.php'; ?>
