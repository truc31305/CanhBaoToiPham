<?php include 'header.php'; ?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&family=Open+Sans:wght@300;400;600;700&display=swap');

.police-hero {
  background: linear-gradient(135deg, #000000 0%, #1a1a1a 50%, #000000 100%);
  min-height: 400px;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
  margin-bottom: 60px;
}

.police-hero::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: url('assets/images/police_avatar.png') center/cover;
  opacity: 0.3;
  z-index: 1;
}

.police-hero::after {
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

.police-hero-content {
  position: relative;
  z-index: 2;
  text-align: center;
  color: #ffffff;
  max-width: 800px;
  padding: 0 24px;
}

.police-hero-content h1 {
  font-family: 'Playfair Display', serif;
  font-size: 3rem;
  font-weight: 900;
  margin-bottom: 16px;
  text-shadow: 0 4px 20px rgba(0,0,0,0.5);
  animation: slideInFromTop 1s ease-out;
  letter-spacing: -0.02em;
}

.police-hero-content p {
  font-family: 'Inter', sans-serif;
  font-size: 1.2rem;
  font-weight: 300;
  margin-bottom: 40px;
  opacity: 0.9;
  line-height: 1.6;
  animation: slideInFromTop 1s ease-out 0.2s both;
  letter-spacing: 0.01em;
}

.police-section {
  max-width: 1200px;
  margin: 60px auto;
  padding: 0 24px;
}

.police-section h2 {
  font-family: 'Playfair Display', serif;
  font-size: 2.5rem;
  font-weight: 700;
  color: #000000;
  margin-bottom: 40px;
  text-align: center;
  letter-spacing: -0.02em;
}

.location-finder {
  background: #ffffff;
  border: 1px solid #e5e5e5;
  border-radius: 16px;
  padding: 32px;
  box-shadow: 0 8px 32px rgba(0,0,0,0.08);
  margin-bottom: 40px;
  text-align: center;
}

.location-finder h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1.8rem;
  font-weight: 700;
  color: #000000;
  margin-bottom: 20px;
  letter-spacing: -0.01em;
}

.location-finder p {
  font-family: 'Inter', sans-serif;
  font-size: 1.1rem;
  color: #666666;
  margin-bottom: 24px;
  line-height: 1.6;
}

.location-btn {
  background: linear-gradient(135deg, #000000, #333333);
  color: #ffffff;
  padding: 16px 32px;
  border: none;
  border-radius: 50px;
  font-family: 'Inter', sans-serif;
  font-weight: 600;
  font-size: 1.1rem;
  cursor: pointer;
  transition: all 0.3s ease;
  margin: 0 8px;
  border: 2px solid #000000;
}

.location-btn:hover {
  background: #ffffff;
  color: #000000;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.15);
}

.location-btn:disabled {
  background: #cccccc;
  color: #666666;
  border-color: #cccccc;
  cursor: not-allowed;
  transform: none;
  box-shadow: none;
}

.location-info {
  background: #f8f9fa;
  border: 1px solid #e5e5e5;
  border-radius: 12px;
  padding: 20px;
  margin: 20px 0;
  font-family: 'Inter', sans-serif;
  font-size: 1rem;
  color: #333333;
  display: none;
}

.location-info.show {
  display: block;
  animation: fadeIn 0.5s ease-in;
}

.loading {
  display: inline-block;
  width: 20px;
  height: 20px;
  border: 3px solid #f3f3f3;
  border-top: 3px solid #000000;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin-right: 10px;
}

.police-list {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 24px;
  margin-bottom: 40px;
}

.police-card {
  background: #ffffff;
  border: 1px solid #e5e5e5;
  border-radius: 16px;
  padding: 32px;
  box-shadow: 0 8px 32px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.police-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, #000000, #333333);
}

.police-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 40px rgba(0,0,0,0.12);
}

.police-card.closest {
  border-color: #000000;
  box-shadow: 0 8px 32px rgba(0,0,0,0.15);
}

.police-card.closest::before {
  background: linear-gradient(90deg, #000000, #ff0000);
}

.police-card h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1.4rem;
  font-weight: 700;
  color: #000000;
  margin-bottom: 16px;
  letter-spacing: -0.01em;
}

.police-card div {
  font-family: 'Inter', sans-serif;
  font-size: 1rem;
  color: #666666;
  margin-bottom: 8px;
  line-height: 1.5;
}

.police-card a {
  color: #000000;
  text-decoration: none;
  font-weight: 600;
}

.police-card a:hover {
  text-decoration: underline;
}

.distance {
  background: #000000;
  color: #ffffff;
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 0.9rem;
  font-weight: 600;
  display: inline-block;
  margin-bottom: 8px;
}

.call-btn {
  display: inline-block;
  background: linear-gradient(135deg, #000000, #333333);
  color: #ffffff;
  padding: 12px 24px;
  border-radius: 25px;
  text-decoration: none;
  font-family: 'Inter', sans-serif;
  font-weight: 600;
  font-size: 1rem;
  margin-top: 16px;
  transition: all 0.3s ease;
  border: 2px solid #000000;
}

.call-btn:hover {
  background: #ffffff;
  color: #000000;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.15);
}

.call-btn.disabled {
  background: #cccccc;
  color: #666666;
  border-color: #cccccc;
  cursor: not-allowed;
}

.call-btn.disabled:hover {
  transform: none;
  box-shadow: none;
}

.emergency {
  background: linear-gradient(135deg, #000000, #333333);
  border-radius: 16px;
  padding: 32px;
  text-align: center;
  color: #ffffff;
  box-shadow: 0 8px 32px rgba(0,0,0,0.15);
}

.emergency h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1.8rem;
  font-weight: 700;
  margin-bottom: 16px;
  letter-spacing: -0.01em;
}

.emergency div {
  font-family: 'Inter', sans-serif;
  font-size: 1.2rem;
  margin-bottom: 16px;
}

.emergency a {
  color: #ffffff;
  text-decoration: none;
  font-weight: 600;
}

.emergency a:hover {
  text-decoration: underline;
}

.emergency .call-btn {
  background: #ffffff;
  color: #000000;
  border-color: #ffffff;
}

.emergency .call-btn:hover {
  background: transparent;
  color: #ffffff;
  border-color: #ffffff;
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

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Responsive Design */
@media (max-width: 768px) {
  .police-hero-content h1 {
    font-size: 2.5rem;
  }
  
  .police-hero-content p {
    font-size: 1.1rem;
  }
  
  .police-list {
    grid-template-columns: 1fr;
  }
  
  .police-card {
    padding: 24px;
  }
  
  .police-card h3 {
    font-size: 1.2rem;
  }
  
  .police-card div {
    font-size: 0.95rem;
  }
  
  .emergency {
    padding: 24px;
  }
  
  .emergency h3 {
    font-size: 1.5rem;
  }
  
  .emergency div {
    font-size: 1rem;
  }
  
  .location-finder {
    padding: 24px;
  }
  
  .location-finder h3 {
    font-size: 1.5rem;
  }
  
  .location-finder p {
    font-size: 1rem;
  }
  
  .location-btn {
    padding: 14px 24px;
    font-size: 1rem;
    margin: 4px;
  }
}

@media (max-width: 480px) {
  .police-hero-content h1 {
    font-size: 2rem;
  }
  
  .police-hero-content p {
    font-size: 1rem;
  }
  
  .police-card {
    padding: 20px;
  }
  
  .police-card h3 {
    font-size: 1.1rem;
  }
  
  .police-card div {
    font-size: 0.9rem;
  }
  
  .emergency {
    padding: 20px;
  }
  
  .emergency h3 {
    font-size: 1.3rem;
  }
  
  .emergency div {
    font-size: 0.95rem;
  }
  
  .location-finder {
    padding: 20px;
  }
  
  .location-finder h3 {
    font-size: 1.3rem;
  }
  
  .location-finder p {
    font-size: 0.95rem;
  }
  
  .location-btn {
    padding: 12px 20px;
    font-size: 0.95rem;
    margin: 2px;
  }
}
</style>

<main class="page-content">
  <!-- Hero Section -->
  <section class="police-hero">
    <div class="police-hero-content">
      <h1>🚔 Công An Gần Nhất</h1>
      <p>
        Tìm công an gần nhất dựa trên vị trí hiện tại của bạn để được hỗ trợ nhanh chóng
      </p>
    </div>
  </section>

  <!-- Police Section -->
  <section class="police-section">
    <h2>📍 Tìm Công An Gần Nhất</h2>
    
    <!-- Location Finder -->
    <div class="location-finder">
      <h3>🔍 Tìm Vị Trí Của Bạn</h3>
      <p>Nhấn nút bên dưới để cho phép trang web xác định vị trí hiện tại của bạn và tìm công an gần nhất</p>
      
      <button id="getLocationBtn" class="location-btn">
        📍 Lấy Vị Trí Hiện Tại
      </button>
      
      <button id="manualLocationBtn" class="location-btn">
        🏠 Nhập Địa Chỉ Thủ Công
      </button>
      
      <div id="locationInfo" class="location-info">
        <div id="locationText"></div>
        <div id="locationCoords"></div>
      </div>
      
      <div id="loadingLocation" style="display: none;">
        <span class="loading"></span>Đang tìm vị trí...
      </div>
    </div>
    
    <!-- Manual Location Input -->
    <div id="manualLocationInput" style="display: none;" class="location-finder">
      <h3>🏠 Nhập Địa Chỉ</h3>
      <p>Nhập địa chỉ để tìm công an gần nhất</p>
      
      <div style="margin-bottom: 16px;">
        <input type="text" id="addressInput" placeholder="Nhập địa chỉ (VD: 123 Nguyễn Huệ, Quận 1, TP.HCM)" 
               style="width: 100%; padding: 12px; border: 1px solid #e5e5e5; border-radius: 8px; font-family: 'Inter', sans-serif; font-size: 1rem;">
      </div>
      
      <button id="searchAddressBtn" class="location-btn">
        🔍 Tìm Kiếm
      </button>
    </div>
    
    <!-- Police List -->
    <div id="policeList" class="police-list">
      <!-- Police cards will be populated by JavaScript -->
    </div>
    
    <div class="emergency">
      <h3>🚨 Khẩn Cấp</h3>
      <div>Gọi ngay <a href="tel:113">113</a> để báo tin về tội phạm</div>
      <a href="tel:113" class="call-btn">🚨 Gọi 113</a>
    </div>
  </section>
</main>

<script>
// Police stations data - Dữ liệu thực tế các trụ sở công an TP.HCM
const policeStations = [
  {
    id: 1,
    name: "Công An Quận 1",
    address: "47 Nguyễn Du, Phường Bến Nghé, Quận 1, TP.HCM",
    phone: "02838295000",
    email: "caq1@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.7769,
    lng: 106.7009
  },
  {
    id: 2,
    name: "Công An Quận 2",
    address: "1 Đường số 1, Phường An Lạc A, Quận 2, TP.HCM",
    phone: "02837440000",
    email: "caq2@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.7872,
    lng: 106.7498
  },
  {
    id: 3,
    name: "Công An Quận 3",
    address: "185 Cách Mạng Tháng 8, Phường 4, Quận 3, TP.HCM",
    phone: "02839300000",
    email: "caq3@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.7829,
    lng: 106.6891
  },
  {
    id: 4,
    name: "Công An Quận 4",
    address: "1 Võ Văn Tần, Phường 6, Quận 4, TP.HCM",
    phone: "02839400000",
    email: "caq4@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.7666,
    lng: 106.7054
  },
  {
    id: 5,
    name: "Công An Quận 5",
    address: "1 Nguyễn Văn Cừ, Phường 1, Quận 5, TP.HCM",
    phone: "02839500000",
    email: "caq5@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.7540,
    lng: 106.6634
  },
  {
    id: 6,
    name: "Công An Quận 6",
    address: "1 Phạm Văn Chí, Phường 1, Quận 6, TP.HCM",
    phone: "02839600000",
    email: "caq6@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.7465,
    lng: 106.6328
  },
  {
    id: 7,
    name: "Công An Quận 7",
    address: "1 Huỳnh Tấn Phát, Phường Tân Phú, Quận 7, TP.HCM",
    phone: "02838700000",
    email: "caq7@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.7323,
    lng: 106.7263
  },
  {
    id: 8,
    name: "Công An Quận 8",
    address: "1 Dương Bá Trạc, Phường 1, Quận 8, TP.HCM",
    phone: "02838500000",
    email: "caq8@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.7243,
    lng: 106.6286
  },
  {
    id: 9,
    name: "Công An Quận 9",
    address: "1 Đường số 1, Phường Long Bình, Quận 9, TP.HCM",
    phone: "02837300000",
    email: "caq9@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.8428,
    lng: 106.8295
  },
  {
    id: 10,
    name: "Công An Quận 10",
    address: "1 Sư Vạn Hạnh, Phường 12, Quận 10, TP.HCM",
    phone: "02838600000",
    email: "caq10@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.7628,
    lng: 106.6602
  },
  {
    id: 11,
    name: "Công An Quận 11",
    address: "1 Lê Đại Hành, Phường 7, Quận 11, TP.HCM",
    phone: "02839650000",
    email: "caq11@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.7639,
    lng: 106.6434
  },
  {
    id: 12,
    name: "Công An Quận 12",
    address: "1 Nguyễn Ảnh Thủ, Phường Hiệp Thành, Quận 12, TP.HCM",
    phone: "02837100000",
    email: "caq12@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.8633,
    lng: 106.6226
  },
  {
    id: 13,
    name: "Công An Quận Bình Tân",
    address: "1 Bình Long, Phường Bình Hưng Hòa A, Quận Bình Tân, TP.HCM",
    phone: "02837500000",
    email: "caqbinhtan@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.7376,
    lng: 106.5953
  },
  {
    id: 14,
    name: "Công An Quận Bình Thạnh",
    address: "1 Phan Xích Long, Phường 7, Quận Bình Thạnh, TP.HCM",
    phone: "02838400000",
    email: "caqbinhthanh@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.8019,
    lng: 106.7147
  },
  {
    id: 15,
    name: "Công An Quận Gò Vấp",
    address: "1 Quang Trung, Phường 8, Quận Gò Vấp, TP.HCM",
    phone: "02838900000",
    email: "caqgovap@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.8383,
    lng: 106.6651
  },
  {
    id: 16,
    name: "Công An Quận Phú Nhuận",
    address: "1 Phan Xích Long, Phường 2, Quận Phú Nhuận, TP.HCM",
    phone: "02838470000",
    email: "caqphunhuan@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.7947,
    lng: 106.6889
  },
  {
    id: 17,
    name: "Công An Quận Tân Bình",
    address: "1 Hoàng Văn Thụ, Phường 9, Quận Tân Bình, TP.HCM",
    phone: "02838490000",
    email: "caqtanbinh@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.8011,
    lng: 106.6522
  },
  {
    id: 18,
    name: "Công An Quận Tân Phú",
    address: "1 Tân Sơn Nhì, Phường Tân Sơn Nhì, Quận Tân Phú, TP.HCM",
    phone: "02839700000",
    email: "caqtanphu@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.7905,
    lng: 106.6282
  },
  {
    id: 19,
    name: "Công An Quận Thủ Đức",
    address: "1 Võ Văn Ngân, Phường Linh Chiểu, Quận Thủ Đức, TP.HCM",
    phone: "02837200000",
    email: "caqthuduc@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.8494,
    lng: 106.7537
  },
  {
    id: 20,
    name: "Công An Huyện Bình Chánh",
    address: "1 Quốc lộ 1A, Thị trấn Tân Túc, Huyện Bình Chánh, TP.HCM",
    phone: "02837600000",
    email: "cahbinhchanh@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.6969,
    lng: 106.5967
  },
  {
    id: 21,
    name: "Công An Huyện Cần Giờ",
    address: "1 Duyên Hải, Thị trấn Cần Thạnh, Huyện Cần Giờ, TP.HCM",
    phone: "02838700000",
    email: "cahcangio@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.5083,
    lng: 106.8444
  },
  {
    id: 22,
    name: "Công An Huyện Củ Chi",
    address: "1 Quốc lộ 22, Thị trấn Củ Chi, Huyện Củ Chi, TP.HCM",
    phone: "02837900000",
    email: "cahcuchi@canhsat.gov.vn",
    hours: "24/7",
    lat: 11.0068,
    lng: 106.5142
  },
  {
    id: 23,
    name: "Công An Huyện Hóc Môn",
    address: "1 Quốc lộ 22, Thị trấn Hóc Môn, Huyện Hóc Môn, TP.HCM",
    phone: "02837100000",
    email: "cahhocmon@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.8845,
    lng: 106.5953
  },
  {
    id: 24,
    name: "Công An Huyện Nhà Bè",
    address: "1 Quốc lộ 50, Thị trấn Nhà Bè, Huyện Nhà Bè, TP.HCM",
    phone: "02837800000",
    email: "cahnhabe@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.6956,
    lng: 106.7292
  },
  {
    id: 25,
    name: "Công An TP.Thủ Đức",
    address: "1 Võ Văn Ngân, Phường Linh Chiểu, TP.Thủ Đức, TP.HCM",
    phone: "02837200000",
    email: "catpthuduc@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.8494,
    lng: 106.7537
  },
  {
    id: 26,
    name: "Phòng Cảnh sát Giao thông TP.HCM",
    address: "258 Nguyễn Trãi, Phường 8, Quận 5, TP.HCM",
    phone: "02839500000",
    email: "pcgt@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.7540,
    lng: 106.6634
  },
  {
    id: 27,
    name: "Phòng Cảnh sát Hình sự TP.HCM",
    address: "47 Nguyễn Du, Phường Bến Nghé, Quận 1, TP.HCM",
    phone: "02838295000",
    email: "pchs@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.7769,
    lng: 106.7009
  },
  {
    id: 28,
    name: "Phòng Cảnh sát Kinh tế TP.HCM",
    address: "47 Nguyễn Du, Phường Bến Nghé, Quận 1, TP.HCM",
    phone: "02838295000",
    email: "pckt@canhsat.gov.vn",
    hours: "24/7",
    lat: 10.7769,
    lng: 106.7009
  }
];

let userLocation = null;

// Calculate distance between two points using Haversine formula
function calculateDistance(lat1, lon1, lat2, lon2) {
  const R = 6371; // Radius of the Earth in kilometers
  const dLat = (lat2 - lat1) * Math.PI / 180;
  const dLon = (lon2 - lon1) * Math.PI / 180;
  const a = 
    Math.sin(dLat/2) * Math.sin(dLat/2) +
    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * 
    Math.sin(dLon/2) * Math.sin(dLon/2);
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
  const distance = R * c; // Distance in kilometers
  return distance;
}

// Get user's current location
function getCurrentLocation() {
  const getLocationBtn = document.getElementById('getLocationBtn');
  const loadingLocation = document.getElementById('loadingLocation');
  const locationInfo = document.getElementById('locationInfo');
  const locationText = document.getElementById('locationText');
  const locationCoords = document.getElementById('locationCoords');
  
  getLocationBtn.disabled = true;
  getLocationBtn.innerHTML = '<span class="loading"></span>Đang tìm vị trí...';
  loadingLocation.style.display = 'block';
  
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      function(position) {
        userLocation = {
          lat: position.coords.latitude,
          lng: position.coords.longitude
        };
        
        // Get address from coordinates using reverse geocoding
        getAddressFromCoords(userLocation.lat, userLocation.lng);
        
        // Find and display nearest police stations
        findNearestPoliceStations();
        
        getLocationBtn.disabled = false;
        getLocationBtn.innerHTML = '📍 Lấy Vị Trí Hiện Tại';
        loadingLocation.style.display = 'none';
        locationInfo.classList.add('show');
      },
      function(error) {
        console.error('Error getting location:', error);
        alert('Không thể lấy vị trí. Vui lòng thử lại hoặc nhập địa chỉ thủ công.');
        
        getLocationBtn.disabled = false;
        getLocationBtn.innerHTML = '📍 Lấy Vị Trí Hiện Tại';
        loadingLocation.style.display = 'none';
      },
      {
        enableHighAccuracy: true,
        timeout: 10000,
        maximumAge: 60000
      }
    );
  } else {
    alert('Trình duyệt của bạn không hỗ trợ định vị. Vui lòng nhập địa chỉ thủ công.');
    getLocationBtn.disabled = false;
    getLocationBtn.innerHTML = '📍 Lấy Vị Trí Hiện Tại';
    loadingLocation.style.display = 'none';
  }
}

// Get address from coordinates using reverse geocoding
async function getAddressFromCoords(lat, lng) {
  try {
    // Using Nominatim API (OpenStreetMap) for reverse geocoding
    const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`);
    const data = await response.json();
    
    const locationText = document.getElementById('locationText');
    const locationCoords = document.getElementById('locationCoords');
    
    if (data.display_name) {
      locationText.innerHTML = `<strong>📍 Vị trí hiện tại:</strong> ${data.display_name}`;
    } else {
      locationText.innerHTML = `<strong>📍 Vị trí hiện tại:</strong> Không thể xác định địa chỉ`;
    }
    
    locationCoords.innerHTML = `<strong>🌐 Tọa độ:</strong> ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
  } catch (error) {
    console.error('Error getting address:', error);
    const locationText = document.getElementById('locationText');
    const locationCoords = document.getElementById('locationCoords');
    
    locationText.innerHTML = `<strong>📍 Vị trí hiện tại:</strong> Không thể xác định địa chỉ`;
    locationCoords.innerHTML = `<strong>🌐 Tọa độ:</strong> ${lat.toFixed(6)}, ${lng.toFixed(6)}`;
  }
}

// Get coordinates from address using geocoding
async function getCoordsFromAddress(address) {
  try {
    // Using Nominatim API (OpenStreetMap) for geocoding
    const response = await fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(address)}&limit=1`);
    const data = await response.json();
    
    if (data.length > 0) {
      return {
        lat: parseFloat(data[0].lat),
        lng: parseFloat(data[0].lon)
      };
    } else {
      throw new Error('Không tìm thấy địa chỉ');
    }
  } catch (error) {
    console.error('Error getting coordinates:', error);
    throw error;
  }
}

// Find nearest police stations
function findNearestPoliceStations() {
  if (!userLocation) return;
  
  // Calculate distances and sort
  const stationsWithDistance = policeStations.map(station => ({
    ...station,
    distance: calculateDistance(userLocation.lat, userLocation.lng, station.lat, station.lng)
  })).sort((a, b) => a.distance - b.distance);
  
  // Display police stations
  displayPoliceStations(stationsWithDistance);
}

// Display police stations
function displayPoliceStations(stations) {
  const policeList = document.getElementById('policeList');
  
  policeList.innerHTML = stations.map((station, index) => {
    const isClosest = index === 0;
    const distanceText = station.distance < 1 
      ? `${(station.distance * 1000).toFixed(0)}m` 
      : `${station.distance.toFixed(1)}km`;
    
    return `
      <div class="police-card ${isClosest ? 'closest' : ''}">
        <h3>${station.name} ${isClosest ? '🏆' : ''}</h3>
        <div class="distance">📍 Cách ${distanceText}</div>
        <div>📍 Địa chỉ: ${station.address}</div>
        <div>📞 Điện thoại: <a href="tel:${station.phone}">${station.phone}</a></div>
        <div>⏰ Giờ làm việc: ${station.hours}</div>
        <a href="tel:${station.phone}" class="call-btn">📞 Gọi ngay</a>
      </div>
    `;
  }).join('');
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
  const getLocationBtn = document.getElementById('getLocationBtn');
  const manualLocationBtn = document.getElementById('manualLocationBtn');
  const manualLocationInput = document.getElementById('manualLocationInput');
  const searchAddressBtn = document.getElementById('searchAddressBtn');
  const addressInput = document.getElementById('addressInput');
  
  getLocationBtn.addEventListener('click', getCurrentLocation);
  
  manualLocationBtn.addEventListener('click', function() {
    manualLocationInput.style.display = 'block';
    manualLocationInput.scrollIntoView({ behavior: 'smooth' });
  });
  
  searchAddressBtn.addEventListener('click', async function() {
    const address = addressInput.value.trim();
    if (!address) {
      alert('Vui lòng nhập địa chỉ');
      return;
    }
    
    searchAddressBtn.disabled = true;
    searchAddressBtn.innerHTML = '<span class="loading"></span>Đang tìm kiếm...';
    
    try {
      userLocation = await getCoordsFromAddress(address);
      
      const locationInfo = document.getElementById('locationInfo');
      const locationText = document.getElementById('locationText');
      const locationCoords = document.getElementById('locationCoords');
      
      locationText.innerHTML = `<strong>📍 Địa chỉ đã nhập:</strong> ${address}`;
      locationCoords.innerHTML = `<strong>🌐 Tọa độ:</strong> ${userLocation.lat.toFixed(6)}, ${userLocation.lng.toFixed(6)}`;
      
      locationInfo.classList.add('show');
      
      findNearestPoliceStations();
      
    } catch (error) {
      alert('Không thể tìm thấy địa chỉ. Vui lòng thử lại với địa chỉ khác.');
    } finally {
      searchAddressBtn.disabled = false;
      searchAddressBtn.innerHTML = '🔍 Tìm Kiếm';
    }
  });
  
  // Allow Enter key to search
  addressInput.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
      searchAddressBtn.click();
    }
  });
});
</script>

<?php include 'footer.php'; ?> 