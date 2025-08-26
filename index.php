<?php include 'header.php'; ?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&family=Open+Sans:wght@300;400;600;700&display=swap');

.banner {
  background: linear-gradient(135deg, #000000 0%, #1a1a1a 50%, #000000 100%);
  min-height: 500px;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
}

.banner::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: url('assets/images/banner_main.png') center/cover;
  opacity: 0.3;
  z-index: 1;
}

.banner-content {
  position: relative;
  z-index: 2;
  text-align: center;
  color: #ffffff;
  max-width: 800px;
  padding: 0 24px;
}

.banner-content h1 {
  font-family: 'Playfair Display', serif;
  font-size: 3.5rem;
  font-weight: 900;
  margin-bottom: 24px;
  text-shadow: 0 4px 20px rgba(0,0,0,0.5);
  animation: slideInFromTop 1s ease-out;
  letter-spacing: -0.02em;
}

.banner-content p {
  font-family: 'Inter', sans-serif;
  font-size: 1.3rem;
  font-weight: 300;
  margin-bottom: 40px;
  opacity: 0.9;
  line-height: 1.8;
  animation: slideInFromTop 1s ease-out 0.2s both;
  letter-spacing: 0.01em;
}

.banner-btns {
  display: flex;
  gap: 20px;
  justify-content: center;
  flex-wrap: wrap;
  animation: slideInFromTop 1s ease-out 0.4s both;
}

.banner-btns a {
  padding: 16px 32px;
  border-radius: 50px;
  text-decoration: none;
  font-family: 'Inter', sans-serif;
  font-weight: 600;
  font-size: 1.1rem;
  transition: all 0.3s ease;
  border: 2px solid transparent;
}

.banner-btns .report {
  background: linear-gradient(135deg, #000000, #333333);
  color: #ffffff;
  border-color: #000000;
}

.banner-btns .report:hover {
  background: #ffffff;
  color: #000000;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.15);
}

.banner-btns .view {
  background: transparent;
  color: #ffffff;
  border-color: #ffffff;
}

.banner-btns .view:hover {
  background: #ffffff;
  color: #000000;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.15);
}

.stats-section {
  max-width: 1200px;
  margin: 80px auto;
  padding: 0 24px;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 32px;
}

.stat-card {
  background: #ffffff;
  border: 1px solid #e5e5e5;
  border-radius: 16px;
  padding: 40px 32px;
  text-align: center;
  box-shadow: 0 8px 32px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.stat-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, #000000, #333333);
}

.stat-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 40px rgba(0,0,0,0.12);
}

.stat-card .icon {
  font-size: 3rem;
  margin-bottom: 16px;
  display: block;
}

.stat-card .number {
  font-family: 'Playfair Display', serif;
  font-size: 2.5rem;
  font-weight: 900;
  color: #000000;
  margin-bottom: 8px;
  letter-spacing: -0.02em;
}

.stat-card .label {
  font-family: 'Inter', sans-serif;
  font-size: 1rem;
  color: #666666;
  font-weight: 400;
  line-height: 1.5;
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

.features-section {
  max-width: 1200px;
  margin: 80px auto;
  padding: 0 24px;
}

.features-section h2 {
  font-family: 'Playfair Display', serif;
  font-size: 2.5rem;
  font-weight: 700;
  color: #000000;
  text-align: center;
  margin-bottom: 48px;
  letter-spacing: -0.02em;
}

.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 32px;
}

.feature-card {
  background: #ffffff;
  border: 1px solid #e5e5e5;
  border-radius: 16px;
  padding: 40px 32px;
  box-shadow: 0 8px 32px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
  text-align: center;
}

.feature-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, #000000, #333333);
}

.feature-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 40px rgba(0,0,0,0.12);
}

.feature-card .icon {
  font-size: 3rem;
  margin-bottom: 20px;
  display: block;
}

.feature-card h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1.4rem;
  font-weight: 700;
  color: #000000;
  margin-bottom: 16px;
  letter-spacing: -0.01em;
}

.feature-card p {
  font-family: 'Inter', sans-serif;
  font-size: 1rem;
  color: #666666;
  line-height: 1.6;
}

/* Quick Report Section */
.quick-report-section {
  background: #f8f9fa;
  padding: 80px 0;
  margin: 80px 0;
}

.quick-report-container {
  max-width: 800px;
  margin: 0 auto;
  padding: 0 24px;
}

.quick-report-container h2 {
  font-family: 'Playfair Display', serif;
  font-size: 2.5rem;
  font-weight: 700;
  color: #000000;
  text-align: center;
  margin-bottom: 16px;
  letter-spacing: -0.02em;
}

.quick-report-container .subtitle {
  font-family: 'Inter', sans-serif;
  font-size: 1.1rem;
  color: #666666;
  text-align: center;
  margin-bottom: 40px;
}

.quick-report-form {
  background: #ffffff;
  border-radius: 20px;
  padding: 40px;
  box-shadow: 0 8px 32px rgba(0,0,0,0.08);
  border: 1px solid #e5e5e5;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 24px;
  margin-bottom: 24px;
}

.form-group {
  margin-bottom: 24px;
}

.form-group label {
  display: block;
  font-family: 'Inter', sans-serif;
  font-weight: 600;
  color: #000000;
  margin-bottom: 8px;
  font-size: 1rem;
}

.form-group input,
.form-group textarea {
  width: 100%;
  padding: 12px 16px;
  border: 2px solid #e5e5e5;
  border-radius: 12px;
  font-family: 'Inter', sans-serif;
  font-size: 1rem;
  transition: all 0.3s ease;
  box-sizing: border-box;
}

.form-group input:focus,
.form-group textarea:focus {
  outline: none;
  border-color: #000000;
  box-shadow: 0 0 0 3px rgba(0,0,0,0.1);
}

.form-group input[type="file"] {
  padding: 8px;
  border: 2px dashed #e5e5e5;
  background: #f8f9fa;
}

.submit-btn {
  background: linear-gradient(135deg, #dc3545, #c82333);
  color: #ffffff;
  border: none;
  padding: 16px 32px;
  border-radius: 25px;
  font-family: 'Inter', sans-serif;
  font-weight: 600;
  font-size: 1.1rem;
  cursor: pointer;
  transition: all 0.3s ease;
  width: 100%;
  margin-top: 16px;
}

.submit-btn:hover {
  background: linear-gradient(135deg, #c82333, #bd2130);
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(220, 53, 69, 0.3);
}

/* Wanted Section */
.wanted-section {
  max-width: 1200px;
  margin: 80px auto;
  padding: 0 24px;
}

.wanted-section h2 {
  font-family: 'Playfair Display', serif;
  font-size: 2.5rem;
  font-weight: 700;
  color: #000000;
  text-align: center;
  margin-bottom: 16px;
  letter-spacing: -0.02em;
}

.wanted-section .subtitle {
  font-family: 'Inter', sans-serif;
  font-size: 1.1rem;
  color: #666666;
  text-align: center;
  margin-bottom: 40px;
}

.wanted-section .subtitle a {
  color: #000000;
  text-decoration: underline;
  font-weight: 600;
}

.wanted-grid {
  display: flex;
  flex-direction: column;
  gap: 24px;
  margin-bottom: 40px;
}

.wanted-card {
  background: rgba(255,255,255,0.95);
  border-radius: 20px;
  padding: 24px;
  box-shadow: 0 15px 35px rgba(0,0,0,0.1);
  transition: all 0.3s ease;
  border: 1px solid rgba(0,0,0,0.1);
  position: relative;
  overflow: hidden;
  display: flex;
  align-items: center;
  gap: 24px;
}

.wanted-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 4px;
  background: linear-gradient(90deg, #dc3545, #c82333);
}

.wanted-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 20px 40px rgba(0,0,0,0.15);
}

.wanted-avatar {
  width: 100px;
  height: 100px;
  background: linear-gradient(135deg, #dc3545, #c82333);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2.5rem;
  color: #ffffff;
  position: relative;
  overflow: hidden;
  flex-shrink: 0;
}

.wanted-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 50%;
}

.wanted-info {
  flex: 1;
  min-width: 0;
}

.wanted-info h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1.4rem;
  font-weight: 700;
  color: #000;
  margin-bottom: 8px;
  letter-spacing: -0.01em;
}

.wanted-info .crime {
  font-family: 'Inter', sans-serif;
  color: #dc3545;
  font-weight: 600;
  font-size: 1rem;
  margin-bottom: 16px;
}

.wanted-details {
  background: #f8f9fa;
  border-radius: 12px;
  padding: 16px;
  margin-bottom: 16px;
  flex: 1;
  min-width: 0;
}

.wanted-details p {
  font-family: 'Inter', sans-serif;
  color: #495057;
  margin-bottom: 6px;
  font-size: 0.9rem;
  line-height: 1.4;
}

.wanted-details strong {
  font-weight: 600;
  color: #000;
}

.wanted-actions {
  display: flex;
  flex-direction: row;
  gap: 12px;
  margin-top: 20px;
  justify-content: center;
  flex-wrap: wrap;
}

.wanted-actions button {
  background: linear-gradient(135deg, #dc3545, #c82333);
  color: #fff;
  border: none;
  padding: 12px 24px;
  border-radius: 25px;
  font-family: 'Inter', sans-serif;
  font-weight: 600;
  font-size: 1rem;
  cursor: pointer;
  transition: all 0.3s ease;
  border: 2px solid #dc3545;
  min-width: 120px;
  user-select: none;
  -webkit-tap-highlight-color: transparent;
  flex: 1;
  max-width: 150px;
}

.wanted-actions button:hover {
  background: #ffffff;
  color: #dc3545;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(220, 53, 69, 0.3);
}

.wanted-actions button:active {
  transform: translateY(0) scale(0.95);
  transition: all 0.1s ease;
}

.wanted-actions button.details {
  background: linear-gradient(135deg, #6c757d, #495057);
  border-color: #6c757d;
}

.wanted-actions button.details:hover {
  background: #ffffff;
  color: #6c757d;
  border-color: #6c757d;
  box-shadow: 0 8px 24px rgba(108, 117, 125, 0.3);
}

.wanted-actions button.report-btn {
  background: linear-gradient(135deg, #dc3545, #c82333);
  border-color: #dc3545;
}

.wanted-actions button.report-btn:hover {
  background: #ffffff;
  color: #dc3545;
  border-color: #dc3545;
}

/* Recent Reports Section */
.recent-reports-section {
  max-width: 1200px;
  margin: 80px auto;
  padding: 0 24px;
}

.recent-reports-section h2 {
  font-family: 'Playfair Display', serif;
  font-size: 2.5rem;
  font-weight: 700;
  color: #000000;
  text-align: center;
  margin-bottom: 16px;
  letter-spacing: -0.02em;
}

.recent-reports-section .subtitle {
  font-family: 'Inter', sans-serif;
  font-size: 1.1rem;
  color: #666666;
  text-align: center;
  margin-bottom: 40px;
}

.reports-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 24px;
  margin-bottom: 40px;
}

.report-card {
  background: #ffffff;
  border: 1px solid #e5e5e5;
  border-radius: 16px;
  padding: 24px;
  box-shadow: 0 8px 32px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.report-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, #000000, #333333);
}

.report-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 40px rgba(0,0,0,0.12);
}

.report-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
}

.report-type {
  padding: 4px 12px;
  border-radius: 20px;
  font-family: 'Inter', sans-serif;
  font-size: 0.85rem;
  font-weight: 600;
}

.report-type.urgent {
  background: #fff3cd;
  color: #856404;
}

.report-type.normal {
  background: #d1ecf1;
  color: #0c5460;
}

.report-time {
  font-family: 'Inter', sans-serif;
  font-size: 0.85rem;
  color: #666666;
}

.report-card h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1.3rem;
  font-weight: 700;
  color: #000000;
  margin-bottom: 12px;
  letter-spacing: -0.01em;
}

.report-location {
  font-family: 'Inter', sans-serif;
  font-size: 0.95rem;
  color: #666666;
  margin-bottom: 8px;
}

.report-description {
  font-family: 'Inter', sans-serif;
  font-size: 0.95rem;
  color: #333333;
  line-height: 1.5;
  margin-bottom: 16px;
}

.report-status {
  display: flex;
  justify-content: flex-end;
}

.status {
  padding: 4px 12px;
  border-radius: 20px;
  font-family: 'Inter', sans-serif;
  font-size: 0.85rem;
  font-weight: 600;
}

.status.processing {
  background: #fff3cd;
  color: #856404;
}

.status.completed {
  background: #d4edda;
  color: #155724;
}

/* About Section */
.about-section {
  background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
  padding: 80px 0;
  margin: 80px 0;
}

.about-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 24px;
}

.about-header {
  text-align: center;
  margin-bottom: 60px;
}

.about-header h2 {
  font-family: 'Playfair Display', serif;
  font-size: 3rem;
  font-weight: 900;
  color: #000000;
  margin-bottom: 16px;
  letter-spacing: -0.02em;
}

.about-subtitle {
  font-family: 'Inter', sans-serif;
  font-size: 1.3rem;
  color: #666666;
  max-width: 600px;
  margin: 0 auto;
  line-height: 1.6;
}

.about-content {
  display: flex;
  flex-direction: column;
  gap: 60px;
}

.about-main {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 32px;
}

.about-card {
  background: #ffffff;
  border-radius: 20px;
  padding: 40px 32px;
  text-align: center;
  box-shadow: 0 8px 32px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
  border: 1px solid #e5e5e5;
}

.about-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 4px;
  background: linear-gradient(90deg, #000000, #333333);
}

.about-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 16px 48px rgba(0,0,0,0.15);
}

.card-icon {
  font-size: 3.5rem;
  margin-bottom: 24px;
  display: block;
}

.about-card h3 {
  font-family: 'Playfair Display', serif;
  font-size: 1.6rem;
  font-weight: 700;
  color: #000000;
  margin-bottom: 16px;
  letter-spacing: -0.01em;
}

.about-card p {
  font-family: 'Inter', sans-serif;
  font-size: 1.1rem;
  color: #666666;
  line-height: 1.6;
}

.about-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 24px;
  background: #ffffff;
  border-radius: 20px;
  padding: 40px;
  box-shadow: 0 8px 32px rgba(0,0,0,0.08);
  border: 1px solid #e5e5e5;
}

.stat-item {
  text-align: center;
  padding: 20px;
  border-radius: 12px;
  background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
  transition: all 0.3s ease;
}

.stat-item:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.1);
}

.stat-number {
  display: block;
  font-family: 'Playfair Display', serif;
  font-size: 2.5rem;
  font-weight: 900;
  color: #000000;
  margin-bottom: 8px;
  letter-spacing: -0.02em;
}

.stat-label {
  font-family: 'Inter', sans-serif;
  font-size: 1rem;
  color: #666666;
  font-weight: 500;
}

.about-actions {
  display: flex;
  justify-content: center;
  gap: 24px;
  flex-wrap: wrap;
}

.btn-primary,
.btn-secondary {
  padding: 16px 32px;
  border-radius: 50px;
  text-decoration: none;
  font-family: 'Inter', sans-serif;
  font-weight: 600;
  font-size: 1.1rem;
  transition: all 0.3s ease;
  border: 2px solid transparent;
}

.btn-primary {
  background: linear-gradient(135deg, #000000, #333333);
  color: #ffffff;
  border-color: #000000;
}

.btn-primary:hover {
  background: #ffffff;
  color: #000000;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.15);
}

.btn-secondary {
  background: #ffffff;
  color: #000000;
  border-color: #000000;
}

.btn-secondary:hover {
  background: #000000;
  color: #ffffff;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.15);
}
  line-height: 1.5;
  margin: 0;
}

.partners-list {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  margin-top: 16px;
}

.partner {
  background: linear-gradient(135deg, #000000, #333333);
  color: #ffffff;
  padding: 8px 16px;
  border-radius: 20px;
  font-family: 'Inter', sans-serif;
  font-size: 0.9rem;
  font-weight: 500;
}

.about-cta {
  display: flex;
  gap: 16px;
  margin-top: 40px;
  flex-wrap: wrap;
}

.about-link {
  display: inline-block;
  background: linear-gradient(135deg, #000000, #333333);
  color: #ffffff;
  padding: 12px 24px;
  border-radius: 25px;
  text-decoration: none;
  font-family: 'Inter', sans-serif;
  font-weight: 600;
  font-size: 1rem;
  transition: all 0.3s ease;
  border: 2px solid #000000;
}

.about-link:hover {
  background: #ffffff;
  color: #000000;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.15);
}

.about-link.secondary {
  background: transparent;
  color: #000000;
  border-color: #000000;
}

.about-link.secondary:hover {
  background: #000000;
  color: #ffffff;
}

.about-image {
  text-align: center;
}

.about-image img {
  width: 100%;
  max-width: 500px;
  border-radius: 16px;
  box-shadow: 0 8px 32px rgba(0,0,0,0.1);
}

/* Modal styles */
.criminal-modal {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.8);
  z-index: 10000;
  overflow-y: auto;
}

.modal-content {
  background: #fff;
  max-width: 600px;
  margin: 50px auto;
  border-radius: 20px;
  padding: 40px;
  position: relative;
}

.modal-close {
  position: absolute;
  top: 20px;
  right: 20px;
  background: none;
  border: none;
  font-size: 2rem;
  cursor: pointer;
  color: #000;
  transition: opacity 0.3s ease;
}

.modal-close:hover {
  opacity: 0.7;
}

.modal-title {
  font-family: 'Playfair Display', serif;
  font-size: 2rem;
  font-weight: 700;
  color: #000000;
  margin-bottom: 24px;
  letter-spacing: -0.02em;
}

.modal-info h3,
.modal-warning h4,
.modal-contact h4 {
  font-family: 'Playfair Display', serif;
  font-size: 1.3rem;
  font-weight: 700;
  color: #000000;
  margin-bottom: 16px;
  letter-spacing: -0.01em;
}

.modal-info p,
.modal-warning ul,
.modal-contact p {
  font-family: 'Inter', sans-serif;
  font-size: 1rem;
  color: #333333;
  line-height: 1.6;
  margin-bottom: 8px;
}

.modal-warning {
  background: #fff3cd;
  border: 1px solid #ffeaa7;
  border-radius: 12px;
  padding: 20px;
  margin: 24px 0;
}

.modal-warning ul {
  margin: 0;
  padding-left: 20px;
}

.modal-warning li {
  margin-bottom: 8px;
}

.modal-contact {
  background: #f8f9fa;
  border-radius: 12px;
  padding: 20px;
  margin-top: 24px;
}

.modal-contact a {
  color: #000000;
  text-decoration: underline;
  font-weight: 600;
}

.modal-actions {
  display: flex;
  gap: 16px;
  margin-top: 32px;
  justify-content: center;
}

.modal-actions a,
.modal-actions button {
  padding: 12px 24px;
  border-radius: 25px;
  text-decoration: none;
  font-family: 'Inter', sans-serif;
  font-weight: 600;
  font-size: 1rem;
  transition: all 0.3s ease;
  border: 2px solid transparent;
  cursor: pointer;
}

.modal-actions a {
  background: linear-gradient(135deg, #dc3545, #c82333);
  color: #ffffff;
  border-color: #dc3545;
}

.modal-actions a:hover {
  background: #ffffff;
  color: #dc3545;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(220, 53, 69, 0.3);
}

.modal-actions button.close {
  background: transparent;
  color: #000000;
  border-color: #000000;
}

.modal-actions button.close:hover {
  background: #000000;
  color: #ffffff;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.15);
}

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

/* Mobile Responsive Fonts */
@media (max-width: 1200px) {
  .banner-content h1 {
    font-family: 'Roboto', sans-serif;
    font-size: 3rem;
  }
  
  .banner-content p {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.2rem;
  }
  
  .stat-card .number {
    font-family: 'Roboto', sans-serif;
    font-size: 2.2rem;
  }
  
  .stat-card .label {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.95rem;
  }
  
  .police-section h2 {
    font-family: 'Roboto', sans-serif;
    font-size: 2.2rem;
  }
  
  .quick-report-container h2,
  .wanted-section h2,
  .recent-reports-section h2,
  .about-summary-section h2 {
    font-family: 'Roboto', sans-serif;
    font-size: 2.2rem;
  }
  
  .form-row {
    grid-template-columns: 1fr;
    gap: 16px;
  }
  
  .about-header h2 {
    font-size: 2.5rem;
  }
  
  .about-subtitle {
    font-size: 1.1rem;
  }
  
  .about-main {
    grid-template-columns: 1fr;
    gap: 24px;
  }
  
  .about-card {
    padding: 32px 24px;
  }
  
  .about-stats {
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
    padding: 32px 24px;
  }
  
  .about-actions {
    flex-direction: column;
    align-items: center;
  }
  
  .btn-primary,
  .btn-secondary {
    width: 100%;
    max-width: 300px;
    text-align: center;
  }
}

@media (max-width: 768px) {
  .banner-content h1 {
    font-family: 'Open Sans', sans-serif;
    font-size: 2.5rem;
    font-weight: 700;
  }
  
  .banner-content p {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.1rem;
    font-weight: 400;
  }
  
  .banner-btns {
    flex-direction: column;
    align-items: center;
  }
  
  .banner-btns a {
    width: 100%;
    max-width: 300px;
    text-align: center;
  }
  
  .stats-section {
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 24px;
    margin: 60px auto;
  }
  
  .stat-card .number {
    font-family: 'Open Sans', sans-serif;
    font-size: 2rem;
    font-weight: 700;
  }
  
  .stat-card .label {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.9rem;
    font-weight: 400;
  }
  
  .police-list {
    grid-template-columns: 1fr;
  }
  
  .police-card h3 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.2rem;
    font-weight: 600;
  }
  
  .police-card div {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.95rem;
    font-weight: 400;
  }
  
  .emergency h3 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.5rem;
    font-weight: 700;
  }
  
  .emergency div {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.1rem;
    font-weight: 400;
  }
  
  .features-section h2 {
    font-family: 'Open Sans', sans-serif;
    font-size: 2rem;
    font-weight: 700;
  }
  
  .feature-card h3 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.2rem;
    font-weight: 600;
  }
  
  .feature-card p {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.95rem;
    font-weight: 400;
  }
  
  .police-section h2 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.8rem;
    font-weight: 700;
  }
}

@media (max-width: 480px) {
  .banner-content h1 {
    font-family: 'Open Sans', sans-serif;
    font-size: 2rem;
    font-weight: 700;
  }
  
  .banner-content p {
    font-family: 'Open Sans', sans-serif;
    font-size: 1rem;
    font-weight: 400;
  }
  
  .stats-section {
    grid-template-columns: 1fr;
    gap: 20px;
    margin: 40px auto;
  }
  
  .stat-card {
    padding: 32px 24px;
  }
  
  .stat-card .number {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.8rem;
    font-weight: 700;
  }
  
  .stat-card .label {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.85rem;
    font-weight: 400;
  }
  
  .police-card {
    padding: 24px 20px;
  }
  
  .police-card h3 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.1rem;
    font-weight: 600;
  }
  
  .police-card div {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.9rem;
    font-weight: 400;
  }
  
  .emergency {
    padding: 24px 20px;
  }
  
  .emergency h3 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.3rem;
    font-weight: 700;
  }
  
  .emergency div {
    font-family: 'Open Sans', sans-serif;
    font-size: 1rem;
    font-weight: 400;
  }
  
  .features-section h2 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.8rem;
    font-weight: 700;
  }
  
  .feature-card {
    padding: 32px 24px;
  }
  
  .feature-card h3 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.1rem;
    font-weight: 600;
  }
  
  .feature-card p {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.9rem;
    font-weight: 400;
  }
  
  .police-section h2 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.8rem;
    font-weight: 700;
  }
  
  .quick-report-container h2,
  .wanted-section h2,
  .recent-reports-section h2,
  .about-section h2 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.8rem;
    font-weight: 700;
  }
  
  .about-header h2 {
    font-family: 'Open Sans', sans-serif;
    font-size: 2rem;
    font-weight: 700;
  }
  
  .about-subtitle {
    font-family: 'Open Sans', sans-serif;
    font-size: 1rem;
    font-weight: 400;
  }
  
  .about-card h3 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.3rem;
    font-weight: 600;
  }
  
  .about-card p {
    font-family: 'Open Sans', sans-serif;
    font-size: 1rem;
    font-weight: 400;
  }
  .about-partners h4 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.2rem;
    font-weight: 700;
  }
  
  .values-grid {
    grid-template-columns: 1fr;
    gap: 12px;
  }
  
  .stats-grid {
    grid-template-columns: 1fr;
    gap: 12px;
  }
  
  .value-item,
  .about-stat {
    padding: 16px;
  }
  
  .value-title {
    font-family: 'Open Sans', sans-serif;
    font-size: 1rem;
    font-weight: 600;
  }
  
  .value-desc {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.85rem;
    font-weight: 400;
  }
  
  .stat-number {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.4rem;
    font-weight: 700;
  }
  
  .stat-label {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.8rem;
    font-weight: 400;
  }
  
  .feature-item {
    padding: 16px;
  }
  
  .feature-content h5 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1rem;
    font-weight: 600;
  }
  
  .feature-content p {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.85rem;
    font-weight: 400;
  }
  
  .partners-list {
    flex-direction: column;
    align-items: center;
  }
  
  .partner {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.85rem;
    font-weight: 500;
  }
  
  .about-cta {
    flex-direction: column;
    align-items: center;
  }
  
  .about-link {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.9rem;
    font-weight: 600;
    width: 100%;
    text-align: center;
  }
  
  .quick-report-form {
    padding: 20px;
  }
  
  .wanted-card {
    padding: 16px;
    flex-direction: column;
    text-align: center;
  }
  
  .wanted-avatar {
    width: 80px;
    height: 80px;
    font-size: 2rem;
    margin-bottom: 16px;
  }
  
  .wanted-info {
    text-align: center;
    margin-bottom: 16px;
  }
  
  .wanted-details {
    margin-bottom: 16px;
  }
  
  .wanted-avatar {
    width: 70px;
    height: 70px;
    font-size: 1.8rem;
  }
  
  .wanted-info h3 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.2rem;
    font-weight: 600;
  }
  
  .wanted-info .crime {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.9rem;
    font-weight: 600;
  }
  
  .wanted-details p {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.85rem;
    font-weight: 400;
  }
  
  .report-card {
    padding: 20px;
  }
  
  .report-card h3 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.1rem;
    font-weight: 600;
  }
  
  .report-card p {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.9rem;
    font-weight: 400;
  }
  
  .about-text p {
    font-family: 'Open Sans', sans-serif;
    font-size: 1rem;
    font-weight: 400;
  }
  
  .about-stats {
    grid-template-columns: 1fr;
    gap: 16px;
  }
  
  .stat-number {
    font-size: 1.4rem;
  }
  
  .stat-label {
    font-size: 0.9rem;
  }
}

/* View All Button */
.view-all-btn {
  text-align: center;
  margin-top: 40px;
}

.view-all-btn a {
  display: inline-block;
  background: linear-gradient(135deg, #000000, #333333);
  color: #ffffff;
  padding: 16px 32px;
  border-radius: 25px;
  text-decoration: none;
  font-family: 'Inter', sans-serif;
  font-weight: 600;
  font-size: 1.1rem;
  transition: all 0.3s ease;
  border: 2px solid #000000;
}

.view-all-btn a:hover {
  background: #ffffff;
  color: #000000;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.15);
}
</style>

<main class="page-content">
  <section class="banner">
    <div class="banner-content">
      <h1>Bảo vệ cộng đồng của chúng ta</h1>
      <p>Hệ thống cảnh báo tội phạm thông minh giúp bạn cập nhật thông tin về các hoạt động tội phạm trong khu vực và cách bảo vệ bản thân và gia đình một cách hiệu quả nhất.</p>
      <div class="banner-btns">
        <a href="report.php" class="report">🚨 Báo cáo tội phạm</a>
        <a href="danger.php" class="view">👁️ Xem cảnh báo</a>
      </div>
    </div>
  </section>
  
  <section class="stats-section">
    <div class="stat-card">
      <div class="icon">📊</div>
      <div class="number">8,374</div>
      <div class="label">Đối tượng đang bị truy nã</div>
    </div>
    <div class="stat-card">
      <div class="icon">⏱️</div>
      <div class="number">24/7</div>
      <div class="label">Hệ thống hoạt động liên tục</div>
    </div>
    <div class="stat-card">
      <div class="icon">👥</div>
      <div class="number">50K+</div>
      <div class="label">Người dân đã được cảnh báo</div>
    </div>
    <div class="stat-card">
      <div class="icon">🔍</div>
      <div class="number">89%</div>
      <div class="label">Tỷ lệ phá án thành công</div>
    </div>
  </section>
  
  <section id="police" class="police-section">
    <h2>🚔 Công An Gần Nhất</h2>
    <div class="police-list">
      <div class="police-card">
        <h3>Phòng Cảnh sát hình sự Công an tỉnh Bình Dương</h3>
        <div>📍 615 Đại lộ Bình Dương, Hiệp Thành, Thủ Dầu Một, Bình Dương</div>
        <div>📞 <a href="tel:02743824087">0274 3824 087</a></div>
        <div>⏰ Hoạt động 24/24</div>
        <a href="tel:02743824087" class="call-btn">📞 Gọi ngay</a>
      </div>
      <div class="police-card">
        <h3>Công An tỉnh Bình Dương</h3>
        <div>📍 681 Đ. Cách Mạng Tháng Tám, Chánh Nghĩa, Thủ Dầu Một, Bình Dương</div>
        <div>📞 <a href="tel:02743822638">0274 3822 638</a></div>
        <div>⏰ Hoạt động 24/24</div>
        <a href="tel:02743822638" class="call-btn">📞 Gọi ngay</a>
      </div>
      <div class="police-card">
        <h3>Công an TP. Thủ Dầu Một - Tỉnh Bình Dương</h3>
        <div>📍 Công an TP. Thủ Dầu Một - Tỉnh Bình Dương, Phường Phú Cường, Thành phố Thủ Dầu Một, Tỉnh Bình Dương</div>
        <div>📞 Không có thông tin</div>
        <div>⏰ Hoạt động 24/7</div>
        <a href="#" class="call-btn disabled">📞 Gọi ngay</a>
      </div>
    </div>
    <div class="emergency">
      <h3>🚨 Số Điện Thoại Khẩn Cấp</h3>
      <div>📞 <a href="tel:113">113</a> - Tổng đài cảnh sát</div>
      <a href="tel:113" class="call-btn">🚨 Gọi Khẩn Cấp</a>
    </div>
  </section>
  
  <section class="features-section">
    <h2>✨ Tính năng nổi bật</h2>
    <div class="features-grid">
      <div class="feature-card">
        <div class="icon">🔔</div>
        <h3>Cảnh báo tức thì</h3>
        <p>Nhận thông báo ngay lập tức về các hoạt động tội phạm trong khu vực của bạn.</p>
      </div>
      <div class="feature-card">
        <div class="icon">📱</div>
        <h3>Dễ dàng báo cáo</h3>
        <p>Giao diện đơn giản, dễ sử dụng để báo cáo các hoạt động đáng ngờ.</p>
      </div>
      <div class="feature-card">
        <div class="icon">🛡️</div>
        <h3>Bảo mật thông tin</h3>
        <p>Thông tin cá nhân được bảo vệ an toàn và chỉ chia sẻ với cơ quan chức năng.</p>
      </div>
    </div>
  </section>

  <!-- Quick Report Section -->
  <section class="quick-report-section">
    <div class="quick-report-container">
      <h2>🚨 Báo Cáo Nhanh</h2>
      <p class="subtitle">Báo cáo ngay khi phát hiện hoạt động đáng ngờ</p>
      
      <form class="quick-report-form" method="POST" enctype="multipart/form-data">
        <div class="form-row">
          <div class="form-group">
            <label for="name">Họ và tên *</label>
            <input type="text" id="name" name="name" required>
          </div>
          <div class="form-group">
            <label for="phone">Số điện thoại *</label>
            <input type="tel" id="phone" name="phone" required>
          </div>
        </div>
        
        <div class="form-group">
          <label for="location">Địa điểm xảy ra *</label>
          <input type="text" id="location" name="location" placeholder="Nhập địa chỉ cụ thể" required>
        </div>
        
        <div class="form-group">
          <label for="description">Mô tả sự việc *</label>
          <textarea id="description" name="description" rows="4" placeholder="Mô tả chi tiết những gì bạn đã chứng kiến..." required></textarea>
        </div>
        
        <div class="form-group">
          <label for="evidence">Hình ảnh/Video (nếu có)</label>
          <input type="file" id="evidence" name="evidence" accept="image/*,video/*">
        </div>
        
        <button type="submit" class="submit-btn">🚨 Gửi Báo Cáo</button>
      </form>
    </div>
  </section>

  <!-- Wanted Criminals Section -->
  <section class="wanted-section">
    <h2>🚨 Đối Tượng Truy Nã Khẩn Cấp</h2>
    <p class="subtitle">
      Thông tin từ <a href="https://truyna.bocongan.gov.vn/" target="_blank">trang truy nã chính thức</a> - Tổng số <strong>8,435</strong> đối tượng đang bị truy nã
    </p>
    <div class="wanted-grid">
      
      <div class="wanted-card">
        <div class="wanted-avatar">
          <img src="assets/images/police_avatar.png" alt="Nguyễn Mạnh Quỳnh">
        </div>
        <div class="wanted-info">
          <h3>Nguyễn Mạnh Quỳnh</h3>
          <p class="crime">Tội mua bán trái phép chất ma túy</p>
        </div>
        <div class="wanted-details">
          <p><strong>Năm sinh:</strong> 1997</p>
          <p><strong>Nơi ĐKTT:</strong> thôn Đông Mẫu, xã Yên Cường, Ý Yên, Nam Định</p>
          <p><strong>Quyết định:</strong> Số A10703 ngày 15/07/2025</p>
        </div>
        <div class="wanted-actions">
          <button class="report-btn" onclick="reportCriminal('Nguyễn Mạnh Quỳnh', '1997', 'thôn Đông Mẫu, xã Yên Cường, Ý Yên, Nam Định', 'Nguyễn Văn Ngọc - Đinh Thị Huyền', 'Tội mua bán trái phép chất ma túy', 'Số A10703 ngày 15/07/2025', 'Cơ quan CSĐT TP về ma túy CA tỉnh Bình Dương')">🚨 Báo tin</button>
          <button class="details" onclick="showCriminalDetail('Nguyễn Mạnh Quỳnh', '1997', 'thôn Đông Mẫu, xã Yên Cường, Ý Yên, Nam Định', 'Nguyễn Văn Ngọc - Đinh Thị Huyền', 'Tội mua bán trái phép chất ma túy', 'Số A10703 ngày 15/07/2025', 'Cơ quan CSĐT TP về ma túy CA tỉnh Bình Dương')">📋 Chi tiết</button>
        </div>
      </div>

      <div class="wanted-card">
        <div class="wanted-avatar">
          <img src="assets/images/police_avatar.png" alt="Phạm Văn Lưu">
        </div>
        <div class="wanted-info">
          <h3>Phạm Văn Lưu</h3>
          <p class="crime">Tội tổ chức đánh bạc hoặc gá bạc</p>
        </div>
        <div class="wanted-details">
          <p><strong>Năm sinh:</strong> 1987</p>
          <p><strong>Nơi ĐKTT:</strong> tổ 1, phường Nghĩa Lộ, TP Quảng Ngãi, Quảng Ngãi</p>
          <p><strong>Quyết định:</strong> Số 4338 ngày 14/07/2025</p>
        </div>
        <div class="wanted-actions">
          <button class="report-btn" onclick="reportCriminal('Phạm Văn Lưu', '1987', 'tổ 1, phường Nghĩa Lộ, TP Quảng Ngãi, Quảng Ngãi', 'Phạm Văn Đúng - Nguyễn Thị Chín', 'Tội tổ chức đánh bạc hoặc gá bạc', 'Số 4338 ngày 14/07/2025', 'Cơ quan CSĐT TP về TTXH CA tỉnh Quảng Ngãi')">🚨 Báo tin</button>
          <button class="details" onclick="showCriminalDetail('Phạm Văn Lưu', '1987', 'tổ 1, phường Nghĩa Lộ, TP Quảng Ngãi, Quảng Ngãi', 'Phạm Văn Đúng - Nguyễn Thị Chín', 'Tội tổ chức đánh bạc hoặc gá bạc', 'Số 4338 ngày 14/07/2025', 'Cơ quan CSĐT TP về TTXH CA tỉnh Quảng Ngãi')">📋 Chi tiết</button>
        </div>
      </div>

      <div class="wanted-card">
        <div class="wanted-avatar">
          <img src="assets/images/police_avatar.png" alt="Nguyễn Phúc Hậu">
        </div>
        <div class="wanted-info">
          <h3>Nguyễn Phúc Hậu</h3>
          <p class="crime">Tội gây rối trật tự công cộng</p>
        </div>
        <div class="wanted-details">
          <p><strong>Năm sinh:</strong> 2001</p>
          <p><strong>Nơi ĐKTT:</strong> khóm Tân Thành A, phường 2, Ngã Năm, Sóc Trăng</p>
          <p><strong>Quyết định:</strong> Số G2244 ngày 11/07/2025</p>
        </div>
        <div class="wanted-actions">
          <button class="report-btn" onclick="reportCriminal('Nguyễn Phúc Hậu', '2001', 'khóm Tân Thành A, phường 2, Ngã Năm, Sóc Trăng', 'Nguyễn Minh Phúc - Nguyễn Thị Vân', 'Tội gây rối trật tự công cộng', 'Số G2244 ngày 11/07/2025', 'Cơ quan CSĐT CA TP. Hồ Chí Minh')">🚨 Báo tin</button>
          <button class="details" onclick="showCriminalDetail('Nguyễn Phúc Hậu', '2001', 'khóm Tân Thành A, phường 2, Ngã Năm, Sóc Trăng', 'Nguyễn Minh Phúc - Nguyễn Thị Vân', 'Tội gây rối trật tự công cộng', 'Số G2244 ngày 11/07/2025', 'Cơ quan CSĐT CA TP. Hồ Chí Minh')">📋 Chi tiết</button>
        </div>
      </div>
    </div>
    
    <div class="view-all-btn">
      <a href="danger.php">
        🔍 Xem tất cả 8,435 đối tượng truy nã
      </a>
    </div>
  </section>

  <!-- Recent Reports Section -->
  <section class="recent-reports-section">
    <h2>📋 Báo Cáo Gần Đây</h2>
    <p class="subtitle">Các báo cáo mới nhất từ cộng đồng</p>
    
    <div class="reports-grid">
      <div class="report-card">
        <div class="report-header">
          <span class="report-type urgent">🚨 Khẩn cấp</span>
          <span class="report-time">2 giờ trước</span>
        </div>
        <h3>Phát hiện đối tượng đáng ngờ</h3>
        <p class="report-location">📍 Khu vực: Chợ Bình Dương, Thủ Dầu Một</p>
        <p class="report-description">Người dân phát hiện đối tượng có hành vi đáng ngờ, đang theo dõi và báo cáo...</p>
        <div class="report-status">
          <span class="status processing">🔄 Đang xử lý</span>
        </div>
      </div>

      <div class="report-card">
        <div class="report-header">
          <span class="report-type normal">📝 Thông thường</span>
          <span class="report-time">5 giờ trước</span>
        </div>
        <h3>Báo cáo về hoạt động bất thường</h3>
        <p class="report-location">📍 Khu vực: Đường Nguyễn Văn Linh, Dĩ An</p>
        <p class="report-description">Có nhiều xe máy đỗ bất thường tại khu vực này vào giờ khuya...</p>
        <div class="report-status">
          <span class="status completed">✅ Đã xử lý</span>
        </div>
      </div>

      <div class="report-card">
        <div class="report-header">
          <span class="report-type urgent">🚨 Khẩn cấp</span>
          <span class="report-time">1 ngày trước</span>
        </div>
        <h3>Báo cáo về tiếng động lạ</h3>
        <p class="report-location">📍 Khu vực: Khu dân cư Phú Hòa, Thuận An</p>
        <p class="report-description">Nghe thấy tiếng động lạ và tiếng la hét từ nhà hàng xóm...</p>
        <div class="report-status">
          <span class="status completed">✅ Đã xử lý</span>
        </div>
      </div>
    </div>
    
    <div class="view-all-btn">
      <a href="list.php">
        📋 Xem tất cả báo cáo
      </a>
    </div>
  </section>

  <!-- About Section -->
  <section class="about-section">
    <div class="about-container">
      <div class="about-header">
        <h2>🛡️ Về Chúng Tôi</h2>
        <p class="about-subtitle">Hệ thống cảnh báo tội phạm thông minh - Bảo vệ cộng đồng, xây dựng xã hội an toàn</p>
      </div>
      
      <div class="about-content">
        <div class="about-main">
          <div class="about-card">
            <div class="card-icon">🎯</div>
            <h3>Sứ Mệnh</h3>
            <p>Xây dựng cộng đồng an toàn thông qua kết nối người dân với cơ quan chức năng, cung cấp cảnh báo tội phạm real-time.</p>
          </div>
          
          <div class="about-card">
            <div class="card-icon">💎</div>
            <h3>Giá Trị</h3>
            <p>An toàn, nhanh chóng, chính xác và cộng đồng - những giá trị cốt lõi định hướng mọi hoạt động của chúng tôi.</p>
          </div>
          
          <div class="about-card">
            <div class="card-icon">✨</div>
            <h3>Tính Năng</h3>
            <p>Cảnh báo tức thì, báo cáo dễ dàng, bảo mật tuyệt đối và AI thông minh phân tích pattern.</p>
          </div>
        </div>
        
        <div class="about-stats">
          <div class="stat-item">
            <div class="stat-number">24/7</div>
            <div class="stat-label">Hoạt động</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">50K+</div>
            <div class="stat-label">Người dùng</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">100%</div>
            <div class="stat-label">Bảo mật</div>
          </div>
          <div class="stat-item">
            <div class="stat-number">89%</div>
            <div class="stat-label">Thành công</div>
          </div>
        </div>
        
        <div class="about-actions">
          <a href="about.php" class="btn-primary">📖 Tìm Hiểu Chi Tiết</a>
          <a href="report.php" class="btn-secondary">🚨 Báo Cáo Ngay</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Criminal Detail Modal -->
  <div id="criminalModal" class="criminal-modal">
    <div class="modal-content">
      <button onclick="closeCriminalModal()" class="modal-close">×</button>
      <h2 id="modalTitle" class="modal-title"></h2>
      <div id="modalContent">
        <!-- Content will be filled by JavaScript -->
      </div>
      <div class="modal-actions">
        <a href="tel:113">🚨 Gọi 113 báo tin</a>
        <button onclick="closeCriminalModal()" class="close">Đóng</button>
      </div>
    </div>
  </div>

  <script>
  function showCriminalDetail(name, birthYear, address, parents, crime, decision, unit) {
    const modal = document.getElementById('criminalModal');
    const title = document.getElementById('modalTitle');
    const content = document.getElementById('modalContent');
    
    title.textContent = name;
    content.innerHTML = `
      <div class="modal-info">
        <h3>📋 Thông tin chi tiết</h3>
        <p><strong>Họ và tên:</strong> ${name}</p>
        <p><strong>Năm sinh:</strong> ${birthYear}</p>
        <p><strong>Nơi đăng ký thường trú:</strong> ${address}</p>
        <p><strong>Họ tên bố/mẹ:</strong> ${parents}</p>
        <p><strong>Tội danh:</strong> ${crime}</p>
        <p><strong>Số quyết định:</strong> ${decision}</p>
        <p><strong>Đơn vị ra quyết định:</strong> ${unit}</p>
      </div>
      
      <div class="modal-warning">
        <h4>⚠️ Lưu ý quan trọng</h4>
        <ul>
          <li>KHÔNG tiếp cận trực tiếp đối tượng</li>
          <li>Gọi ngay 113 khi phát hiện</li>
          <li>Cung cấp thông tin chính xác</li>
          <li>Bảo vệ an toàn cho bản thân</li>
        </ul>
      </div>
      
      <div class="modal-contact">
        <h4>📞 Thông tin liên hệ</h4>
        <p><strong>Tổng đài cảnh sát:</strong> 113</p>
        <p><strong>Email:</strong> c01@mps.gov.vn</p>
        <p><strong>Website:</strong> <a href="https://truyna.bocongan.gov.vn/" target="_blank">truyna.bocongan.gov.vn</a></p>
      </div>
    `;
    
    modal.style.display = 'block';
  }
  
  function closeCriminalModal() {
    document.getElementById('criminalModal').style.display = 'none';
  }
  
  // Function to report criminal and initiate call
  function reportCriminal(name, birthYear, address, parents, crime, decision, unit) {
    const confirmMessage = `🚨 BÁO TIN ĐỐI TƯỢNG TRUY NÃ\n\n` +
                          `Tên: ${name}\n` +
                          `Tội danh: ${crime}\n\n` +
                                                     `Bạn có chắc chắn muốn gọi 113 để báo tin về đối tượng này?\n\n` +
                           `⚠️ Chỉ gọi khi thực sự phát hiện đối tượng!\n` +
                           `📞 Số điện thoại: 113`;
    
    if (confirm(confirmMessage)) {
      // Check if mobile device
      const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
      
      if (isMobile) {
        // On mobile, try to initiate call directly
        try {
          window.location.href = 'tel:113';
        } catch (error) {
          console.log('Could not initiate call:', error);
          alert(`🚨 Gọi số khẩn cấp: 113\n\nĐối tượng: ${name}\nTội danh: ${crime}`);
        }
      } else {
        // On desktop, show instructions
        const desktopMessage = `📞 Để báo tin về đối tượng ${name}:\n\n` +
                              `📱 Trên điện thoại: Gọi 113\n` +
                              `💻 Trên máy tính: Sử dụng ứng dụng gọi video hoặc gọi từ điện thoại\n\n` +
                              `Thông tin đối tượng:\n` +
                              `- Tên: ${name}\n` +
                              `- Tội danh: ${crime}\n` +
                              `- Quyết định: ${decision}\n\n` +
                              `Số điện thoại: 113`;
        
        alert(desktopMessage);
        
        // Try to open tel: link anyway (some desktop apps support it)
        try {
          window.location.href = 'tel:113';
        } catch (error) {
          console.log('Desktop tel: link not supported');
        }
      }
    }
  }
  
  // Close modal when clicking outside
  document.getElementById('criminalModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeCriminalModal();
    }
  });
  </script>
</main>
<?php include 'footer.php'; ?>