<?php
require __DIR__ . '/../vendor/autoload.php';

$email = $_GET['email'] ?? 'student@acfi.edu.ph';
$password = $_GET['password'] ?? 'password123';

try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=academic_portal", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h1>🔍 Password Test for: $email</h1>";
    
    // Get student
    $stmt = $pdo->prepare("SELECT * FROM students WHERE email = ? OR student_number = ?");
    $stmt->execute([$email, $email]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$student) {
        echo "<h2 style='color:red'>❌ Student not found with email/ID: $email</h2>";
        exit;
    }
    
    echo "<h3>Student Found:</h3>";
    echo "<pre>";
    echo "ID: " . $student['id'] . "\n";
    echo "Name: " . $student['first_name'] . " " . $student['last_name'] . "\n";
    echo "Email: " . $student['email'] . "\n";
    echo "Student #: " . $student['student_number'] . "\n";
    echo "Password Hash: " . $student['password'] . "\n";
    echo "</pre>";
    
    // Test password
    $hash = $student['password'];
    $result = password_verify($password, $hash);
    
    echo "<h3>Password Test Results:</h3>";
    echo "<p>Trying password: <strong>'$password'</strong></p>";
    
    if ($result) {
        echo "<p style='color:green; font-size:18px;'>✅ PASSWORD MATCHES! The password is correct.</p>";
    } else {
        echo "<p style='color:red; font-size:18px;'>❌ PASSWORD DOES NOT MATCH!</p>";
        
        // Show hash info for debugging
        echo "<h4>Hash Information:</h4>";
        $info = password_get_info($hash);
        echo "<pre>";
        print_r($info);
        echo "</pre>";
        
        echo "<h4>Common Issues:</h4>";
        echo "<ul>";
        echo "<li>Make sure you're typing the password correctly (case sensitive)</li>";
        echo "<li>The hash might be from a different password</li>";
        echo "<li>The hash might be corrupted</li>";
        echo "</ul>";
        
        echo "<h4>Quick Fix - Reset Password:</h4>";
        $newHash = password_hash('password123', PASSWORD_DEFAULT);
        echo "<p>Run this SQL to reset the password to 'password123':</p>";
        echo "<code>UPDATE students SET password = '$newHash' WHERE email = '$email';</code>";
    }
    
} catch (PDOException $e) {
    echo "<h2 style='color:red'>Database Error: " . $e->getMessage() . "</h2>";
}
?>