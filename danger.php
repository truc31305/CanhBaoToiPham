<?php include 'header.php'; ?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&family=Open+Sans:wght@300;400;600;700&display=swap');

.danger-hero {
  background: linear-gradient(135deg, rgba(0, 0, 0, 0.8) 0%, rgba(52, 58, 64, 0.8) 100%);
  min-height: 400px;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
}

.danger-hero::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: url('assets/images/danger_hero.png') center/cover;
  opacity: 0.3;
  z-index: 1;
}

.danger-hero::after {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.05"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');
  animation: float 20s ease-in-out infinite;
  z-index: 1;
}

.danger-hero-content {
  position: relative;
  z-index: 2;
  text-align: center;
  color: #fff;
  max-width: 800px;
  padding: 0 24px;
}

.danger-hero-content h1 {
  font-family: 'Playfair Display', serif;
  font-size: 3.5rem;
  font-weight: 900;
  margin-bottom: 24px;
  text-shadow: 0 4px 8px rgba(0,0,0,0.3);
  animation: slideInFromTop 1s ease-out;
  letter-spacing: -0.02em;
}

.danger-hero-content p {
  font-family: 'Inter', sans-serif;
  font-size: 1.4rem;
  margin-bottom: 40px;
  opacity: 0.95;
  line-height: 1.8;
  animation: slideInFromTop 1s ease-out 0.2s both;
  letter-spacing: 0.01em;
}

.danger-hero-content a {
  color: #fff;
  text-decoration: underline;
  transition: opacity 0.3s ease;
}

.danger-hero-content a:hover {
  opacity: 0.8;
}

.emergency-section {
  background: rgba(255,255,255,0.95);
  padding: 60px 0;
  margin: 40px 0;
}

.emergency-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 24px;
}

.emergency-section h2 {
  font-family: 'Playfair Display', serif;
  font-size: 2.5rem;
  font-weight: 700;
  color: #000;
  text-align: center;
  margin-bottom: 40px;
  letter-spacing: -0.02em;
}

.emergency-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 24px;
}

.emergency-card {
  background: linear-gradient(135deg, #dc3545, #c82333);
  border-radius: 20px;
  padding: 32px;
  text-align: center;
  color: #fff;
  box-shadow: 0 10px 25px rgba(220, 53, 69, 0.3);
  transition: all 0.3s ease;
}

.emergency-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 15px 35px rgba(220, 53, 69, 0.4);
}

.emergency-card .icon {
  font-size: 3rem;
  margin-bottom: 16px;
  display: block;
}

.emergency-card h3 {
  font-family: 'Inter', sans-serif;
  font-size: 1.3rem;
  font-weight: 700;
  margin-bottom: 12px;
}

.emergency-card .number {
  font-family: 'Playfair Display', serif;
  font-size: 2rem;
  font-weight: 900;
  margin-bottom: 16px;
  letter-spacing: -0.02em;
}

.emergency-card .call-btn {
  background: rgba(255,255,255,0.2);
  color: #fff;
  padding: 12px 24px;
  border-radius: 25px;
  text-decoration: none;
  font-family: 'Inter', sans-serif;
  font-weight: 600;
  display: inline-block;
  transition: all 0.3s ease;
}

.emergency-card .call-btn:hover {
  background: rgba(255,255,255,0.3);
  transform: translateY(-2px);
}

.wanted-section {
  max-width: 1200px;
  margin: 80px auto;
  padding: 0 24px;
}

.wanted-section h2 {
  font-family: 'Playfair Display', serif;
  font-size: 2.5rem;
  font-weight: 700;
  color: #000;
  text-align: center;
  margin-bottom: 60px;
  letter-spacing: -0.02em;
}

.wanted-section .subtitle {
  font-family: 'Inter', sans-serif;
  font-size: 1.1rem;
  color: #495057;
  text-align: center;
  margin-bottom: 40px;
  line-height: 1.6;
}

.wanted-section .subtitle a {
  color: #000;
  text-decoration: underline;
  transition: opacity 0.3s ease;
}

.wanted-section .subtitle a:hover {
  opacity: 0.7;
}

.wanted-grid {
  display: flex;
  flex-direction: column;
  gap: 24px;
  margin-top: 40px;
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
  transform: translateY(-4px);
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

.view-all-btn {
  text-align: center;
  margin-top: 40px;
}

.view-all-btn a {
  background: linear-gradient(135deg, #000, #495057);
  color: #fff;
  padding: 16px 32px;
  border-radius: 25px;
  text-decoration: none;
  font-family: 'Inter', sans-serif;
  font-weight: 600;
  font-size: 1.1rem;
  display: inline-block;
  transition: all 0.3s ease;
}

.view-all-btn a:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.15);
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
  color: #000;
  text-align: center;
  margin-bottom: 30px;
  letter-spacing: -0.02em;
}

.modal-info {
  background: #f8f9fa;
  padding: 20px;
  border-radius: 12px;
  margin-bottom: 20px;
}

.modal-info h3 {
  font-family: 'Inter', sans-serif;
  color: #dc3545;
  font-size: 1.2rem;
  margin-bottom: 16px;
  font-weight: 600;
}

.modal-info p {
  font-family: 'Inter', sans-serif;
  color: #495057;
  margin-bottom: 8px;
  line-height: 1.6;
}

.modal-warning {
  background: #fff3cd;
  padding: 20px;
  border-radius: 12px;
  margin-bottom: 20px;
  border-left: 4px solid #ffc107;
}

.modal-warning h4 {
  font-family: 'Inter', sans-serif;
  color: #856404;
  margin-bottom: 12px;
  font-weight: 600;
}

.modal-warning ul {
  font-family: 'Inter', sans-serif;
  color: #856404;
  margin-left: 20px;
  line-height: 1.6;
}

.modal-contact {
  background: #d1ecf1;
  padding: 20px;
  border-radius: 12px;
  border-left: 4px solid #17a2b8;
}

.modal-contact h4 {
  font-family: 'Inter', sans-serif;
  color: #0c5460;
  margin-bottom: 12px;
  font-weight: 600;
}

.modal-contact p {
  font-family: 'Inter', sans-serif;
  color: #0c5460;
  margin-bottom: 8px;
  line-height: 1.6;
}

.modal-contact a {
  color: #0c5460;
  text-decoration: underline;
  transition: opacity 0.3s ease;
}

.modal-contact a:hover {
  opacity: 0.7;
}

.modal-actions {
  text-align: center;
  margin-top: 30px;
}

.modal-actions a,
.modal-actions button {
  background: linear-gradient(135deg, #dc3545, #c82333);
  color: #fff;
  padding: 12px 24px;
  border-radius: 20px;
  text-decoration: none;
  font-family: 'Inter', sans-serif;
  font-weight: 600;
  display: inline-block;
  margin-right: 12px;
  border: none;
  cursor: pointer;
  transition: all 0.3s ease;
}

.modal-actions button.close {
  background: linear-gradient(135deg, #6c757d, #495057);
}

  .modal-actions a:hover,
  .modal-actions button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
  }

  /* Safety Section Styles */
  .safety-section {
    background: #f8f9fa;
    padding: 80px 0;
    margin: 80px 0;
  }

  .safety-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
  }

  .safety-section h2 {
    font-family: 'Playfair Display', serif;
    font-size: 2.5rem;
    font-weight: 700;
    color: #000;
    text-align: center;
    margin-bottom: 24px;
    letter-spacing: -0.02em;
  }

  .safety-subtitle {
    font-family: 'Inter', sans-serif;
    font-size: 1.2rem;
    color: #495057;
    text-align: center;
    margin-bottom: 60px;
    line-height: 1.6;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
  }

  .safety-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 32px;
    margin-bottom: 60px;
  }

  .safety-card {
    background: #ffffff;
    border: 1px solid #e5e5e5;
    border-radius: 20px;
    padding: 32px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }

  .safety-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #28a745, #20c997);
  }

  .safety-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.12);
  }

  .safety-icon {
    font-size: 3rem;
    margin-bottom: 24px;
    display: block;
    text-align: center;
  }

  .safety-card h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.4rem;
    font-weight: 700;
    color: #000;
    margin-bottom: 24px;
    text-align: center;
    letter-spacing: -0.01em;
  }

  .safety-content h4 {
    font-family: 'Inter', sans-serif;
    font-size: 1.1rem;
    font-weight: 600;
    color: #000;
    margin-bottom: 12px;
    margin-top: 20px;
  }

  .safety-content h4:first-child {
    margin-top: 0;
  }

  .safety-content ul {
    list-style: none;
    padding: 0;
    margin: 0 0 20px 0;
  }

  .safety-content li {
    font-family: 'Inter', sans-serif;
    font-size: 0.95rem;
    color: #495057;
    margin-bottom: 8px;
    padding-left: 20px;
    position: relative;
    line-height: 1.5;
  }

  .safety-content li::before {
    content: '•';
    color: #28a745;
    font-weight: bold;
    position: absolute;
    left: 0;
  }

  .emergency-tips {
    background: linear-gradient(135deg, #dc3545, #c82333);
    border-radius: 20px;
    padding: 40px;
    text-align: center;
    color: #fff;
  }

  .emergency-tips h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 32px;
    letter-spacing: -0.01em;
  }

  .emergency-tips-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 24px;
  }

  .emergency-tip {
    background: rgba(255,255,255,0.1);
    border-radius: 12px;
    padding: 24px;
    transition: all 0.3s ease;
  }

  .emergency-tip:hover {
    background: rgba(255,255,255,0.2);
    transform: translateY(-2px);
  }

  .tip-number {
    display: block;
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    font-weight: 900;
    margin-bottom: 8px;
    letter-spacing: -0.02em;
  }

  .tip-label {
    font-family: 'Inter', sans-serif;
    font-size: 1rem;
    font-weight: 600;
    opacity: 0.9;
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

@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-20px); }
}

/* Mobile Responsive Fonts */
@media (max-width: 1200px) {
  .danger-hero-content h1 {
    font-family: 'Roboto', sans-serif;
    font-size: 3rem;
  }
  
  .danger-hero-content p {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.2rem;
  }
  
  .emergency-section h2,
  .wanted-section h2,
  .safety-section h2 {
    font-family: 'Roboto', sans-serif;
    font-size: 2.2rem;
  }
  
  .emergency-card h3 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.2rem;
  }
  
  .wanted-info h3 {
    font-family: 'Roboto', sans-serif;
    font-size: 1.2rem;
  }
}

@media (max-width: 768px) {
  .danger-hero-content h1 {
    font-family: 'Open Sans', sans-serif;
    font-size: 2.5rem;
    font-weight: 700;
  }
  
  .danger-hero-content p {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.1rem;
    font-weight: 400;
  }
  
  .emergency-section h2,
  .wanted-section h2,
  .safety-section h2 {
    font-family: 'Open Sans', sans-serif;
    font-size: 2rem;
    font-weight: 700;
  }
  
  .wanted-section .subtitle,
  .safety-subtitle {
    font-family: 'Open Sans', sans-serif;
    font-size: 1rem;
    font-weight: 400;
  }
  
  .emergency-grid {
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
  }
  
  .emergency-card {
    padding: 24px 20px;
  }
  
  .emergency-card h3 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.1rem;
    font-weight: 600;
  }
  
  .emergency-card .number {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.8rem;
    font-weight: 700;
  }
  
  .wanted-grid {
    gap: 20px;
  }
  
  .wanted-card {
    padding: 20px;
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
  
  .wanted-info h3 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.1rem;
    font-weight: 600;
  }
  
  .wanted-details p {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.9rem;
    font-weight: 400;
  }
  
  .wanted-actions {
    flex-direction: column;
  }
  
  .safety-grid {
    grid-template-columns: 1fr;
    gap: 24px;
  }
  
  .safety-card {
    padding: 24px;
  }
  
  .safety-card h3 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.2rem;
    font-weight: 600;
  }
  
  .safety-content h4 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1rem;
    font-weight: 600;
  }
  
  .safety-content li {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.9rem;
    font-weight: 400;
  }
  
  .emergency-tips {
    padding: 24px;
  }
  
  .emergency-tips h3 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.4rem;
    font-weight: 700;
  }
  
  .emergency-tips-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
  }
  
  .tip-number {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.6rem;
    font-weight: 700;
  }
  
  .tip-label {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.9rem;
    font-weight: 600;
  }
  
  .modal-content {
    margin: 20px;
    padding: 24px 20px;
  }
  
  .modal-title {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.6rem;
    font-weight: 700;
  }
  
  .modal-info h3,
  .modal-warning h4,
  .modal-contact h4 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.1rem;
    font-weight: 600;
  }
  
  .modal-info p,
  .modal-warning ul,
  .modal-contact p {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.95rem;
    font-weight: 400;
  }
}

@media (max-width: 480px) {
  .danger-hero-content h1 {
    font-family: 'Open Sans', sans-serif;
    font-size: 2rem;
    font-weight: 700;
  }
  
  .danger-hero-content p {
    font-family: 'Open Sans', sans-serif;
    font-size: 1rem;
    font-weight: 400;
  }
  
  .emergency-section h2,
  .wanted-section h2,
  .safety-section h2 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.8rem;
    font-weight: 700;
  }
  
  .wanted-card {
    padding: 16px;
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
  
  .wanted-section .subtitle,
  .safety-subtitle {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.95rem;
    font-weight: 400;
  }
  
  .emergency-card {
    padding: 20px 16px;
  }
  
  .emergency-card h3 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1rem;
    font-weight: 600;
  }
  
  .emergency-card .number {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.6rem;
    font-weight: 700;
  }
  
  .wanted-card {
    padding: 20px 16px;
  }
  
  .safety-card {
    padding: 20px 16px;
  }
  
  .safety-card h3 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.1rem;
    font-weight: 600;
  }
  
  .safety-content h4 {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.95rem;
    font-weight: 600;
  }
  
  .safety-content li {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.85rem;
    font-weight: 400;
  }
  
  .emergency-tips {
    padding: 20px 16px;
  }
  
  .emergency-tips h3 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.2rem;
    font-weight: 700;
  }
  
  .emergency-tips-grid {
    grid-template-columns: 1fr;
    gap: 12px;
  }
  
  .tip-number {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.4rem;
    font-weight: 700;
  }
  
  .tip-label {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.85rem;
    font-weight: 600;
  }
  
  .wanted-info h3 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1rem;
    font-weight: 600;
  }
  
  .wanted-details p {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.85rem;
    font-weight: 400;
  }
  
  .modal-content {
    margin: 10px;
    padding: 20px 16px;
  }
  
  .modal-title {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.4rem;
    font-weight: 700;
  }
  
  .modal-info h3,
  .modal-warning h4,
  .modal-contact h4 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1rem;
    font-weight: 600;
  }
  
  .modal-info p,
  .modal-warning ul,
  .modal-contact p {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.9rem;
    font-weight: 400;
  }
}
</style>

<main class="page-content">
  <!-- Hero Section -->
  <section class="danger-hero">
    <div class="danger-hero-content">
      <h1>🚨 Cảnh Báo Nguy Hiểm</h1>
      <p>
        Thông tin cập nhật từ <a href="https://truyna.bocongan.gov.vn/" target="_blank">trang truy nã chính thức</a> - Tổng số <strong>8,435</strong> đối tượng đang bị truy nã
      </p>
    </div>
  </section>

  <!-- Emergency Numbers -->
  <section class="emergency-section">
    <div class="emergency-container">
      <h2>📞 Số Điện Thoại Khẩn Cấp</h2>
      <div class="emergency-grid">
        <div class="emergency-card">
          <div class="icon">🚨</div>
          <h3>Cảnh sát</h3>
          <div class="number">113</div>
          <a href="tel:113" class="call-btn">Gọi ngay</a>
        </div>
        
        <div class="emergency-card">
          <div class="icon">🚑</div>
          <h3>Cấp cứu</h3>
          <div class="number">115</div>
          <a href="tel:115" class="call-btn">Gọi ngay</a>
        </div>
        
        <div class="emergency-card">
          <div class="icon">🚒</div>
          <h3>Cứu hỏa</h3>
          <div class="number">114</div>
          <a href="tel:114" class="call-btn">Gọi ngay</a>
        </div>
        
        <div class="emergency-card">
          <div class="icon">🆘</div>
          <h3>Tổng đài</h3>
          <div class="number">111</div>
          <a href="tel:111" class="call-btn">Gọi ngay</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Wanted Criminals Section -->
  <section class="wanted-section">
    <h2>🚨 Đối Tượng Truy Nã Khẩn Cấp</h2>
    <p class="subtitle">
      Thông tin từ <a href="https://truyna.bocongan.gov.vn/" target="_blank">trang truy nã chính thức</a> - Tổng số <strong id="wanted-count">8,435</strong> đối tượng đang bị truy nã
    </p>
    <div class="wanted-grid" id="wanted-grid">
      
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
          <p><strong>Họ tên bố/mẹ:</strong> Nguyễn Văn Ngọc - Đinh Thị Huyền</p>
          <p><strong>Quyết định:</strong> Số A10703 ngày 15/07/2025</p>
          <p><strong>Đơn vị ra QĐ:</strong> Cơ quan CSĐT TP về ma túy CA tỉnh Bình Dương</p>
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
          <p><strong>Họ tên bố/mẹ:</strong> Phạm Văn Đúng - Nguyễn Thị Chín</p>
          <p><strong>Quyết định:</strong> Số 4338 ngày 14/07/2025</p>
          <p><strong>Đơn vị ra QĐ:</strong> Cơ quan CSĐT TP về TTXH CA tỉnh Quảng Ngãi</p>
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
          <p><strong>Họ tên bố/mẹ:</strong> Nguyễn Minh Phúc - Nguyễn Thị Vân</p>
          <p><strong>Quyết định:</strong> Số G2244 ngày 11/07/2025</p>
          <p><strong>Đơn vị ra QĐ:</strong> Cơ quan CSĐT CA TP. Hồ Chí Minh</p>
        </div>
        <div class="wanted-actions">
          <button class="report-btn" onclick="reportCriminal('Nguyễn Phúc Hậu', '2001', 'khóm Tân Thành A, phường 2, Ngã Năm, Sóc Trăng', 'Nguyễn Minh Phúc - Nguyễn Thị Vân', 'Tội gây rối trật tự công cộng', 'Số G2244 ngày 11/07/2025', 'Cơ quan CSĐT CA TP. Hồ Chí Minh')">🚨 Báo tin</button>
          <button class="details" onclick="showCriminalDetail('Nguyễn Phúc Hậu', '2001', 'khóm Tân Thành A, phường 2, Ngã Năm, Sóc Trăng', 'Nguyễn Minh Phúc - Nguyễn Thị Vân', 'Tội gây rối trật tự công cộng', 'Số G2244 ngày 11/07/2025', 'Cơ quan CSĐT CA TP. Hồ Chí Minh')">📋 Chi tiết</button>
        </div>
      </div>

      <div class="wanted-card">
        <div class="wanted-avatar">
          <img src="assets/images/police_avatar.png" alt="Châu Anh Cường">
        </div>
        <div class="wanted-info">
          <h3>Châu Anh Cường</h3>
          <p class="crime">Tội cố ý gây thương tích</p>
        </div>
        <div class="wanted-details">
          <p><strong>Năm sinh:</strong> 2001</p>
          <p><strong>Nơi ĐKTT:</strong> ấp Chợ Cũ, thị trấn Mỹ Xuyên, Mỹ Xuyên, Sóc Trăng</p>
          <p><strong>Họ tên bố/mẹ:</strong> Châu Anh Hoàng - Thái Huệ Bích</p>
          <p><strong>Quyết định:</strong> Số D21556 ngày 11/07/2025</p>
          <p><strong>Đơn vị ra QĐ:</strong> Văn phòng Cơ quan CSĐT CA tỉnh Bình Dương</p>
        </div>
        <div class="wanted-actions">
          <button class="report-btn" onclick="reportCriminal('Châu Anh Cường', '2001', 'ấp Chợ Cũ, thị trấn Mỹ Xuyên, Mỹ Xuyên, Sóc Trăng', 'Châu Anh Hoàng - Thái Huệ Bích', 'Tội cố ý gây thương tích hoặc gây tổn hại cho sức khỏe của người khác', 'Số D21556 ngày 11/07/2025', 'Văn phòng Cơ quan CSĐT CA tỉnh Bình Dương')">🚨 Báo tin</button>
          <button class="details" onclick="showCriminalDetail('Châu Anh Cường', '2001', 'ấp Chợ Cũ, thị trấn Mỹ Xuyên, Mỹ Xuyên, Sóc Trăng', 'Châu Anh Hoàng - Thái Huệ Bích', 'Tội cố ý gây thương tích hoặc gây tổn hại cho sức khỏe của người khác', 'Số D21556 ngày 11/07/2025', 'Văn phòng Cơ quan CSĐT CA tỉnh Bình Dương')">📋 Chi tiết</button>
        </div>
      </div>
    </div>
    
    <div class="view-all-btn">
      <a href="https://truyna.bocongan.gov.vn/" target="_blank">
        🔍 Xem tất cả 8,435 đối tượng truy nã
      </a>
    </div>
  </section>

  <!-- Safety Tips Section -->
  <section class="safety-section">
    <div class="safety-container">
      <h2>🛡️ Hướng Dẫn An Toàn & Phòng Tránh</h2>
      <p class="safety-subtitle">
        Những biện pháp bảo vệ bản thân và gia đình khỏi các mối nguy hiểm
      </p>
      
      <div class="safety-grid">
        <div class="safety-card">
          <div class="safety-icon">🏠</div>
          <h3>Bảo Vệ Nhà Cửa</h3>
          <div class="safety-content">
            <h4>🔒 An toàn cửa ra vào:</h4>
            <ul>
              <li>Lắp đặt khóa an toàn, chống phá khóa</li>
              <li>Kiểm tra cửa trước khi mở</li>
              <li>Không mở cửa cho người lạ</li>
              <li>Lắp camera an ninh nếu có thể</li>
            </ul>
            
            <h4>🪟 An toàn cửa sổ:</h4>
            <ul>
              <li>Đóng cửa sổ khi ra ngoài</li>
              <li>Lắp song sắt an toàn</li>
              <li>Kiểm tra khóa cửa sổ thường xuyên</li>
            </ul>
          </div>
        </div>

        <div class="safety-card">
          <div class="safety-icon">🚶‍♀️</div>
          <h3>An Toàn Đường Phố</h3>
          <div class="safety-content">
            <h4>🚶‍♂️ Khi đi bộ:</h4>
            <ul>
              <li>Đi bộ trên vỉa hè, tránh đi một mình ban đêm</li>
              <li>Mang theo điện thoại và tiền bạc tối thiểu</li>
              <li>Chú ý môi trường xung quanh</li>
              <li>Tránh đi qua các khu vực vắng vẻ</li>
            </ul>
            
            <h4>🚗 Khi lái xe:</h4>
            <ul>
              <li>Khóa cửa xe khi lái</li>
              <li>Không dừng xe ở nơi vắng vẻ</li>
              <li>Gọi cứu hộ nếu xe bị hỏng</li>
            </ul>
          </div>
        </div>

        <div class="safety-card">
          <div class="safety-icon">💰</div>
          <h3>Bảo Vệ Tài Sản</h3>
          <div class="safety-content">
            <h4>💳 Bảo vệ thông tin cá nhân:</h4>
            <ul>
              <li>Không chia sẻ thông tin cá nhân với người lạ</li>
              <li>Bảo vệ mật khẩu ngân hàng</li>
              <li>Kiểm tra email lừa đảo</li>
              <li>Không click vào link đáng ngờ</li>
            </ul>
            
            <h4>💎 Bảo vệ tài sản có giá trị:</h4>
            <ul>
              <li>Cất giữ tiền bạc, trang sức an toàn</li>
              <li>Chụp ảnh tài sản để bảo hiểm</li>
              <li>Không khoe khoang tài sản</li>
            </ul>
          </div>
        </div>

        <div class="safety-card">
          <div class="safety-icon">👨‍👩‍👧‍👦</div>
          <h3>Bảo Vệ Trẻ Em</h3>
          <div class="safety-content">
            <h4>🏫 An toàn trường học:</h4>
            <ul>
              <li>Dạy trẻ không nói chuyện với người lạ</li>
              <li>Đón trẻ đúng giờ</li>
              <li>Dạy trẻ số điện thoại khẩn cấp</li>
              <li>Kiểm tra môi trường xung quanh trường</li>
            </ul>
            
            <h4>🏠 An toàn tại nhà:</h4>
            <ul>
              <li>Không để trẻ ở nhà một mình</li>
              <li>Dạy trẻ cách gọi cứu hộ</li>
              <li>Giám sát trẻ khi sử dụng internet</li>
            </ul>
          </div>
        </div>

        <div class="safety-card">
          <div class="safety-icon">🚨</div>
          <h3>Xử Lý Tình Huống Khẩn Cấp</h3>
          <div class="safety-content">
            <h4>📞 Khi bị tấn công:</h4>
            <ul>
              <li>Gọi ngay 113 - Cảnh sát</li>
              <li>Bình tĩnh, không chống cự nếu đối phương có vũ khí</li>
              <li>Ghi nhớ đặc điểm kẻ tấn công</li>
              <li>Tìm nơi an toàn để ẩn nấp</li>
            </ul>
            
            <h4>🏥 Khi bị thương:</h4>
            <ul>
              <li>Gọi 115 - Cấp cứu</li>
              <li>Sơ cứu cơ bản nếu biết cách</li>
              <li>Không di chuyển nếu bị thương nặng</li>
            </ul>
          </div>
        </div>

        <div class="safety-card">
          <div class="safety-icon">📱</div>
          <h3>Công Nghệ An Toàn</h3>
          <div class="safety-content">
            <h4>📲 Ứng dụng an toàn:</h4>
            <ul>
              <li>Cài đặt ứng dụng báo động khẩn cấp</li>
              <li>Chia sẻ vị trí với người thân</li>
              <li>Lưu số điện thoại khẩn cấp</li>
              <li>Bật định vị GPS khi cần thiết</li>
            </ul>
            
            <h4>🔐 Bảo mật thông tin:</h4>
            <ul>
              <li>Không chia sẻ thông tin trên mạng xã hội</li>
              <li>Sử dụng mật khẩu mạnh</li>
              <li>Bật xác thực 2 yếu tố</li>
              <li>Kiểm tra quyền riêng tư định kỳ</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="emergency-tips">
        <h3>🚨 Số Điện Thoại Khẩn Cấp Cần Nhớ</h3>
        <div class="emergency-tips-grid">
          <div class="emergency-tip">
            <span class="tip-number">113</span>
            <span class="tip-label">Cảnh sát</span>
          </div>
          <div class="emergency-tip">
            <span class="tip-number">115</span>
            <span class="tip-label">Cấp cứu</span>
          </div>
          <div class="emergency-tip">
            <span class="tip-number">114</span>
            <span class="tip-label">Cứu hỏa</span>
          </div>
          <div class="emergency-tip">
            <span class="tip-number">111</span>
            <span class="tip-label">Tổng đài</span>
          </div>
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
  // Load wanted criminals from database
  async function loadWantedCriminals() {
    try {
      const response = await fetch('api/wanted.php');
      const data = await response.json();
      
      if (data.success) {
        const wantedGrid = document.getElementById('wanted-grid');
        const wantedCount = document.getElementById('wanted-count');
        
        // Update count
        wantedCount.textContent = data.stats?.active_wanted || '8,435';
        
        // Clear existing content
        wantedGrid.innerHTML = '';
        
        // Add criminal cards
        data.data.forEach(criminal => {
          const card = createCriminalCard(criminal);
          wantedGrid.appendChild(card);
        });
      }
    } catch (error) {
      console.error('Error loading wanted criminals:', error);
    }
  }
  
  function createCriminalCard(criminal) {
    const card = document.createElement('div');
    card.className = 'wanted-card';
    card.innerHTML = `
      <div class="wanted-avatar">
        <img src="${criminal.image_path || 'assets/images/police_avatar.png'}" alt="${criminal.name}">
      </div>
      <div class="wanted-info">
        <h3>${criminal.name}</h3>
        <p class="crime">${criminal.crime_type}</p>
      </div>
      <div class="wanted-details">
        <p><strong>Năm sinh:</strong> ${criminal.birth_year}</p>
        <p><strong>Nơi ĐKTT:</strong> ${criminal.address}</p>
        <p><strong>Họ tên bố/mẹ:</strong> ${criminal.parents}</p>
        <p><strong>Quyết định:</strong> ${criminal.decision_number}</p>
        <p><strong>Đơn vị ra QĐ:</strong> ${criminal.issuing_unit}</p>
      </div>
      <div class="wanted-actions">
        <button class="report-btn" onclick="reportCriminal('${criminal.name}', '${criminal.birth_year}', '${criminal.address}', '${criminal.parents}', '${criminal.crime_type}', '${criminal.decision_number}', '${criminal.issuing_unit}')">🚨 Báo tin</button>
        <button class="details" onclick="showCriminalDetail('${criminal.name}', '${criminal.birth_year}', '${criminal.address}', '${criminal.parents}', '${criminal.crime_type}', '${criminal.decision_number}', '${criminal.issuing_unit}')">📋 Chi tiết</button>
      </div>
    `;
    return card;
  }
  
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
  
  // Load data when page loads
  document.addEventListener('DOMContentLoaded', function() {
    loadWantedCriminals();
  });
  </script>
</main>

<?php include 'footer.php'; ?> 