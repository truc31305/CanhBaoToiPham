<?php
include 'header.php';
require_once 'models/Report.php';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $incident_type = trim($_POST['incident_type'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $time = trim($_POST['time'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    // Validation
    $errors = [];
    
    // Validate name
    if (empty($name)) {
        $errors[] = 'Họ và tên tội phạm không được để trống';
    } elseif (strlen($name) < 2) {
        $errors[] = 'Họ và tên tội phạm phải có ít nhất 2 ký tự';
    } elseif (!preg_match('/^[a-zA-ZÀ-ỹ\s]+$/', $name)) {
        $errors[] = 'Họ và tên tội phạm chỉ được chứa chữ cái và khoảng trắng';
    }
    
    // Validate phone
    if (empty($phone)) {
        $errors[] = 'Số điện thoại người báo cáo không được để trống';
    } elseif (!preg_match('/^[0-9]{10,11}$/', $phone)) {
        $errors[] = 'Số điện thoại người báo cáo phải có 10-11 chữ số';
    }
    
    // Validate email (nếu có)
    if (!empty($email)) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email người báo cáo không đúng định dạng';
        }
    }
    
    // Validate incident type
    if (empty($incident_type)) {
        $errors[] = 'Vui lòng chọn loại sự cố hoặc tội danh';
    }
    
    // Validate location
    if (empty($location)) {
        $errors[] = 'Địa điểm không được để trống';
    } elseif (strlen($location) < 5) {
        $errors[] = 'Địa điểm phải có ít nhất 5 ký tự';
    }
    
    // Validate date
    if (empty($date)) {
        $errors[] = 'Ngày xảy ra không được để trống';
    } else {
        $incident_date = DateTime::createFromFormat('Y-m-d', $date);
        $today = new DateTime();
        if (!$incident_date || $incident_date > $today) {
            $errors[] = 'Ngày xảy ra không hợp lệ (không được là tương lai)';
        }
    }
    
    // Validate time
    if (empty($time)) {
        $errors[] = 'Thời gian không được để trống';
    }
    
    // Validate description
    if (empty($description)) {
        $errors[] = 'Mô tả sự cố không được để trống';
    } elseif (strlen($description) < 10) {
        $errors[] = 'Mô tả sự cố phải có ít nhất 10 ký tự';
    }
    
    // Validate file upload
    if (!empty($_FILES['attachment']['name'])) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'video/mp4', 'video/avi'];
        $max_size = 10 * 1024 * 1024; // 10MB
        
        if (!in_array($_FILES['attachment']['type'], $allowed_types)) {
            $errors[] = 'File không đúng định dạng. Chỉ chấp nhận: JPG, PNG, GIF, MP4, AVI';
        }
        
        if ($_FILES['attachment']['size'] > $max_size) {
            $errors[] = 'File quá lớn. Kích thước tối đa: 10MB';
        }
    }
    
    if (empty($errors)) {
        $report = new Report();
        
        // Handle file upload
        $evidenceFile = null;
        if (!empty($_FILES['attachment']['name'])) {
            $target_dir = 'assets/report_uploads/';
            if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
            $file_name = date('YmdHis') . '_' . basename($_FILES['attachment']['name']);
            $target_file = $target_dir . $file_name;
            if (move_uploaded_file($_FILES['attachment']['tmp_name'], $target_file)) {
                $evidenceFile = $target_file;
            }
        }
        
        // Prepare data for database
        $data = [
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'incident_type' => $incident_type,
            'location' => $location,
            'description' => $description,
            'incident_date' => $date,
            'incident_time' => $time,
            'priority' => 'medium',
            'evidence_file' => $evidenceFile,
            'user_id' => null // Will be updated when user system is implemented
        ];
        
        // Also save to CSV for backward compatibility
        $row = [
            date('Y-m-d H:i:s'),
            htmlspecialchars($name),
            htmlspecialchars($phone),
            htmlspecialchars($email),
            htmlspecialchars($incident_type),
            htmlspecialchars($location),
            htmlspecialchars($date),
            htmlspecialchars($time),
            htmlspecialchars($description),
            htmlspecialchars($evidenceFile ?? '')
        ];
        $f = fopen('reports.csv', 'a');
        fputcsv($f, $row);
        fclose($f);
        
        // Save to database
        $dbSuccess = $report->create($data);
        if ($dbSuccess) {
            $success = true;
        } else {
            // If database fails, still show success since CSV was saved
            $success = true;
            // Log the database error for debugging
            error_log("Database save failed, but CSV was saved successfully");
        }
    } else {
        $error = implode('<br>', $errors);
    }
}
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&family=Open+Sans:wght@300;400;600;700&display=swap');

.report-hero {
  background: linear-gradient(135deg, #000000 0%, #1a1a1a 50%, #000000 100%);
  min-height: 300px;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
  margin-bottom: 60px;
}

.report-hero::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: url('assets/images/report_hero.png') center/cover;
  opacity: 0.3;
  z-index: 1;
}

.report-hero-content {
  position: relative;
  z-index: 2;
  text-align: center;
  color: #ffffff;
  max-width: 800px;
  padding: 0 24px;
}

.report-hero-content h1 {
  font-family: 'Playfair Display', serif;
  font-size: 3rem;
  font-weight: 900;
  margin-bottom: 16px;
  text-shadow: 0 4px 20px rgba(0,0,0,0.5);
  animation: slideInFromTop 1s ease-out;
  letter-spacing: -0.02em;
}

.report-hero-content p {
  font-family: 'Inter', sans-serif;
  font-size: 1.2rem;
  font-weight: 300;
  opacity: 0.9;
  line-height: 1.6;
  animation: slideInFromTop 1s ease-out 0.2s both;
  letter-spacing: 0.01em;
}

.report-container {
  max-width: 800px;
  margin: 0 auto;
  padding: 0 24px;
}

.report-container h2 {
  font-family: 'Playfair Display', serif;
  font-size: 2.5rem;
  font-weight: 700;
  color: #000000;
  text-align: center;
  margin-bottom: 16px;
  letter-spacing: -0.02em;
}

.report-container .subtitle {
  font-family: 'Inter', sans-serif;
  font-size: 1.1rem;
  color: #666666;
  text-align: center;
  margin-bottom: 40px;
  line-height: 1.6;
}

.success {
  background: #f0fff4;
  border: 1px solid #68d391;
  border-radius: 12px;
  padding: 24px;
  margin-bottom: 32px;
  color: #22543d;
  font-family: 'Inter', sans-serif;
  font-size: 1.1rem;
  text-align: center;
  line-height: 1.6;
}

.error {
  background: #fed7d7;
  border: 1px solid #fc8181;
  border-radius: 12px;
  padding: 24px;
  margin-bottom: 32px;
  color: #742a2a;
  font-family: 'Inter', sans-serif;
  font-size: 1.1rem;
  text-align: center;
  line-height: 1.6;
}

.report-form {
  background: #ffffff;
  border: 1px solid #e5e5e5;
  border-radius: 16px;
  padding: 40px;
  box-shadow: 0 8px 32px rgba(0,0,0,0.08);
  margin-bottom: 32px;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
  margin-bottom: 20px;
}

.form-group {
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  font-family: 'Inter', sans-serif;
  font-size: 1rem;
  font-weight: 600;
  color: #000000;
  margin-bottom: 8px;
}

.form-group .required {
  color: #e53e3e;
}

.form-group input,
.form-group select,
.form-group textarea {
  width: 100%;
  padding: 12px 16px;
  border: 1px solid #e5e5e5;
  border-radius: 8px;
  font-family: 'Inter', sans-serif;
  font-size: 1rem;
  background: #ffffff;
  transition: all 0.3s ease;
  box-sizing: border-box;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
  outline: none;
  border-color: #000000;
  box-shadow: 0 0 0 3px rgba(0,0,0,0.1);
}

.form-group textarea {
  min-height: 120px;
  resize: vertical;
}

.form-group small {
  font-family: 'Inter', sans-serif;
  font-size: 0.9rem;
  color: #666666;
  margin-top: 4px;
  display: block;
}

.submit-btn {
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
  width: 100%;
  margin-top: 20px;
}

.submit-btn:hover {
  background: #ffffff;
  color: #000000;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(0,0,0,0.15);
  border: 2px solid #000000;
}

.navigation-links {
  text-align: center;
  margin-top: 32px;
  padding-top: 24px;
  border-top: 1px solid #e5e5e5;
}

.navigation-links a {
  font-family: 'Inter', sans-serif;
  font-size: 1rem;
  color: #000000;
  text-decoration: none;
  font-weight: 500;
  margin: 0 8px;
  transition: color 0.3s ease;
}

.navigation-links a:hover {
  color: #666666;
  text-decoration: underline;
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
  .report-hero-content h1 {
    font-family: 'Roboto', sans-serif;
    font-size: 2.5rem;
  }
  
  .report-hero-content p {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.1rem;
  }
  
  .report-container h2 {
    font-family: 'Roboto', sans-serif;
    font-size: 2.2rem;
  }
  
  .report-container .subtitle {
    font-family: 'Open Sans', sans-serif;
    font-size: 1rem;
  }
}

@media (max-width: 768px) {
  .report-hero-content h1 {
    font-family: 'Open Sans', sans-serif;
    font-size: 2rem;
    font-weight: 700;
  }
  
  .report-hero-content p {
    font-family: 'Open Sans', sans-serif;
    font-size: 1rem;
    font-weight: 400;
  }
  
  .report-container h2 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.8rem;
    font-weight: 700;
  }
  
  .report-container .subtitle {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.95rem;
    font-weight: 400;
  }
  
  .form-row {
    grid-template-columns: 1fr;
    gap: 16px;
  }
  
  .report-form {
    padding: 32px 24px;
  }
  
  .form-group label {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.95rem;
    font-weight: 600;
  }
  
  .form-group input,
  .form-group select,
  .form-group textarea {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.95rem;
    font-weight: 400;
  }
  
  .success,
  .error {
    font-family: 'Open Sans', sans-serif;
    font-size: 1rem;
    font-weight: 400;
  }
  
  .submit-btn {
    font-family: 'Open Sans', sans-serif;
    font-size: 1rem;
    font-weight: 600;
  }
  
  .navigation-links a {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.95rem;
    font-weight: 500;
  }
}

@media (max-width: 480px) {
  .report-hero-content h1 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.8rem;
    font-weight: 700;
  }
  
  .report-hero-content p {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.95rem;
    font-weight: 400;
  }
  
  .report-container h2 {
    font-family: 'Open Sans', sans-serif;
    font-size: 1.6rem;
    font-weight: 700;
  }
  
  .report-container .subtitle {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.9rem;
    font-weight: 400;
  }
  
  .report-form {
    padding: 24px 20px;
  }
  
  .form-group label {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.9rem;
    font-weight: 600;
  }
  
  .form-group input,
  .form-group select,
  .form-group textarea {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.9rem;
    font-weight: 400;
    padding: 10px 14px;
  }
  
  .success,
  .error {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.95rem;
    font-weight: 400;
    padding: 20px;
  }
  
  .submit-btn {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.95rem;
    font-weight: 600;
    padding: 14px 24px;
  }
  
  .navigation-links a {
    font-family: 'Open Sans', sans-serif;
    font-size: 0.9rem;
    font-weight: 500;
  }
}
</style>

<main class="page-content">
  <section class="report-hero">
    <div class="report-hero-content">
      <h1>🚨 Báo Cáo Thông Tin Tội Phạm</h1>
      <p>Điền thông tin về tội phạm để báo cáo cho cơ quan chức năng</p>
    </div>
  </section>
  
  <div class="report-container">
    <?php if ($success): ?>
      <div class="success">
        ✅ Thông tin tội phạm đã được báo cáo thành công!<br>
        Cơ quan chức năng sẽ xem xét và xử lý sớm nhất có thể.
      </div>
    <?php elseif ($error): ?>
      <div class="error">
        ❌ <?php echo $error; ?>
      </div>
    <?php endif; ?>
    
    <!-- Action buttons -->
    <div style="text-align: center; margin-bottom: 32px;">
      <a href="reports_list.php" style="background: #ffffff; color: #000000; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-family: 'Inter', sans-serif; font-weight: 500; border: 2px solid #000000; margin-right: 16px; display: inline-block; transition: all 0.3s ease;">
        📋 Xem danh sách báo cáo
      </a>
      <a href="index.php" style="background: #f8f9fa; color: #666666; padding: 12px 24px; text-decoration: none; border-radius: 8px; font-family: 'Inter', sans-serif; font-weight: 500; border: 1px solid #e5e5e5; display: inline-block; transition: all 0.3s ease;">
        🏠 Về trang chủ
      </a>
    </div>
    
    <form method="post" enctype="multipart/form-data" class="report-form">
      <div class="form-group">
        <label>
          👤 Họ và tên tội phạm <span class="required">*</span>
        </label>
        <input type="text" name="name" required placeholder="Nhập họ và tên đầy đủ của tội phạm">
      </div>
      
      <div class="form-row">
        <div class="form-group">
          <label>
            📱 Số điện thoại người báo cáo <span class="required">*</span>
          </label>
          <input type="text" name="phone" required placeholder="VD: 0123456789">
        </div>
        <div class="form-group">
          <label>📧 Email người báo cáo (nếu có)</label>
          <input type="email" name="email" placeholder="email@example.com">
        </div>
      </div>
      
      <div class="form-group">
        <label>
          🚨 Loại sự cố hoặc loại tội phạm (tội danh) <span class="required">*</span>
        </label>
        <select name="incident_type" required>
          <option value="">Chọn loại sự cố hoặc tội danh</option>
          <optgroup label="🦹 Tội phạm về tài sản">
            <option value="Trộm cắp">🦹 Trộm cắp</option>
            <option value="Cướp giật">💥 Cướp giật</option>
            <option value="Cướp giật chiếm đoạt tài sản">💥 Cướp giật chiếm đoạt tài sản</option>
            <option value="Lừa đảo">🎭 Lừa đảo</option>
            <option value="Phá hoại tài sản">🔨 Phá hoại tài sản</option>
          </optgroup>
          <optgroup label="👊 Tội phạm về con người">
            <option value="Giết người">💀 Giết người</option>
            <option value="Hành hung">👊 Hành hung</option>
            <option value="Cố ý gây thương tích">🩸 Cố ý gây thương tích</option>
            <option value="Hiếp dâm">🚫 Hiếp dâm</option>
            <option value="Bắt cóc">🔗 Bắt cóc</option>
          </optgroup>
          <optgroup label="💊 Tội phạm về ma túy">
            <option value="Ma túy">💊 Ma túy</option>
            <option value="Buôn bán ma túy">💊 Buôn bán ma túy</option>
            <option value="Vận chuyển ma túy">💊 Vận chuyển ma túy</option>
            <option value="Tàng trữ ma túy">💊 Tàng trữ ma túy</option>
          </optgroup>
          <optgroup label="🚫 Tệ nạn xã hội">
            <option value="Cờ bạc">🎰 Cờ bạc</option>
            <option value="Mại dâm">🚫 Mại dâm</option>
            <option value="Tệ nạn xã hội">🚫 Tệ nạn xã hội</option>
          </optgroup>
          <optgroup label="🚨 Tội phạm khác">
            <option value="Khủng bố">💣 Khủng bố</option>
            <option value="Rửa tiền">💰 Rửa tiền</option>
            <option value="Tham nhũng">💸 Tham nhũng</option>
            <option value="Khác">❓ Khác</option>
          </optgroup>
        </select>
      </div>
      
      <div class="form-row">
        <div class="form-group">
          <label>
            📍 Địa điểm <span class="required">*</span>
          </label>
          <input type="text" name="location" required placeholder="Địa chỉ cụ thể">
        </div>
        <div class="form-group">
          <label>
            📅 Ngày xảy ra <span class="required">*</span>
          </label>
          <input type="date" name="date" required>
        </div>
      </div>
      
      <div class="form-group">
        <label>
          ⏰ Thời gian <span class="required">*</span>
        </label>
        <input type="time" name="time" required>
      </div>
      
      <div class="form-group">
        <label>
          📝 Mô tả sự cố <span class="required">*</span>
        </label>
        <textarea name="description" required placeholder="Mô tả chi tiết về sự cố, đối tượng, phương tiện, v.v..."></textarea>
      </div>
      
      <div class="form-group">
        <label>📎 Đính kèm hình ảnh/video (nếu có)</label>
        <input type="file" name="attachment" accept="image/*,video/*">
        <small>Hỗ trợ: JPG, PNG, MP4, AVI (tối đa 10MB)</small>
      </div>
      
      <button type="submit" class="submit-btn">
        🚀 Gửi báo cáo
      </button>
    </form>
    
    
  </div>
</main>
<?php include 'footer.php'; ?> 