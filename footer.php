<footer class="main-footer">
  <div class="footer-content">
    <div class="footer-brand">
      <img src="assets/shield.svg" alt="Shield" class="footer-icon">
      <span>Cảnh Báo Tội Phạm</span>
    </div>
    <div class="footer-info">
      <span>🛡️ Phối hợp với Bộ Công an Việt Nam - Cục Cảnh sát hình sự</span><br>
      <span>🚨 Hotline: <a href="tel:113">113</a> | 🌐 <a href="https://truyna.bocongan.gov.vn" target="_blank">truyna.bocongan.gov.vn</a></span><br>
      <span>📧 Email: <a href="mailto:info@canhbao.gov.vn">info@canhbao.gov.vn</a></span>
    </div>
    <div style="margin: 16px 0; padding: 16px 0; border-top: 1px solid rgba(255,255,255,0.1); border-bottom: 1px solid rgba(255,255,255,0.1);">
      <div style="display: flex; justify-content: center; gap: 32px; flex-wrap: wrap;">
        <a href="index.php" style="color: #fff; text-decoration: none; opacity: 0.8; transition: opacity 0.3s ease;">Trang chủ</a>
        <a href="about.php" style="color: #fff; text-decoration: none; opacity: 0.8; transition: opacity 0.3s ease;">Về chúng tôi</a>
        <a href="police.php" style="color: #fff; text-decoration: none; opacity: 0.8; transition: opacity 0.3s ease;">Công an gần nhất</a>
        <a href="report.php" style="color: #fff; text-decoration: none; opacity: 0.8; transition: opacity 0.3s ease;">Báo cáo</a>
        <a href="list.php" style="color: #fff; text-decoration: none; opacity: 0.8; transition: opacity 0.3s ease;">Danh sách</a>
      </div>
    </div>
    <div class="footer-copyright">
      &copy; 2025 Hệ Thống Cảnh Báo Tội Phạm. Tất cả các quyền được bảo lưu.<br>
      <span style="font-size: 0.9rem; opacity: 0.6;">Được phát triển để phục vụ cộng đồng</span>
    </div>
  </div>
</footer>

<!-- Floating Call Button -->
<div id="floating-call" style="position: fixed; bottom: 30px; right: 30px; z-index: 1000;">
  <button onclick="makeEmergencyCall()" style="display: flex; align-items: center; justify-content: center; width: 70px; height: 70px; background: linear-gradient(135deg, #dc3545, #c82333); border: none; border-radius: 50%; box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4); text-decoration: none; color: #fff; font-size: 2rem; font-weight: bold; transition: all 0.3s ease; animation: pulse 2s infinite; cursor: pointer;">
    📞
  </button>
  <div style="position: absolute; top: -40px; right: 0; background: rgba(0,0,0,0.8); color: #fff; padding: 8px 12px; border-radius: 8px; font-size: 0.8rem; white-space: nowrap; opacity: 0; transition: opacity 0.3s ease; pointer-events: none;" id="call-tooltip">
    🚨 Số điện thoại khẩn cấp: 113
  </div>
</div>

<style>
@keyframes pulse {
  0% { box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4); }
  50% { box-shadow: 0 8px 25px rgba(220, 53, 69, 0.8); }
  100% { box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4); }
}

#floating-call:hover #call-tooltip {
  opacity: 1;
}

#floating-call button:hover {
  transform: scale(1.1);
  box-shadow: 0 12px 35px rgba(220, 53, 69, 0.6);
}

#floating-call button:active {
  transform: scale(0.95);
}

@media (max-width: 768px) {
  #floating-call {
    bottom: 20px;
    right: 20px;
  }
  
  #floating-call button {
    width: 60px;
    height: 60px;
    font-size: 1.5rem;
  }
}
</style>

<script>
function makeEmergencyCall() {
  // Thử nhiều cách để gọi điện thoại
  const phoneNumber = '113';
  
  // Cách 1: Sử dụng tel: protocol
  if (navigator.userAgent.match(/iPhone|iPad|iPod|Android/i)) {
    // Trên mobile, sử dụng tel: protocol
    window.location.href = `tel:${phoneNumber}`;
  } else {
    // Trên desktop, hiển thị thông báo
    if (confirm('🚨 Bạn có muốn gọi số khẩn cấp 113 không?\n\nTrên desktop, bạn có thể:\n- Copy số 113 và gọi thủ công\n- Hoặc sử dụng ứng dụng điện thoại')) {
      // Copy số vào clipboard
      navigator.clipboard.writeText(phoneNumber).then(function() {
        alert('✅ Đã copy số 113 vào clipboard!\nBạn có thể paste và gọi thủ công.');
      }).catch(function() {
        alert('🚨 Số khẩn cấp: 113\nVui lòng gọi thủ công!');
      });
    }
  }
  
  // Thêm hiệu ứng visual feedback
  const button = document.querySelector('#floating-call button');
  button.style.transform = 'scale(0.9)';
  setTimeout(() => {
    button.style.transform = 'scale(1)';
  }, 150);
}

// Thêm event listener cho touch events trên mobile
document.addEventListener('DOMContentLoaded', function() {
  const callButton = document.querySelector('#floating-call button');
  
  // Thêm touch events cho mobile
  callButton.addEventListener('touchstart', function(e) {
    e.preventDefault();
    this.style.transform = 'scale(0.9)';
  });
  
  callButton.addEventListener('touchend', function(e) {
    e.preventDefault();
    this.style.transform = 'scale(1)';
    makeEmergencyCall();
  });
});
</script> 