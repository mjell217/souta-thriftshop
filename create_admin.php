<?php
/**
 * Create Admin Account
 * Run this file ONCE to create the admin account: http://localhost/souta-thriftshop/create_admin.php
 */

require_once 'config.php';

$email = 'souta.co@admin.com';
$password = 'Waoydriverramanko!00';
$full_name = 'Admin';
$contact_number = '+63 000 000 0000';

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if admin already exists
$check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check_stmt->bind_param("s", $email);
$check_stmt->execute();
$result = $check_stmt->get_result();

if ($result->num_rows > 0) {
    // Update existing user to admin
    $stmt = $conn->prepare("UPDATE users SET password = ?, is_admin = 1, is_verified = 1 WHERE email = ?");
    $stmt->bind_param("ss", $hashed_password, $email);
    
    if ($stmt->execute()) {
        echo "<h2>✓ Admin Account Updated!</h2>";
        echo "<p>Email: <strong>souta.co@admin.com</strong></p>";
        echo "<p>Password: <strong>Waoydriverramanko!00</strong></p>";
        echo "<p><a href='login.php'>Click here to login</a></p>";
    } else {
        echo "<h2>✗ Error updating admin account</h2>";
        echo "<p>" . $conn->error . "</p>";
    }
} else {
    // Create new admin account
    $stmt = $conn->prepare("INSERT INTO users (email, password, full_name, contact_number, is_verified, is_admin) VALUES (?, ?, ?, ?, 1, 1)");
    $stmt->bind_param("ssss", $email, $hashed_password, $full_name, $contact_number);
    
    if ($stmt->execute()) {
        echo "<h2>✓ Admin Account Created Successfully!</h2>";
        echo "<p>Email: <strong>souta.co@admin.com</strong></p>";
        echo "<p>Password: <strong>Waoydriverramanko!00</strong></p>";
        echo "<p><a href='login.php'>Click here to login</a></p>";
        echo "<hr>";
        echo "<p style='color: red;'><strong>IMPORTANT:</strong> Delete this file (create_admin.php) after creating the admin account for security!</p>";
    } else {
        echo "<h2>✗ Error creating admin account</h2>";
        echo "<p>" . $conn->error . "</p>";
    }
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Admin - Souta.co</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f7fa;
        }
        h2 { color: #667eea; }
        p { line-height: 1.6; }
        a { 
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a:hover { background: #5568d3; }
    </style>
</head>
</html>