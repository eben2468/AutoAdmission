<?php
// Database verification script
require_once '../config/db.php';

echo "<h2>AutoAdmission Database Verification</h2>";

// Check connection
if ($conn) {
    echo "<p style='color: green;'>✓ Database connection successful!</p>";
} else {
    echo "<p style='color: red;'>✗ Database connection failed!</p>";
    exit();
}

// Check if tables exist
echo "<h3>Table Check:</h3>";

$tables = ['admins', 'students'];
foreach ($tables as $table) {
    $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($result) > 0) {
        echo "<p style='color: green;'>✓ Table '$table' exists</p>";
        
        // Count records
        $count_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM $table");
        $count = mysqli_fetch_assoc($count_result)['count'];
        echo "<p>  → Contains $count record(s)</p>";
    } else {
        echo "<p style='color: red;'>✗ Table '$table' does NOT exist</p>";
    }
}

// Check admin credentials
echo "<h3>Admin Check:</h3>";
$admin_query = "SELECT id, username, password FROM admins LIMIT 1";
$admin_result = mysqli_query($conn, $admin_query);

if ($admin_result && mysqli_num_rows($admin_result) > 0) {
    $admin = mysqli_fetch_assoc($admin_result);
    echo "<p style='color: green;'>✓ Admin user found</p>";
    echo "<p>Username: <strong>" . htmlspecialchars($admin['username']) . "</strong></p>";
    echo "<p>Password Hash: " . $admin['password'] . "</p>";
    echo "<p>Expected Hash (12345): " . MD5('12345') . "</p>";
    
    if ($admin['password'] === MD5('12345')) {
        echo "<p style='color: green;'>✓ Password hash matches!</p>";
    } else {
        echo "<p style='color: orange;'>⚠ Password hash does NOT match. Please update.</p>";
    }
} else {
    echo "<p style='color: red;'>✗ No admin user found in database</p>";
    echo "<p>Run this SQL to create admin:</p>";
    echo "<pre>INSERT INTO admins (username, password) VALUES ('admin', '" . MD5('12345') . "');</pre>";
}

// Check students
echo "<h3>Students Check:</h3>";
$students_query = "SELECT COUNT(*) as count FROM students";
$students_result = mysqli_query($conn, $students_query);
$students_count = mysqli_fetch_assoc($students_result)['count'];

echo "<p>Total students: <strong>$students_count</strong></p>";

if ($students_count == 0) {
    echo "<p style='color: orange;'>⚠ No students found. You can add sample data or create new students.</p>";
}

// Check Dompdf
echo "<h3>Dompdf Check:</h3>";
$dompdf_path = __DIR__ . '/../pdf/dompdf/autoload.inc.php';
if (file_exists($dompdf_path)) {
    echo "<p style='color: green;'>✓ Dompdf autoload file exists</p>";
    
    try {
        require_once $dompdf_path;
        echo "<p style='color: green;'>✓ Dompdf autoload file loaded successfully</p>";
        
        if (class_exists('Dompdf\Dompdf')) {
            echo "<p style='color: green;'>✓ Dompdf class is available</p>";
        } else {
            echo "<p style='color: orange;'>⚠ Dompdf class not found</p>";
        }
    } catch (Exception $e) {
        echo "<p style='color: red;'>✗ Error loading Dompdf: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Dompdf autoload file NOT found at: $dompdf_path</p>";
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<ul>";
echo "<li><a href='login.php'>Go to Login Page</a></li>";
echo "<li><a href='students.php'>Go to Students Page</a> (requires login)</li>";
echo "</ul>";
?>
