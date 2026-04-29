<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Admin credentials
$admin_email    = 'souta.co@admin.com';
$admin_password = 'Waoydriverramanko!00';
$admin_name     = 'Admin';
$admin_contact  = '+63 000 000 0000';

if (empty($email) || empty($password)) {
    $_SESSION['login_error'] = 'All fields are required.';
    header('Location: login.php');
    exit();
}

// ── ENSURE ADMIN EXISTS — only create/fix if not yet in DB ──────────────────
$check = $conn->prepare("SELECT id FROM users WHERE email = ? AND is_admin = 1");
$check->bind_param("s", $admin_email);
$check->execute();
$admin_exists = $check->get_result()->num_rows > 0;
$check->close();

if (!$admin_exists) {
    // Only hash and insert ONCE — never overwrite an existing valid hash
    $hashed     = password_hash($admin_password, PASSWORD_DEFAULT);
    $verified   = 1;
    $admin_flag = 1;
    $create = $conn->prepare("INSERT INTO users (email, password, full_name, contact_number, is_verified, is_admin) VALUES (?, ?, ?, ?, ?, ?)");
    $create->bind_param("ssssii", $admin_email, $hashed, $admin_name, $admin_contact, $verified, $admin_flag);
    $create->execute();
    $create->close();
}
// ─────────────────────────────────────────────────────────────────────────────

// Fetch user by email
$stmt = $conn->prepare("SELECT id, email, password, full_name, is_admin FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['login_error'] = 'Invalid email or password.';
    header('Location: login.php');
    exit();
}

$user = $result->fetch_assoc();
$stmt->close();

// Verify password against stored hash — no re-hashing here
if (!password_verify($password, $user['password'])) {
    $_SESSION['login_error'] = 'Invalid email or password.';
    header('Location: login.php');
    exit();
}

if ($user['is_admin'] != 1) {
    $_SESSION['login_error'] = 'Access denied. Admin only.';
    header('Location: login.php');
    exit();
}

// Success
$_SESSION['user_id']    = $user['id'];
$_SESSION['user_email'] = $user['email'];
$_SESSION['user_name']  = $user['full_name'];
$_SESSION['is_admin']   = $user['is_admin'];

$conn->close();
header('Location: admin/dashboard.php');
exit();
?>