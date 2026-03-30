<?php
require_once __DIR__ . '/../header.php';

if(!is_logged_in()){
    set_flash('Vui lòng đăng nhập để đặt phòng.','warning');
    header('Location: ' . BASE_URL . 'login.php'); exit;
}

$room_id = trim($_GET['MaPhong'] ?? '');
$room = get_room($room_id);
if(!$room){
    echo '<div class="alert alert-warning">Phòng không tồn tại.</div>'; require_once __DIR__ . '/../footer.php'; exit;
}

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $location = trim($_POST['location'] ?? '');
    $checkin = trim($_POST['checkin'] ?? '');
    $checkout = trim($_POST['checkout'] ?? '');
    $guests = (int)($_POST['guests'] ?? 1);
    $notes = trim($_POST['notes'] ?? '');
    $promo_code = strtoupper(trim($_POST['promo_code'] ?? ''));

    if(!$location || !in_array($location, ['HCM', 'HN'])) $errors[] = 'Vui lòng chọn địa điểm hợp lệ.';
    if(!$checkin || !strtotime($checkin)) $errors[] = 'Vui lòng chọn ngày nhận phòng hợp lệ.';
    if(!$checkout || !strtotime($checkout)) $errors[] = 'Vui lòng chọn ngày trả phòng hợp lệ.';
    if(strtotime($checkout) <= strtotime($checkin)) $errors[] = 'Ngày trả phòng phải sau ngày nhận phòng.';
    if($guests < 1) $errors[] = 'Số khách phải lớn hơn 0.';

    if(empty($errors)){
        try{
            // create bookings table if not exists
            $pdo->exec("CREATE TABLE IF NOT EXISTS bookings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id VARCHAR(10) NOT NULL,
                MaPhong VARCHAR(10) NOT NULL,
                location ENUM('HCM','HN') NOT NULL,
                ngay_checkin DATE NOT NULL,
                ngay_checkout DATE NOT NULL,
                guests INT DEFAULT 1,
                notes TEXT,
                total_amount DECIMAL(12,2) DEFAULT 0,
                status ENUM('pending','confirmed','cancelled') DEFAULT 'pending',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

            // Alter table to add columns if they don't exist
            try{
                $pdo->exec("ALTER TABLE bookings ADD COLUMN location ENUM('HCM','HN') NOT NULL DEFAULT 'HCM';");
            } catch(Exception $e){}
            try{
                $pdo->exec("ALTER TABLE bookings ADD COLUMN total_amount DECIMAL(12,2) DEFAULT 0;");
            } catch(Exception $e){}
            try{
                $pdo->exec("ALTER TABLE bookings ADD COLUMN promo_code VARCHAR(50) DEFAULT NULL;");
            } catch(Exception $e){}
            try{
                $pdo->exec("ALTER TABLE bookings ADD COLUMN discount_amount DECIMAL(12,2) DEFAULT 0;");
            } catch(Exception $e){}
            try{
                $pdo->exec("ALTER TABLE bookings ADD COLUMN original_amount DECIMAL(12,2) DEFAULT 0;");
            } catch(Exception $e){}

            // Tính số ngày và tổng tiền
            $checkin_date = new DateTime($checkin);
            $checkout_date = new DateTime($checkout);
            $num_nights = $checkout_date->diff($checkin_date)->days;
            $original_amount = $num_nights * $room['DonGia'];
            
            // Áp dụng mã khuyến mãi từ database
            $discount_percent = 0;
            $promo_name = null;
            $promo_id = null;
            $today = date('Y-m-d');
            
            if($promo_code){
              $stmt_promo = $pdo->prepare(
                'SELECT id_km, ma_khuyen_mai as code, ten_chuong_trinh as name, phan_tram_giam as discount_percent, ngay_bat_dau as valid_from, ngay_ket_thuc as valid_to FROM promotions WHERE ma_khuyen_mai = :code AND trang_thai = 1'
              );
              $stmt_promo->execute([':code' => $promo_code]);
              $promo = $stmt_promo->fetch();

              if($promo){
                  // Kiểm tra: yêu cầu khoảng đặt phòng nằm hoàn toàn trong khoảng khuyến mãi do admin chỉ định
                  $checkin_dt = new DateTime($checkin);
                  $checkout_dt = new DateTime($checkout);
                  if(!empty($promo['valid_from'])){
                    $valid_from_dt = new DateTime($promo['valid_from']);
                    if($checkin_dt < $valid_from_dt){
                      $errors[] = 'Mã khuyến mãi chỉ áp dụng cho các đặt phòng bắt đầu từ ' . $valid_from_dt->format('Y-m-d') . ' trở đi.';
                      throw new Exception('Promo requires checkin >= valid_from');
                    }
                  }
                  if(!empty($promo['valid_to'])){
                    $valid_to_dt = new DateTime($promo['valid_to']);
                    if($checkout_dt > $valid_to_dt){
                      $errors[] = 'Mã khuyến mãi chỉ áp dụng cho các đặt phòng kết thúc trước hoặc bằng ' . $valid_to_dt->format('Y-m-d') . '.';
                      throw new Exception('Promo requires checkout <= valid_to');
                    }
                  }

                $discount_percent = $promo['discount_percent'];
                $promo_name = $promo['name'];
                $promo_id = $promo['id_km'];
              } else {
                $errors[] = 'Mã khuyến mãi không hợp lệ hoặc đã hết hạn!';
                throw new Exception('Invalid promo code');
              }
            }
            
            $discount_amount = $original_amount * ($discount_percent / 100);
            $total_amount = $original_amount - $discount_amount;

            // Kiểm tra user_id có tồn tại trong bảng users không
            $user_id = current_user()['user_id'];
            $check_user = $pdo->prepare('SELECT user_id FROM users WHERE user_id = :user_id');
            $check_user->execute([':user_id' => $user_id]);
            if(!$check_user->fetch()){
                $errors[] = 'Lỗi: Tài khoản không hợp lệ. Vui lòng đăng xuất và đăng nhập lại.';
                throw new Exception('User not found in database');
            }

            $stmt = $pdo->prepare('INSERT INTO bookings (loai_dat_phong,user_id,MaPhong,chi_nhanh,ngay_checkin,ngay_checkout,so_khach,ghi_chu,tong_tien,promotion_id,trang_thai) VALUES (:loai_dat_phong,:user_id,:MaPhong,:chi_nhanh,:ngay_checkin,:ngay_checkout,:so_khach,:ghi_chu,:tong_tien,:promotion_id,:trang_thai)');
            $stmt->execute([
                ':loai_dat_phong' => 'online',
                ':user_id' => $user_id,
                ':MaPhong' => $room_id,
                ':chi_nhanh' => $location,
                ':ngay_checkin' => $checkin,
                ':ngay_checkout' => $checkout,
                ':so_khach' => $guests,
                ':ghi_chu' => $notes,
                ':tong_tien' => $total_amount,
                ':promotion_id' => $promo_id,
                ':trang_thai' => 'pending',
            ]);

            if($discount_percent > 0){
                set_flash('Đặt phòng thành công với giảm giá ' . $discount_percent . '%! Chúng tôi sẽ liên hệ để xác nhận.', 'success');
            } else {
                set_flash('Đặt phòng thành công. Chúng tôi sẽ liên hệ để xác nhận.', 'success');
            }
            header('Location: ' . BASE_URL . 'index.php'); exit;
        } catch(Exception $e){
            $errors[] = 'Lỗi hệ thống: ' . $e->getMessage();
        }
    }
}

?>

<div class="py-5">
  <div class="container">
    <div class="page-title d-flex align-items-center mb-4">
      <div class="brand-mark" style="width:56px;height:56px;"></div>
      <div class="ms-3">
        <h2 class="mb-0">Đặt phòng</h2>
        <div class="text-muted small"><?=htmlspecialchars($room['TenPhong'] ?? 'Phòng')?></div>
      </div>
    </div>

    <?php if(!empty($errors)): ?>
      <div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $err): ?><li><?=htmlspecialchars($err)?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <div class="row">
      <div class="col-md-8">
        <form method="post" action="<?= BASE_URL ?>customer/book.php?MaPhong=<?=urlencode($room_id)?>" id="bookingForm">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Địa điểm</label>
          <select name="location" class="form-select" required>
            <option value="">-- Chọn địa điểm --</option>
            <option value="HCM" <?=($_POST['location'] ?? '') === 'HCM' ? 'selected' : ''?>>TP. Hồ Chí Minh</option>
            <option value="HN" <?=($_POST['location'] ?? '') === 'HN' ? 'selected' : ''?>>Hà Nội</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Nhận phòng</label>
          <input id="checkin" type="date" name="checkin" class="form-control" value="<?=htmlspecialchars($_POST['checkin'] ?? '')?>" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Trả phòng</label>
          <input id="checkout" type="date" name="checkout" class="form-control" value="<?=htmlspecialchars($_POST['checkout'] ?? '')?>" required>
        </div>
      </div>
      <div class="row g-3 mt-1">
        <div class="col-md-4">
          <label class="form-label">Số khách</label>
          <input type="number" name="guests" min="1" max="10" class="form-control" value="<?=htmlspecialchars($_POST['guests'] ?? $room['SoNguoi'] ?? 1)?>" required>
        </div>
      </div>
      
      <?php
      // Lấy danh sách mã khuyến mãi đang hoạt động
      $today = date('Y-m-d');
      $active_promos = $pdo->query("
          SELECT ma_khuyen_mai as code, ten_chuong_trinh as name, phan_tram_giam as discount_percent FROM promotions 
          WHERE trang_thai = 1 
          AND (ngay_bat_dau IS NULL OR ngay_bat_dau <= '$today')
          AND (ngay_ket_thuc IS NULL OR ngay_ket_thuc >= '$today')
          ORDER BY phan_tram_giam DESC
      ")->fetchAll();
      ?>
      
      <?php if(!empty($active_promos)): ?>
      <div class="row g-3 mt-1">
        <div class="col-md-8">
          <label class="form-label">Mã khuyến mãi (không bắt buộc)</label>
          <div class="input-group">
            <input type="text" name="promo_code" id="promo_code" class="form-control text-uppercase" 
                   placeholder="Nhập mã khuyến mãi" value="<?=htmlspecialchars($_POST['promo_code'] ?? '')?>">
            <button type="button" class="btn btn-outline-success" onclick="checkPromo()">Áp dụng</button>
          </div>
          <small class="text-muted">
            Mã khả dụng: 
            <?php foreach($active_promos as $idx => $ap): ?>
              <strong class="text-success"><?= $ap['code'] ?></strong> (<?= $ap['discount_percent'] ?>%)<?= $idx < count($active_promos)-1 ? ', ' : '' ?>
            <?php endforeach; ?>
          </small>
          <div id="promoMessage" class="mt-2"></div>
        </div>
      </div>
      <?php endif; ?>
      
      <div class="row g-3 mt-3">
        <div class="col-12">
          <div class="card border-primary" id="priceCalculation" style="display:none;">
            <div class="card-body">
              <div class="d-flex justify-content-between mb-2">
                <span><strong>Số đêm:</strong></span>
                <span id="totalNights">0</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <span>Giá phòng:</span>
                <span><?=number_format($room['DonGia'])?>đ × <span id="nightsCount">0</span> đêm</span>
              </div>
              <div class="d-flex justify-content-between mb-2" id="originalPrice" style="display:none;">
                <span>Tạm tính:</span>
                <span id="originalAmount">0đ</span>
              </div>
              <div class="d-flex justify-content-between mb-2 text-success" id="discountRow" style="display:none;">
                <span><strong>Giảm giá (<span id="discountPercent">0</span>%):</strong></span>
                <span id="discountAmount">-0đ</span>
              </div>
              <hr>
              <div class="d-flex justify-content-between">
                <span class="h5 mb-0"><strong>Tổng thanh toán:</strong></span>
                <span class="h4 mb-0 text-primary"><strong id="totalAmount">0đ</strong></span>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <div class="mt-3">
        <label class="form-label">Ghi chú (yêu cầu đặc biệt)</label>
        <textarea name="notes" class="form-control" rows="4"><?=htmlspecialchars($_POST['notes'] ?? '')?></textarea>
      </div>
      <div class="mt-3">
        <button class="btn btn-cta" type="submit">Xác nhận đặt phòng</button>
        <a class="btn btn-outline-secondary ms-2" href="<?= BASE_URL ?>index.php">Hủy</a>
      </div>
    </form>
      </div>

      <div class="col-md-4">
        <div class="card">
          <img src="<?=htmlspecialchars($room['HinhAnh'])?>" class="card-img-top" alt="<?=htmlspecialchars($room['TenPhong'])?>" style="height: 200px; object-fit: cover;">
          <div class="card-body">
            <h5 class="card-title"><?=htmlspecialchars($room['TenPhong'])?></h5>
            <p class="card-text text-muted small"><?=htmlspecialchars($room['MoTa'] ?? '')?></p>
            <div class="mt-3">
              <div class="d-flex justify-content-between mb-2">
                <span>Đơn giá:</span>
                <strong class="text-primary"><?=number_format($room['DonGia'])?>đ/đêm</strong>
              </div>
              <div class="d-flex justify-content-between">
                <span>Số người tối đa:</span>
                <strong><?=$room['SoNguoi']?> người</strong>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Client-side date validation and price calculation
(() => {
  const toISODate = d => d.toISOString().slice(0,10);
  const today = new Date();
  const checkin = document.getElementById('checkin');
  const checkout = document.getElementById('checkout');
  const form = document.getElementById('bookingForm');
  const priceCalculation = document.getElementById('priceCalculation');
  const totalNights = document.getElementById('totalNights');
  const nightsCount = document.getElementById('nightsCount');
  const originalAmount = document.getElementById('originalAmount');
  const discountAmount = document.getElementById('discountAmount');
  const discountPercent = document.getElementById('discountPercent');
  const totalAmount = document.getElementById('totalAmount');
  const originalPrice = document.getElementById('originalPrice');
  const discountRow = document.getElementById('discountRow');
  const promoMessage = document.getElementById('promoMessage');
  const pricePerNight = <?=$room['DonGia']?>;
  
  if(!checkin || !checkout || !form) return;
  
  // Danh sách mã khuyến mãi từ server
  const promotions = <?= json_encode(array_column($active_promos ?? [], 'discount_percent', 'code')) ?>;
  let currentDiscount = 0;

  // Hàm tính tổng tiền
  const calculateTotal = () => {
    if(checkin.value && checkout.value){
      const ciDate = new Date(checkin.value);
      const coDate = new Date(checkout.value);
      
      if(coDate > ciDate){
        const nights = Math.ceil((coDate - ciDate) / (1000 * 60 * 60 * 24));
        const original = nights * pricePerNight;
        const discount = original * (currentDiscount / 100);
        const total = original - discount;
        
        totalNights.textContent = nights;
        if(nightsCount) nightsCount.textContent = nights;
        if(originalAmount) originalAmount.textContent = new Intl.NumberFormat('vi-VN').format(original) + 'đ';
        
        if(currentDiscount > 0 && originalPrice && discountRow){
          originalPrice.style.display = 'flex';
          discountRow.style.display = 'flex';
          discountPercent.textContent = currentDiscount;
          discountAmount.textContent = '-' + new Intl.NumberFormat('vi-VN').format(discount) + 'đ';
          totalAmount.textContent = new Intl.NumberFormat('vi-VN').format(total) + 'đ';
        } else {
          if(originalPrice) originalPrice.style.display = 'none';
          if(discountRow) discountRow.style.display = 'none';
          totalAmount.textContent = new Intl.NumberFormat('vi-VN').format(total) + 'đ';
        }
        
        priceCalculation.style.display = 'block';
      } else {
        priceCalculation.style.display = 'none';
      }
    } else {
      priceCalculation.style.display = 'none';
    }
  };
  
  // Hàm kiểm tra mã khuyến mãi
  window.checkPromo = function() {
    if(!promoMessage) return;
    
    const promoInput = document.getElementById('promo_code');
    const code = promoInput.value.trim().toUpperCase();
    
    if(!code){
      promoMessage.innerHTML = '<div class="alert alert-warning py-2">Vui lòng nhập mã khuyến mãi</div>';
      return;
    }
    
    if(promotions[code]){
      currentDiscount = promotions[code];
      promoMessage.innerHTML = '<div class="alert alert-success py-2">Áp dụng thành công! Giảm <strong>' + currentDiscount + '%</strong></div>';
      promoInput.value = code;
      calculateTotal();
    } else {
      currentDiscount = 0;
      promoMessage.innerHTML = '<div class="alert alert-danger py-2">Mã khuyến mãi không hợp lệ</div>';
      calculateTotal();
    }
  };

  const setMinDates = () => {
    const minCheckin = toISODate(today);
    checkin.min = minCheckin;
    
    // Nếu checkin có giá trị, set checkout min = checkin + 1 ngày
    if(checkin.value){
      const ci = new Date(checkin.value);
      const minCheckout = new Date(ci.getTime() + 24*60*60*1000);
      checkout.min = toISODate(minCheckout);
      
      // Nếu checkout hiện tại <= checkin, tự động set checkout = checkin + 1
      if(checkout.value && new Date(checkout.value) <= ci){
        checkout.value = toISODate(minCheckout);
      }
    } else {
      // Nếu chưa chọn checkin, set checkout min = today + 1
      const minCheckout = new Date(today.getTime() + 24*60*60*1000);
      checkout.min = toISODate(minCheckout);
    }
    
    calculateTotal();
  };

  // Initialize
  setMinDates();
  
  // Khi thay đổi checkin
  checkin.addEventListener('change', () => {
    setMinDates();
    // Clear checkout nếu nó không hợp lệ
    if(checkout.value && checkin.value && new Date(checkout.value) <= new Date(checkin.value)){
      checkout.value = '';
    }
    calculateTotal();
  });

  // Khi thay đổi checkout
  checkout.addEventListener('change', calculateTotal);

  // Validate khi submit
  form.addEventListener('submit', (e) => {
    if(checkin.value && checkout.value){
      const ciDate = new Date(checkin.value);
      const coDate = new Date(checkout.value);
      if(coDate <= ciDate){
        e.preventDefault();
        alert('Ngày trả phòng phải sau ngày nhận phòng!');
        checkout.focus();
        return false;
      }
    }
  });
})();
</script>

<?php require_once __DIR__ . '/../footer.php'; ?>
