<head>
  <meta charset="UTF-8">
  <title>Cảnh Báo Tội Phạm - Hệ thống bảo vệ cộng đồng</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Hệ thống cảnh báo tội phạm giúp bảo vệ cộng đồng. Báo cáo và nhận thông tin về các hoạt động tội phạm trong khu vực.">
  <meta name="keywords" content="cảnh báo tội phạm, báo cáo tội phạm, bảo vệ cộng đồng, công an">
  <meta name="author" content="Cảnh Báo Tội Phạm">
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  
  <!-- Stylesheets -->
  <link rel="stylesheet" href="style.css">
  <link rel="icon" href="assets/shield.svg">
  
  <!-- Open Graph Meta Tags -->
  <meta property="og:title" content="Cảnh Báo Tội Phạm - Hệ thống bảo vệ cộng đồng">
  <meta property="og:description" content="Hệ thống cảnh báo tội phạm giúp bảo vệ cộng đồng. Báo cáo và nhận thông tin về các hoạt động tội phạm trong khu vực.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="">
  
  <!-- Theme Color -->
  <meta name="theme-color" content="#667eea">
</head>
<header class="main-header">
  <div class="header-content">
    <div class="logo">
      <img src="assets/shield.svg" alt="Shield" class="logo-icon">
      <span class="brand">Cảnh Báo Tội Phạm</span>
    </div>
    <nav class="main-nav">
      <ul>
        <li><a href="index.php" class="nav-link">Trang chủ</a></li>
        <li><a href="about.php" class="nav-link">Về chúng tôi</a></li>
        <li><a href="danger.php" class="nav-link">Cảnh báo nguy hiểm</a></li>
        <li><a href="police.php" class="nav-link">Công an gần nhất</a></li>
        <li><a href="report.php" class="nav-link">Báo cáo</a></li>
      </ul>
    </nav>
    <div class="menu-toggle" id="menuToggle">☰</div>
  </div>
</header>
<!-- Page Transition Overlay -->
<div class="page-transition" id="pageTransition">
  <div style="text-align: center;">
    <div class="loading-spinner"></div>
    <div class="loading-text">Đang tải trang...</div>
  </div>
</div>

<script>
// Page Transition Effects
function showPageTransition() {
  const transition = document.getElementById('pageTransition');
  transition.classList.add('active');
}

function hidePageTransition() {
  const transition = document.getElementById('pageTransition');
  transition.classList.remove('active');
}

// Add page transition to all internal links
document.addEventListener('DOMContentLoaded', function() {
  const internalLinks = document.querySelectorAll('a[href*=".php"], a[href*=".html"]');
  
  internalLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      
      // Skip if it's an anchor link or external link
      if (href.startsWith('#') || href.startsWith('http') || href.startsWith('tel:') || href.startsWith('mailto:')) {
        return;
      }
      
      e.preventDefault();
      showPageTransition();
      
      // Simulate loading time and navigate
      setTimeout(() => {
        window.location.href = href;
      }, 800);
    });
  });
  
  // Hide transition when page loads
  window.addEventListener('load', function() {
    setTimeout(hidePageTransition, 500);
  });
  
  // Hide transition immediately if page is already loaded
  if (document.readyState === 'complete') {
    hidePageTransition();
  }
});

// Responsive menu toggle
const menuToggle = document.getElementById('menuToggle');
const nav = document.querySelector('.main-nav ul');
menuToggle.onclick = () => nav.classList.toggle('show');

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      target.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
    }
  });
});

// Add active class to current nav link
const currentPage = window.location.pathname.split('/').pop() || 'index.php';
document.querySelectorAll('.nav-link').forEach(link => {
  if (link.getAttribute('href') === currentPage) {
    link.classList.add('active');
  }
});



// Image loading animation
document.addEventListener('DOMContentLoaded', function() {
  const images = document.querySelectorAll('img');
  
  images.forEach(img => {
    if (img.complete) {
      img.classList.add('loaded');
    } else {
      img.addEventListener('load', function() {
        this.classList.add('loaded');
      });
    }
  });
});

// Call button functionality
document.addEventListener('DOMContentLoaded', function() {
  const callButtons = document.querySelectorAll('.call-btn');
  
  callButtons.forEach(button => {
    button.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      
      // Skip if button is disabled
      if (this.classList.contains('disabled')) {
        e.preventDefault();
        return;
      }
      
      // If it's a tel: link
      if (href && href.startsWith('tel:')) {
        e.preventDefault();
        
        // Extract phone number
        const phoneNumber = href.replace('tel:', '');
        
        // Check if we're on mobile (has phone capabilities)
        const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        
        if (isMobile) {
          // On mobile, try to initiate call directly
          try {
            window.location.href = href;
          } catch (error) {
            console.log('Could not initiate call:', error);
            // Fallback: show phone number
            alert(`Gọi số: ${phoneNumber}`);
          }
        } else {
          // On desktop, show phone number and instructions
          const message = `Để gọi số ${phoneNumber}:\n\n` +
                         `📱 Trên điện thoại: Nhấn nút này để gọi trực tiếp\n` +
                         `💻 Trên máy tính: Sử dụng ứng dụng gọi video như Skype, Zoom, hoặc gọi từ điện thoại\n\n` +
                         `Số điện thoại: ${phoneNumber}`;
          
          if (confirm(message)) {
            // Try to open tel: link anyway (some desktop apps support it)
            window.location.href = href;
          }
        }
      }
    });
  });
  
  // Add visual feedback for call buttons
  callButtons.forEach(button => {
    button.addEventListener('mousedown', function() {
      this.style.transform = 'scale(0.95)';
    });
    
    button.addEventListener('mouseup', function() {
      this.style.transform = '';
    });
    
    button.addEventListener('mouseleave', function() {
      this.style.transform = '';
    });
    
    // Touch events for mobile
    button.addEventListener('touchstart', function() {
      this.style.transform = 'scale(0.95)';
    });
    
    button.addEventListener('touchend', function() {
      this.style.transform = '';
    });
  });
});

// Emergency call functionality
document.addEventListener('DOMContentLoaded', function() {
  const emergencyButtons = document.querySelectorAll('.emergency .call-btn, .emergency-card .call-btn');
  
  emergencyButtons.forEach(button => {
    button.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      
      if (href && href.startsWith('tel:')) {
        e.preventDefault();
        
        const phoneNumber = href.replace('tel:', '');
        const isEmergency = phoneNumber === '113' || phoneNumber === '115' || phoneNumber === '114' || phoneNumber === '111';
        
        if (isEmergency) {
          const confirmMessage = `🚨 Bạn có chắc chắn muốn gọi số khẩn cấp ${phoneNumber}?\n\n` +
                                `⚠️ Chỉ gọi khi thực sự cần thiết!\n` +
                                `📞 Số điện thoại: ${phoneNumber}`;
          
          if (confirm(confirmMessage)) {
            try {
              window.location.href = href;
            } catch (error) {
              alert(`Gọi số khẩn cấp: ${phoneNumber}`);
            }
          }
        } else {
          // Regular emergency number
          try {
            window.location.href = href;
          } catch (error) {
            alert(`Gọi số: ${phoneNumber}`);
          }
        }
      }
    });
  });
});

</script> 