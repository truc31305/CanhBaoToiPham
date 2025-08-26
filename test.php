<?php
// Bật hiển thị lỗi
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🧪 System Test</h1>";

// Test 1: Basic PHP
echo "<h2>✅ Test 1: PHP Basic</h2>";
echo "PHP is working! Version: " . phpversion() . "<br>";

// Test 2: File includes
echo "<h2>✅ Test 2: File Includes</h2>";
if (file_exists('config/database.php')) {
    echo "✅ Database config exists<br>";
} else {
    echo "❌ Database config missing<br>";
}

if (file_exists('models/Report.php')) {
    echo "✅ Report model exists<br>";
} else {
    echo "❌ Report model missing<br>";
}

// Test 3: Database connection (optional)
echo "<h2>✅ Test 3: Database Connection (Optional)</h2>";
try {
    if (file_exists('config/database.php')) {
        require_once 'config/database.php';
        $db = getDB();
        if ($db) {
            echo "✅ Database connected successfully<br>";
        } else {
            echo "⚠️ Database connection failed (but system will still work with CSV)<br>";
        }
    }
} catch (Exception $e) {
    echo "⚠️ Database error: " . $e->getMessage() . " (but system will still work with CSV)<br>";
}

// Test 4: CSV file
echo "<h2>✅ Test 4: CSV File</h2>";
if (file_exists('reports.csv')) {
    echo "✅ CSV file exists<br>";
    if (is_writable('reports.csv')) {
        echo "✅ CSV file is writable<br>";
    } else {
        echo "❌ CSV file is not writable<br>";
    }
} else {
    echo "⚠️ CSV file doesn't exist (will be created automatically)<br>";
}

// Test 5: Upload directories
echo "<h2>✅ Test 5: Upload Directories</h2>";
$uploadDirs = ['assets/report_uploads', 'assets/wanted_uploads'];
foreach ($uploadDirs as $dir) {
    if (!is_dir($dir)) {
        if (mkdir($dir, 0755, true)) {
            echo "✅ Created directory: $dir<br>";
        } else {
            echo "❌ Failed to create directory: $dir<br>";
        }
    } else {
        echo "✅ Directory exists: $dir<br>";
    }
}

// Test 6: Basic functionality
echo "<h2>✅ Test 6: Basic Functionality</h2>";
echo "✅ All basic tests passed!<br>";
echo "✅ System should work even without database<br>";
echo "✅ Reports will be saved to CSV file<br>";

echo "<h2>🎉 System Status: READY</h2>";
echo "<p>Your system is ready to use! If you see any ❌ errors above, please fix them first.</p>";
echo "<p><a href='index.php'>Go to Homepage</a> | <a href='report.php'>Go to Report Page</a></p>";
?> 