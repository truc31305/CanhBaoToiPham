<?php include 'header.php'; ?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&family=Open+Sans:wght@300;400;600;700&display=swap');

.about-hero {
  background: linear-gradient(135deg, #000000 0%, #1a1a1a 50%, #000000 100%);
  min-height: 400px;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
  margin-bottom: 60px;
}

.about-hero::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: url('assets/images/about_hero.png') center/cover;
  opacity: 0.3;
  z-index: 1;
}

.about-hero::after {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.03"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');
  animation: float 20s ease-in-out infinite;
  z-index: 1;
}

.about-hero-content {
  position: relative;
  z-index: 2;
  text-align: center;
  color: #ffffff;
  max-width: 800px;
  padding: 0 24px;
}

.about-hero-content h1 {
  font-family: 'Playfair Display', serif;
  font-size: 3rem;
  font-weight: 900;
  margin-bottom: 16px;
  text-shadow: 0 4px 20px rgba(0,0,0,0.5);
  animation: slideInFromTop 1s ease-out;
  letter-spacing: -0.02em;
}

.about-hero-content p {
  font-family: 'Inter', sans-serif;
  font-size: 1.2rem;
  font-weight: 300;
  margin-bottom: 40px;
  opacity: 0.9;
  line-height: 1.6;
  animation: slideInFromTop 1s ease-out 0.2s both;
  letter-spacing: 0.01em;
}

.about-section {
  max-width: 1200px;
  margin: 60px auto;
  padding: 0 24px;
}

.about-section h2 {
  font-family: 'Playfair Display', serif;
  font-size: 2.5rem;
  font-weight: 700;
  color: #000000;
  margin-bottom: 40px;
  text-align: center;
  letter-spacing: -0.02em;
}

.about-section h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1.6rem;
  font-weight: 700;
  color: #000000;
  margin-bottom: 24px;
  letter-spacing: -0.01em;
}

.about-section p {
  font-family: 'Inter', sans-serif;
  font-size: 1.1rem;
  color: #333333;
  line-height: 1.7;
  margin-bottom: 24px;
}

.mission-content {
  max-width: 1200px;
  margin: 0 auto;
}

.mission-intro {
  text-align: center;
  margin-bottom: 60px;
}

.mission-intro h3 {
  font-family: 'Playfair Display', serif;
  font-size: 2rem;
  font-weight: 700;
  color: #000000;
  margin-bottom: 24px;
  letter-spacing: -0.01em;
}

.mission-intro p {
  font-family: 'Inter', sans-serif;
  font-size: 1.2rem;
  color: #333333;
  line-height: 1.7;
  max-width: 800px;
  margin: 0 auto;
}

.mission-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 32px;
}

.mission-card {
  background: #ffffff;
  border: 1px solid #e5e5e5;
  border-radius: 16px;
  padding: 32px;
  box-shadow: 0 8px 32px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
  text-align: center;
}

.mission-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, #000000, #333333);
}

.mission-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 40px rgba(0,0,0,0.12);
}

.mission-icon {
  font-size: 3rem;
  margin-bottom: 24px;
  display: block;
}

.mission-card h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1.4rem;
  font-weight: 700;
  color: #000000;
  margin-bottom: 16px;
  letter-spacing: -0.01em;
}

.mission-card p {
  font-family: 'Inter', sans-serif;
  font-size: 1rem;
  color: #666666;
  line-height: 1.6;
}

.alerts-content {
  max-width: 1200px;
  margin: 0 auto;
}

.alerts-intro {
  text-align: center;
  margin-bottom: 60px;
}

.alerts-intro h3 {
  font-family: 'Playfair Display', serif;
  font-size: 2rem;
  font-weight: 700;
  color: #000000;
  margin-bottom: 24px;
  letter-spacing: -0.01em;
}

.alerts-intro p {
  font-family: 'Inter', sans-serif;
  font-size: 1.2rem;
  color: #333333;
  line-height: 1.7;
  max-width: 800px;
  margin: 0 auto;
}

.alerts-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 32px;
  margin-bottom: 60px;
}

.alert-card {
  background: #ffffff;
  border: 1px solid #e5e5e5;
  border-radius: 16px;
  padding: 32px;
  box-shadow: 0 8px 32px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.alert-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, #dc3545, #c82333);
}

.alert-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 40px rgba(0,0,0,0.12);
}

.alert-icon {
  font-size: 2.5rem;
  margin-bottom: 20px;
  display: block;
}

.alert-card h4 {
  font-family: 'Playfair Display', serif;
  font-size: 1.3rem;
  font-weight: 700;
  color: #000000;
  margin-bottom: 16px;
  letter-spacing: -0.01em;
}

.alert-card p {
  font-family: 'Inter', sans-serif;
  font-size: 1rem;
  color: #666666;
  line-height: 1.6;
  margin-bottom: 20px;
}

.alert-examples {
  list-style: none;
  padding: 0;
  margin: 0;
}

.alert-examples li {
  font-family: 'Inter', sans-serif;
  font-size: 0.95rem;
  color: #333333;
  margin-bottom: 8px;
  padding-left: 0;
}

.alerts-features {
  background: #f8f9fa;
  border-radius: 20px;
  padding: 40px;
  margin-top: 40px;
}

.alerts-features h4 {
  font-family: 'Playfair Display', serif;
  font-size: 1.8rem;
  font-weight: 700;
  color: #000000;
  text-align: center;
  margin-bottom: 40px;
  letter-spacing: -0.01em;
}

.features-list {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 24px;
}

.feature-item {
  display: flex;
  align-items: flex-start;
  gap: 16px;
  background: #ffffff;
  border: 1px solid #e5e5e5;
  border-radius: 12px;
  padding: 24px;
  transition: all 0.3s ease;
}

.feature-item:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.1);
}

.feature-icon {
  font-size: 2rem;
  flex-shrink: 0;
}

.feature-content h5 {
  font-family: 'Inter', sans-serif;
  font-size: 1.1rem;
  font-weight: 600;
  color: #000000;
  margin-bottom: 8px;
}

.feature-content p {
  font-family: 'Inter', sans-serif;
  font-size: 0.95rem;
  color: #666666;
  line-height: 1.5;
  margin: 0;
}

.values-section {
  background: #f8f9fa;
  padding: 80px 0;
  margin: 80px 0;
}

.values-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 24px;
}

.values-container h2 {
  font-family: 'Playfair Display', serif;
  font-size: 2.5rem;
  font-weight: 700;
  color: #000000;
  margin-bottom: 60px;
  text-align: center;
  letter-spacing: -0.02em;
}

.values-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 32px;
}

.value-card {
  background: #ffffff;
  border: 1px solid #e5e5e5;
  border-radius: 16px;
  padding: 32px;
  box-shadow: 0 8px 32px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
  text-align: center;
}

.value-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, #000000, #333333);
}

.value-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 40px rgba(0,0,0,0.12);
}

.value-icon {
  font-size: 3rem;
  margin-bottom: 24px;
  display: block;
}

.value-card h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1.4rem;
  font-weight: 700;
  color: #000000;
  margin-bottom: 16px;
  letter-spacing: -0.01em;
}

.value-card p {
  font-family: 'Inter', sans-serif;
  font-size: 1rem;
  color: #666666;
  line-height: 1.6;
}





/* Animations */
@keyframes slideInFromTop {
  from {
    opacity: 0;
    transform: translateY(-30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes float {
  0%, 100% {
    transform: translateY(0px);
  }
  50% {
    transform: translateY(-10px);
  }
}

/* Responsive Design */
@media (max-width: 1200px) {
  .contact-content {
    grid-template-columns: 1fr;
    gap: 40px;
  }
  
  .contact-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 768px) {
  .about-hero-content h1 {
    font-size: 2.5rem;
  }
  
  .about-hero-content p {
    font-size: 1.1rem;
  }
  
  .mission-grid {
    grid-template-columns: 1fr;
    gap: 40px;
  }
  
  .mission-intro h3 {
    font-size: 1.6rem;
  }
  
  .mission-intro p {
    font-size: 1rem;
  }
  
  .alerts-intro h3 {
    font-size: 1.6rem;
  }
  
  .alerts-intro p {
    font-size: 1rem;
  }
  
  .alerts-grid {
    grid-template-columns: 1fr;
    gap: 24px;
  }
  
  .alert-card {
    padding: 24px;
  }
  
  .alert-card h4 {
    font-size: 1.2rem;
  }
  
  .alert-card p {
    font-size: 0.95rem;
  }
  
  .alert-examples li {
    font-size: 0.9rem;
  }
  
  .alerts-features {
    padding: 24px;
  }
  
  .alerts-features h4 {
    font-size: 1.4rem;
  }
  
  .features-list {
    grid-template-columns: 1fr;
    gap: 16px;
  }
  
  .feature-item {
    padding: 20px;
  }
  
  .feature-content h5 {
    font-size: 1rem;
  }
  
  .feature-content p {
    font-size: 0.9rem;
  }
  
  .about-section h2 {
    font-size: 2.2rem;
  }
  
  .about-section h3 {
    font-size: 1.3rem;
  }
  
  .about-section p {
    font-size: 0.95rem;
  }
  
  .values-grid {
    grid-template-columns: 1fr;
    gap: 24px;
  }
  
  .value-card {
    padding: 32px 24px;
  }
  
  .value-card h3 {
    font-size: 1.2rem;
  }
  
  .value-card p {
    font-size: 0.95rem;
  }
  

  
  .mission-card {
    padding: 32px 24px;
  }
}

@media (max-width: 480px) {
  .about-hero-content h1 {
    font-size: 2rem;
  }
  
  .about-hero-content p {
    font-size: 1rem;
  }
  
  .mission-intro h3 {
    font-size: 1.4rem;
  }
  
  .mission-intro p {
    font-size: 0.95rem;
  }
  
  .alerts-intro h3 {
    font-size: 1.4rem;
  }
  
  .alerts-intro p {
    font-size: 0.95rem;
  }
  
  .mission-card,
  .alert-card {
    padding: 20px;
  }
  
  .mission-card h3,
  .alert-card h4 {
    font-size: 1.1rem;
  }
  
  .mission-card p,
  .alert-card p {
    font-size: 0.9rem;
  }
  
  .alert-examples li {
    font-size: 0.85rem;
  }
  
  .alerts-features {
    padding: 20px;
  }
  
  .alerts-features h4 {
    font-size: 1.2rem;
  }
  
  .feature-item {
    padding: 16px;
  }
  
  .feature-content h5 {
    font-size: 0.95rem;
  }
  
  .feature-content p {
    font-size: 0.85rem;
  }
  
  .footer-content {
    padding: 0 16px;
  }
  
  .footer-brand .brand {
    font-size: 1.4rem;
  }
  
  .footer-info .contact-info p {
    font-size: 0.85rem;
  }
  
  .footer-nav {
    gap: 16px;
  }
  
  .footer-nav a {
    font-size: 0.85rem;
  }
  
  .footer-copyright p {
    font-size: 0.8rem;
  }
}
</style>

<main class="page-content">
  <!-- Hero Section -->
  <section class="about-hero">
    <div class="about-hero-content">
      <h1>🛡️ Về Chúng Tôi</h1>
      <p>
        Hệ thống cảnh báo tội phạm thông minh - Bảo vệ cộng đồng, xây dựng xã hội an toàn
      </p>
    </div>
  </section>

  <!-- Mission Section -->
  <section class="about-section">
    <h2>🎯 Sứ Mệnh & Mục Đích</h2>
    <div class="mission-content">
      <div class="mission-intro">
        <h3>Vì Sao Chúng Tôi Tồn Tại?</h3>
        <p>
          Trong bối cảnh tội phạm ngày càng tinh vi và phức tạp, chúng tôi nhận thấy nhu cầu cấp thiết về một hệ thống cảnh báo thông minh, 
          kết nối trực tiếp giữa người dân và cơ quan chức năng. Mục đích chính của chúng tôi là:
        </p>
      </div>
      
      <div class="mission-grid">
        <div class="mission-card">
          <span class="mission-icon">🚨</span>
          <h3>Giảm Thiểu Tội Phạm</h3>
          <p>Thông qua việc cảnh báo sớm và báo cáo nhanh chóng, chúng tôi góp phần giảm thiểu các vụ phạm tội trong cộng đồng</p>
        </div>
        
        <div class="mission-card">
          <span class="mission-icon">👥</span>
          <h3>Nâng Cao Ý Thức</h3>
          <p>Giáo dục và nâng cao ý thức cảnh giác của người dân về các mối nguy hiểm tiềm ẩn</p>
        </div>
        
        <div class="mission-card">
          <span class="mission-icon">⚡</span>
          <h3>Tăng Tốc Độ Phản Ứng</h3>
          <p>Rút ngắn thời gian phản ứng của cơ quan chức năng từ giờ xuống còn phút</p>
        </div>
        
        <div class="mission-card">
          <span class="mission-icon">🤝</span>
          <h3>Xây Dựng Cộng Đồng</h3>
          <p>Tạo ra một cộng đồng đoàn kết, cùng nhau bảo vệ sự an toàn chung</p>
        </div>
        
        <div class="mission-card">
          <span class="mission-icon">📊</span>
          <h3>Phân Tích Dữ Liệu</h3>
          <p>Thu thập và phân tích dữ liệu để dự đoán và ngăn chặn tội phạm trong tương lai</p>
        </div>
        
        <div class="mission-card">
          <span class="mission-icon">🛡️</span>
          <h3>Bảo Vệ Người Yếu Thế</h3>
          <p>Đặc biệt quan tâm đến việc bảo vệ trẻ em, người già và các đối tượng dễ bị tổn thương</p>
        </div>
      </div>
    </div>
  </section>

  <!-- User Alerts Section -->
  <section class="about-section">
    <h2>🔔 Cảnh Báo Đơn Giản Đến Người Dùng</h2>
    <div class="alerts-content">
      <div class="alerts-intro">
        <h3>Chúng Tôi Cung Cấp Những Gì?</h3>
        <p>
          Hệ thống của chúng tôi được thiết kế để đưa thông tin cảnh báo một cách đơn giản, dễ hiểu và hữu ích nhất đến người dân:
        </p>
      </div>
      
      <div class="alerts-grid">
        <div class="alert-card">
          <span class="alert-icon">🚨</span>
          <h4>Cảnh Báo Khẩn Cấp</h4>
          <p>Thông báo ngay lập tức về các tình huống nguy hiểm đang diễn ra trong khu vực của bạn</p>
          <ul class="alert-examples">
            <li>• Cướp giật, trộm cắp</li>
            <li>• Bạo lực, xung đột</li>
            <li>• Tai nạn giao thông nghiêm trọng</li>
          </ul>
        </div>
        
        <div class="alert-card">
          <span class="alert-icon">👤</span>
          <h4>Thông Tin Đối Tượng Truy Nã</h4>
          <p>Cập nhật thông tin về các đối tượng đang bị truy nã trong khu vực</p>
          <ul class="alert-examples">
            <li>• Hình ảnh và thông tin cá nhân</li>
            <li>• Tội danh và mức độ nguy hiểm</li>
            <li>• Hướng dẫn khi phát hiện</li>
          </ul>
        </div>
        
        <div class="alert-card">
          <span class="alert-icon">📍</span>
          <h4>Cảnh Báo Khu Vực</h4>
          <p>Thông báo về các khu vực có nguy cơ cao hoặc đang xảy ra sự cố</p>
          <ul class="alert-examples">
            <li>• Khu vực có nhiều vụ trộm cắp</li>
            <li>• Đường phố nguy hiểm</li>
            <li>• Khu vực đang thi công, sửa chữa</li>
          </ul>
        </div>
        
        <div class="alert-card">
          <span class="alert-icon">📱</span>
          <h4>Hướng Dẫn An Toàn</h4>
          <p>Cung cấp các mẹo và hướng dẫn để bảo vệ bản thân và gia đình</p>
          <ul class="alert-examples">
            <li>• Cách phòng chống trộm cắp</li>
            <li>• Kỹ năng tự vệ cơ bản</li>
            <li>• Số điện thoại khẩn cấp</li>
          </ul>
        </div>
        
        <div class="alert-card">
          <span class="alert-icon">🔄</span>
          <h4>Cập Nhật Tình Hình</h4>
          <p>Thông báo về tình hình xử lý các vụ việc đã báo cáo</p>
          <ul class="alert-examples">
            <li>• Trạng thái xử lý báo cáo</li>
            <li>• Kết quả điều tra</li>
            <li>• Cảnh báo tiếp theo</li>
          </ul>
        </div>
        
        <div class="alert-card">
          <span class="alert-icon">📢</span>
          <h4>Thông Báo Cộng Đồng</h4>
          <p>Chia sẻ thông tin hữu ích từ cơ quan chức năng và cộng đồng</p>
          <ul class="alert-examples">
            <li>• Chương trình an toàn</li>
            <li>• Sự kiện cộng đồng</li>
            <li>• Thông tin pháp luật</li>
          </ul>
        </div>
      </div>
      
      <div class="alerts-features">
        <h4>✨ Tính Năng Đặc Biệt</h4>
        <div class="features-list">
          <div class="feature-item">
            <span class="feature-icon">⚡</span>
            <div class="feature-content">
              <h5>Thông Báo Tức Thì</h5>
              <p>Nhận cảnh báo ngay lập tức khi có sự cố xảy ra trong khu vực</p>
            </div>
          </div>
          
          <div class="feature-item">
            <span class="feature-icon">🎯</span>
            <div class="feature-content">
              <h5>Định Vị Chính Xác</h5>
              <p>Xác định vị trí chính xác của sự cố để có phản ứng nhanh nhất</p>
            </div>
          </div>
          
          <div class="feature-item">
            <span class="feature-icon">🔒</span>
            <div class="feature-content">
              <h5>Bảo Mật Thông Tin</h5>
              <p>Đảm bảo thông tin cá nhân được bảo vệ an toàn</p>
            </div>
          </div>
          
          <div class="feature-item">
            <span class="feature-icon">📱</span>
            <div class="feature-content">
              <h5>Dễ Dàng Sử Dụng</h5>
              <p>Giao diện thân thiện, dễ sử dụng trên mọi thiết bị</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Values Section -->
  <section class="values-section">
    <div class="values-container">
      <h2>💎 Giá Trị Cốt Lõi</h2>
      <div class="values-grid">
        <div class="value-card">
          <span class="value-icon">🤝</span>
          <h3>Đoàn Kết</h3>
          <p>Chúng tôi tin rằng sức mạnh của cộng đồng sẽ tạo ra sự thay đổi tích cực</p>
        </div>
        
        <div class="value-card">
          <span class="value-icon">⚖️</span>
          <h3>Công Bằng</h3>
          <p>Mọi người đều có quyền được bảo vệ và sống trong môi trường an toàn</p>
        </div>
        
        <div class="value-card">
          <span class="value-icon">🔍</span>
          <h3>Minh Bạch</h3>
          <p>Thông tin được chia sẻ một cách rõ ràng, chính xác và minh bạch</p>
        </div>
        
        <div class="value-card">
          <span class="value-icon">🚀</span>
          <h3>Đổi Mới</h3>
          <p>Liên tục cải tiến công nghệ để phục vụ cộng đồng tốt hơn</p>
        </div>
        
        <div class="value-card">
          <span class="value-icon">❤️</span>
          <h3>Nhân Ái</h3>
          <p>Đặt lợi ích và sự an toàn của cộng đồng lên hàng đầu</p>
        </div>
        
        <div class="value-card">
          <span class="value-icon">🛡️</span>
          <h3>Trách Nhiệm</h3>
          <p>Chúng tôi cam kết thực hiện sứ mệnh bảo vệ cộng đồng một cách có trách nhiệm</p>
        </div>
      </div>
    </div>
  </section>



</main>

<?php include 'footer.php'; ?>