<?php
// Bật hiển thị lỗi
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔍 Debug Information</h2>";

// Kiểm tra PHP version
echo "<h3>PHP Version:</h3>";
echo "PHP Version: " . phpversion() . "<br>";

// Kiểm tra extensions
echo "<h3>Required Extensions:</h3>";
$required_extensions = ['pdo', 'pdo_mysql', 'json'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ $ext: Loaded<br>";
    } else {
        echo "❌ $ext: Not loaded<br>";
    }
}

// Kiểm tra file permissions
echo "<h3>File Permissions:</h3>";
$files_to_check = [
    'config/database.php',
    'models/Report.php',
    'models/WantedCriminal.php',
    'api/reports.php',
    'api/wanted.php'
];

foreach ($files_to_check as $file) {
    if (file_exists($file)) {
        echo "✅ $file: Exists<br>";
    } else {
        echo "❌ $file: Missing<br>";
    }
}

// Kiểm tra thư mục upload
echo "<h3>Upload Directories:</h3>";
$upload_dirs = [
    'assets/report_uploads',
    'assets/wanted_uploads'
];

foreach ($upload_dirs as $dir) {
    if (is_dir($dir)) {
        echo "✅ $dir: Exists<br>";
        if (is_writable($dir)) {
            echo "✅ $dir: Writable<br>";
        } else {
            echo "❌ $dir: Not writable<br>";
        }
    } else {
        echo "❌ $dir: Missing<br>";
    }
}

// Kiểm tra database connection
echo "<h3>Database Connection Test:</h3>";
try {
    if (file_exists('config/database.php')) {
        require_once 'config/database.php';
        echo "✅ Database config loaded<br>";
        
        // Test connection
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "✅ Database connection successful<br>";
        
        // Test query
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_schema = '" . DB_NAME . "'");
        $result = $stmt->fetch();
        echo "✅ Database tables count: " . $result['count'] . "<br>";
        
    } else {
        echo "❌ Database config file not found<br>";
    }
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

// Kiểm tra models
echo "<h3>Model Loading Test:</h3>";
try {
    if (file_exists('models/Report.php')) {
        require_once 'models/Report.php';
        $report = new Report();
        echo "✅ Report model loaded successfully<br>";
    } else {
        echo "❌ Report model file not found<br>";
    }
    
    if (file_exists('models/WantedCriminal.php')) {
        require_once 'models/WantedCriminal.php';
        $wanted = new WantedCriminal();
        echo "✅ WantedCriminal model loaded successfully<br>";
    } else {
        echo "❌ WantedCriminal model file not found<br>";
    }
} catch (Exception $e) {
    echo "❌ Model error: " . $e->getMessage() . "<br>";
}

// Kiểm tra .htaccess
echo "<h3>.htaccess Test:</h3>";
if (file_exists('.htaccess')) {
    echo "✅ .htaccess file exists<br>";
    $htaccess_content = file_get_contents('.htaccess');
    if (strpos($htaccess_content, 'php_value') !== false) {
        echo "⚠️ .htaccess contains php_value directives (may cause issues)<br>";
    }
} else {
    echo "❌ .htaccess file not found<br>";
}

echo "<h3>Server Information:</h3>";
echo "Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Script Name: " . $_SERVER['SCRIPT_NAME'] . "<br>";

echo "<h3>PHP Configuration:</h3>";
echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "<br>";
echo "post_max_size: " . ini_get('post_max_size') . "<br>";
echo "max_execution_time: " . ini_get('max_execution_time') . "<br>";
echo "memory_limit: " . ini_get('memory_limit') . "<br>";
?> 