<?php
require_once 'config/database.php';

echo "🔍 Đang kiểm tra kết nối database...<br>";

// Test kết nối database
$db = getDB();
if (!$db) {
    die("❌ LỖI: Không thể kết nối database! Kiểm tra lại cấu hình.");
}

echo "✅ Kết nối database thành công!<br>";

// Test truy vấn bảng crime_reports
try {
    $sql = "SELECT COUNT(*) as total FROM crime_reports";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    $result = $stmt->fetch();
    
    echo "✅ Bảng crime_reports tồn tại và có " . $result['total'] . " báo cáo<br>";
    
} catch (Exception $e) {
    die("❌ LỖI: " . $e->getMessage());
}

// Test thêm dữ liệu mẫu
try {
    $sql = "INSERT INTO crime_reports (name, phone, email, incident_type, location, incident_date, incident_time, description, priority) 
            VALUES (:name, :phone, :email, :incident_type, :location, :incident_date, :incident_time, :description, :priority)";
    
    $stmt = $db->prepare($sql);
    $success = $stmt->execute([
        'name' => 'Test User',
        'phone' => '0123456789',
        'email' => 'test@example.com',
        'incident_type' => 'Test',
        'location' => 'Test Location',
        'incident_date' => date('Y-m-d'),
        'incident_time' => date('H:i:s'),
        'description' => 'Test report',
        'priority' => 'medium'
    ]);
    
    if ($success) {
        echo "✅ Thêm dữ liệu test thành công!<br>";
        
        // Xóa dữ liệu test
        $db->exec("DELETE FROM crime_reports WHERE name = 'Test User'");
        echo "✅ Đã xóa dữ liệu test<br>";
    } else {
        die("❌ LỖI: Không thể thêm dữ liệu test!");
    }
    
} catch (Exception $e) {
    die("❌ LỖI: " . $e->getMessage());
}

echo "<br>🎉 TẤT CẢ KIỂM TRA THÀNH CÔNG! Database đã sẵn sàng sử dụng.";
?> 