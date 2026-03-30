<?php
require_once __DIR__ . '/header.php';
?>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<section class="py-5" style="background: linear-gradient(135deg, #fafafa 0%, #f0eeeb 100%); padding:60px 0 !important;">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6">
        <div style="position:relative; padding:40px; background:rgba(255,255,255,0.85); border-radius:25px; box-shadow:0 15px 50px rgba(122,117,104,0.15); backdrop-filter:blur(10px); border:2px solid rgba(168,163,153,0.2);">
          <div style="position:absolute; top:-15px; left:30px; background:var(--accent); color:#ffffff; padding:10px 25px; border-radius:15px; font-weight:700; font-size:0.85rem; box-shadow:0 5px 20px rgba(168,163,153,0.4); font-family:'Inter', sans-serif;">
            <i class="fas fa-crown" style="margin-right:8px;"></i>KHÁCH SẠN 5 SAO
          </div>
          
          <h2 style="font-family:'Playfair Display', serif; font-size:42px; font-weight:800; color:var(--primary); margin-bottom:25px; margin-top:20px; line-height:1.3;">
             <span style="color:var(--accent);">Royal Hotel</span>
          </h2>
          
          <p class="lead" style="font-family:'Inter', sans-serif; font-size:18px; font-weight:500; color:var(--text-primary); line-height:1.9; margin-bottom:20px;">
            Royal Hotel mang đến trải nghiệm nghỉ dưỡng sang trọng ngay trung tâm thành phố. Với phòng ốc hiện đại, dịch vụ tận tâm và không gian ấm cúng, chúng tôi là lựa chọn lý tưởng cho cả khách công tác và du lịch.
          </p>
          
          <p style="font-family:'Inter', sans-serif; font-size:16px; color:var(--text-secondary); line-height:1.9; margin-bottom:25px;">
            Khách sạn chúng tôi chú trọng vào từng chi tiết: giường nệm cao cấp, dịch vụ dọn phòng hàng ngày, bữa sáng phong phú và hỗ trợ lễ tân 24/7. Mỗi phòng đều được thiết kế để tối ưu sự thoải mái và riêng tư của khách.
          </p>
          
          <div style="background:linear-gradient(135deg, rgba(168,163,153,0.08) 0%, rgba(122,117,104,0.05) 100%); padding:25px; border-radius:15px; margin:25px 0; border-left:4px solid var(--accent);">
            <p style="font-family:'Playfair Display', serif; font-size:20px; font-weight:700; color:var(--primary); margin-bottom:18px;">
              <i class="fas fa-star" style="color:var(--accent); margin-right:10px;"></i>Đặc điểm nổi bật
            </p>
            <ul style="list-style:none; padding:0; margin:0; font-family:'Inter', sans-serif;">
              <li style="padding:10px 0; font-size:15px; color:var(--text-secondary);"><i class="fas fa-check-circle" style="color:var(--accent); margin-right:12px;"></i>Vị trí thuận tiện, gần các điểm tham quan và giao thông công cộng</li>
              <li style="padding:10px 0; font-size:15px; color:var(--text-secondary);"><i class="fas fa-check-circle" style="color:var(--accent); margin-right:12px;"></i>Phòng đa dạng: từ Standard, Deluxe đến Suite và Penthouse</li>
              <li style="padding:10px 0; font-size:15px; color:var(--text-secondary);"><i class="fas fa-check-circle" style="color:var(--accent); margin-right:12px;"></i>Tiện nghi hiện đại: wifi tốc độ cao, minibar, phục vụ phòng</li>
              <li style="padding:10px 0; font-size:15px; color:var(--text-secondary);"><i class="fas fa-check-circle" style="color:var(--accent); margin-right:12px;"></i>Phục vụ 24/7, hỗ trợ đặt tour và xe đưa đón</li>
            </ul>
          </div>
          
          <div style="margin-top:30px;">
            <a class="btn btn-cta" href="index.php#rooms" style="font-family:'Inter', sans-serif; padding:14px 35px; font-size:16px; font-weight:600; margin-right:12px;">
              <i class="fas fa-bed" style="margin-right:8px;"></i>Xem phòng
            </a>
            <a class="btn btn-outline-light ms-2" href="lienhe.php" style="font-family:'Inter', sans-serif; padding:14px 35px; font-size:16px; font-weight:600; border:2px solid var(--accent); color:var(--accent);">
              <i class="fas fa-phone" style="margin-right:8px;"></i>Liên hệ
            </a>
          </div>
        </div>
      </div>
      
      <div class="col-lg-6">
        <div style="position:relative; border-radius:25px; overflow:hidden; box-shadow:0 20px 60px rgba(122,117,104,0.2);">
          <img src="https://i.pinimg.com/736x/47/cb/3f/47cb3f961b022eb241178dc9c6f1e8c7.jpg" 
               alt="Royal Hotel" 
               style="width:100%; height:550px; object-fit:cover;"
               onerror="this.src='https://source.unsplash.com/800x550/?luxury-hotel,resort'">
          <div style="position:absolute; bottom:0; left:0; right:0; background:linear-gradient(to top, rgba(74,74,74,0.9) 0%, transparent 100%); padding:35px; color:#ffffff;">
            <h4 style="font-family:'Playfair Display', serif; font-size:28px; font-weight:700; margin-bottom:10px;">
              Trải nghiệm đẳng cấp 5 sao
            </h4>
            <p style="font-family:'Inter', sans-serif; font-size:15px; opacity:0.95; margin:0;">
              Không gian sang trọng, dịch vụ hoàn hảo, kỷ niệm đáng nhớ
            </p>
          </div>
        </div>
      </div>
    </div>

    <div class="row g-4 mt-5">
      <div class="col-md-4">
        <div style="background:#ffffff; padding:30px; border-radius:18px; box-shadow:0 8px 25px rgba(122,117,104,0.1); border-top:4px solid var(--accent); transition:all 0.3s ease;" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 15px 40px rgba(122,117,104,0.18)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 25px rgba(122,117,104,0.1)'">
          <div style="width:55px; height:55px; background:linear-gradient(135deg, var(--accent), var(--primary)); border-radius:12px; display:flex; align-items:center; justify-content:center; margin-bottom:20px;">
            <i class="fas fa-concierge-bell" style="font-size:24px; color:#ffffff;"></i>
          </div>
          <h5 style="font-family:'Playfair Display', serif; font-size:22px; font-weight:700; color:var(--primary); margin-bottom:18px;">Tiện nghi</h5>
          <ul style="list-style:none; padding:0; margin:0; font-family:'Inter', sans-serif;">
            <li style="padding:8px 0; font-size:15px; color:var(--text-secondary);"><i class="fas fa-angle-right" style="color:var(--accent); margin-right:10px;"></i>Nhà hàng & phục vụ bữa sáng</li>
            <li style="padding:8px 0; font-size:15px; color:var(--text-secondary);"><i class="fas fa-angle-right" style="color:var(--accent); margin-right:10px;"></i>Phòng gym & spa</li>
            <li style="padding:8px 0; font-size:15px; color:var(--text-secondary);"><i class="fas fa-angle-right" style="color:var(--accent); margin-right:10px;"></i>Dịch vụ đặt tour</li>
          </ul>
        </div>
      </div>
      <div class="col-md-4">
        <div style="background:#ffffff; padding:30px; border-radius:18px; box-shadow:0 8px 25px rgba(122,117,104,0.1); border-top:4px solid var(--accent); transition:all 0.3s ease;" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 15px 40px rgba(122,117,104,0.18)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 25px rgba(122,117,104,0.1)'">
          <div style="width:55px; height:55px; background:linear-gradient(135deg, var(--accent), var(--primary)); border-radius:12px; display:flex; align-items:center; justify-content:center; margin-bottom:20px;">
            <i class="fas fa-shield-alt" style="font-size:24px; color:#ffffff;"></i>
          </div>
          <h5 style="font-family:'Playfair Display', serif; font-size:22px; font-weight:700; color:var(--primary); margin-bottom:18px;">An toàn & hỗ trợ</h5>
          <ul style="list-style:none; padding:0; margin:0; font-family:'Inter', sans-serif;">
            <li style="padding:8px 0; font-size:15px; color:var(--text-secondary);"><i class="fas fa-angle-right" style="color:var(--accent); margin-right:10px;"></i>Bảo mật 24/7</li>
            <li style="padding:8px 0; font-size:15px; color:var(--text-secondary);"><i class="fas fa-angle-right" style="color:var(--accent); margin-right:10px;"></i>Hỗ trợ y tế khi cần</li>
            <li style="padding:8px 0; font-size:15px; color:var(--text-secondary);"><i class="fas fa-angle-right" style="color:var(--accent); margin-right:10px;"></i>Giao nhận hành lý</li>
          </ul>
        </div>
      </div>
      <div class="col-md-4">
        <div style="background:#ffffff; padding:30px; border-radius:18px; box-shadow:0 8px 25px rgba(122,117,104,0.1); border-top:4px solid var(--accent); transition:all 0.3s ease;" onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 15px 40px rgba(122,117,104,0.18)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 25px rgba(122,117,104,0.1)'">
          <div style="width:55px; height:55px; background:linear-gradient(135deg, var(--accent), var(--primary)); border-radius:12px; display:flex; align-items:center; justify-content:center; margin-bottom:20px;">
            <i class="fas fa-award" style="font-size:24px; color:#ffffff;"></i>
          </div>
          <h5 style="font-family:'Playfair Display', serif; font-size:22px; font-weight:700; color:var(--primary); margin-bottom:18px;">Cam kết chất lượng</h5>
          <p style="font-family:'Inter', sans-serif; font-size:15px; color:var(--text-secondary); line-height:1.8; margin:0;">
            Chúng tôi cam kết mang đến dịch vụ chuyên nghiệp, đặt trải nghiệm khách hàng lên hàng đầu và luôn cải tiến để phục vụ tốt hơn.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Hotel Facilities section -->
<section class="py-5 bg-light" style="padding:80px 0 !important;">
  <div class="container">
    <div class="text-center mb-5" style="padding:30px 0;">
      <h2 style="font-family:'Playfair Display', serif; font-size:48px; font-weight:800; color:var(--primary); margin-bottom:20px; letter-spacing:1px;">
        <span style="color:var(--accent); font-size:52px;"></span> 
        Tiện Ích & Không Gian Khách Sạn
      </h2>
      <p style="font-family:'Inter', sans-serif; font-size:18px; color:var(--text-secondary); max-width:700px; margin:0 auto; line-height:1.8; font-weight:400;">
        Khám phá những tiện ích đẳng cấp và không gian sang trọng được thiết kế đặc biệt cho trải nghiệm hoàn hảo của bạn
      </p>
    </div>
    <div class="row g-5">
    <?php
      // Định nghĩa các tiện ích của khách sạn
      $facilities = [
        [
          'name' => 'Quầy Lễ Tân 24/7',
          'description' => 'Đội ngũ nhân viên chuyên nghiệp, thân thiện, luôn sẵn sàng phục vụ quý khách 24/7. Hỗ trợ check-in nhanh chóng, tư vấn tour và dịch vụ đặc biệt.',
          'image' => 'https://i.pinimg.com/1200x/cc/d8/56/ccd8566adade8efc03ca50ac43812796.jpg',
          'icon' => 'fas fa-concierge-bell',
          'hours' => '24/7'
        ],
        [
          'name' => 'Hồ Bơi Sang Trọng',
          'description' => 'Hồ bơi vô cực hiện đại với tầm nhìn panorama tuyệt đẹp. Trang bị ghế nằm thư giãn, dịch vụ bar bên bờ hồ và không gian yên tĩnh.',
          'image' => 'https://i.pinimg.com/1200x/a2/3d/e1/a23de102dbbe03a5e55b1221bdd00bc6.jpg',
          'icon' => 'fas fa-swimming-pool',
          'hours' => '6:00 - 22:00'
        ],
        [
          'name' => 'Nhà Hàng Cao Cấp',
          'description' => 'Thưởng thức ẩm thực Á - Âu đa dạng do đầu bếp 5 sao chế biến. Không gian sang trọng, lãng mạn, phù hợp cho mọi dịp đặc biệt.',
          'image' => 'https://i.pinimg.com/1200x/59/55/1e/59551e26574e326184d37f4ac02a07c8.jpg',
          'icon' => 'fas fa-utensils',
          'hours' => '6:30 - 23:00'
        ],
        [
          'name' => 'Phòng Gym & Fitness',
          'description' => 'Phòng tập gym hiện đại với đầy đủ thiết bị tập luyện chuyên nghiệp. Huấn luyện viên cá nhân, phòng yoga và không gian cardio thoáng đãng.',
          'image' => 'https://i.pinimg.com/736x/8b/52/a8/8b52a8be3c41999b033dbda07cde5a7e.jpg',
          'icon' => 'fas fa-dumbbell',
          'hours' => '5:00 - 23:00'
        ],
        [
          'name' => 'Spa & Massage',
          'description' => 'Spa cao cấp với các liệu trình massage thư giãn, chăm sóc da mặt và điều trị chuyên sâu. Không gian yên tĩnh, thơm mát với tinh dầu thiên nhiên.',
          'image' => 'https://i.pinimg.com/1200x/1c/ad/73/1cad73d1659ffdd2400d9bb632e9f896.jpg',
          'icon' => 'fas fa-spa',
          'hours' => '9:00 - 21:00'
        ],
        [
          'name' => 'Phòng Họp & Sự Kiện',
          'description' => 'Phòng họp, hội nghị với trang thiết bị hiện đại, âm thanh ánh sáng chuyên nghiệp. Phù hợp tổ chức sự kiện, hội thảo từ 10-200 người.',
          'image' => 'https://i.pinimg.com/1200x/9e/32/a3/9e32a3f94014a391a6d21e3e8dbcac61.jpg',
          'icon' => 'fas fa-users',
          'hours' => 'Theo yêu cầu'
        ],
      ];
      
      foreach($facilities as $facility):
    ?>
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow overflow-hidden" style="border:2px solid var(--border-light); border-radius:20px; transition:all 0.4s ease;">
          <div style="position:relative; height:350px; overflow:hidden; background:#f0eeeb;">
            <img src="<?=htmlspecialchars($facility['image'])?>"
                 class="w-100 h-100" 
                 alt="<?=htmlspecialchars($facility['name'])?>"
                 style="object-fit:cover; transition: transform 0.4s ease;" 
                 onerror="this.src='https://source.unsplash.com/1200x800/?luxury-hotel';">
            <div style="position:absolute; top:15px; right:15px; background:var(--accent); color:#ffffff; padding:10px 20px; border-radius:25px; font-weight:bold; font-size:0.9rem; text-shadow: 0 2px 4px rgba(74,74,74,0.3); box-shadow:0 4px 15px rgba(168,163,153,0.4);">
              <i class="<?=$facility['icon']?>"></i> <?=htmlspecialchars($facility['hours'])?>
            </div>
            <div style="position:absolute; bottom:0; left:0; right:0; height:100px; background:linear-gradient(to top, rgba(74,74,74,0.7), transparent);"></div>
          </div>
          
          <div class="card-body d-flex flex-column" style="padding:25px;">
            <h5 class="card-title" style="font-family:'Playfair Display', serif; color:var(--primary); font-weight:800; font-size:1.4rem; margin-bottom:15px;">
              <i class="<?=$facility['icon']?>" style="color:var(--accent); font-size:1.3rem; margin-right:8px;"></i>
              <?=htmlspecialchars($facility['name'])?>
            </h5>
            <p class="card-text" style="font-family:'Inter', sans-serif; font-size:1rem; line-height:1.8; flex-grow:1; color:var(--text-secondary); margin-bottom:20px; font-weight:400;">
              <?=htmlspecialchars($facility['description'])?>
            </p>
            <div class="mt-3">
              <a href="lienhe.php" class="btn btn-outline-primary btn-sm w-100" style="padding:12px; font-weight:600; font-size:0.95rem; border-radius:12px;">
                <i class="fas fa-phone"></i> Liên hệ đặt dịch vụ
              </a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    </div>
  </div>
</section>

<style>
  .card {
    position:relative;
  }
  .card:hover {
    transform: translateY(-12px);
    box-shadow: 0 20px 40px rgba(122,117,104,0.25) !important;
    border-color: var(--accent) !important;
  }
  .card:hover img {
    transform: scale(1.1);
  }
  .btn-outline-primary {
    color: var(--accent);
    border: 2px solid var(--accent);
    background: transparent;
    transition: all 0.3s ease;
  }
  .btn-outline-primary:hover {
    background: var(--accent);
    color: #ffffff;
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(168,163,153,0.4);
  }
  
  /* Decorative element */
  .card::before {
    content: '';
    position: absolute;
    top: -2px;
    left: -2px;
    right: -2px;
    bottom: -2px;
    background: linear-gradient(135deg, var(--accent), transparent, var(--primary));
    border-radius: 20px;
    opacity: 0;
    transition: opacity 0.4s ease;
    z-index: -1;
  }
  .card:hover::before {
    opacity: 0.3;
  }
</style>

<?php require_once __DIR__ . '/footer.php'; ?>
