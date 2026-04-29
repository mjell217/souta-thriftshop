<?php
session_start();
require_once '../config.php';
require_once '../admin_helper.php';

header('Content-Type: application/json');
requireAdmin();

$json = file_get_contents('php://input');
$data = json_decode($json, true);
$user_id = intval($data['user_id'] ?? 0);

if (!$user_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    exit();
}

// Prevent deleting self
if ($user_id === intval($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'You cannot delete your own account']);
    exit();
}

// Prevent deleting other admins
$check = $conn->prepare("SELECT is_admin FROM users WHERE id = ?");
$check->bind_param("i", $user_id);
$check->execute();
$u = $check->get_result()->fetch_assoc();

if (!$u) {
    echo json_encode(['success' => false, 'message' => 'User not found']);
    exit();
}
if ($u['is_admin']) {
    echo json_encode(['success' => false, 'message' => 'Cannot delete an admin account']);
    exit();
}

// Get all item image paths to delete files
$imgs = $conn->query("SELECT image_url FROM items WHERE user_id = $user_id");
$image_files = [];
while($row = $imgs->fetch_assoc()){
    if (!empty($row['image_url'])) $image_files[] = '../' . ltrim($row['image_url'], '/');
}

// Delete user's cart entries
$conn->query("DELETE FROM cart WHERE user_id = $user_id");

// Delete user's items from other users' carts
$conn->query("DELETE FROM cart WHERE item_id IN (SELECT id FROM items WHERE user_id = $user_id)");

// Delete user's items
$conn->query("DELETE FROM items WHERE user_id = $user_id");

// Delete transactions linked to user
if ($conn->query("SHOW TABLES LIKE 'transactions'")->num_rows > 0) {
    $conn->query("DELETE FROM transactions WHERE buyer_id = $user_id OR seller_id = $user_id");
}

// Delete user
$del = $conn->prepare("DELETE FROM users WHERE id = ? AND is_admin = 0");
$del->bind_param("i", $user_id);

if ($del->execute() && $del->affected_rows > 0) {
    // Clean up image files
    foreach ($image_files as $path) {
        if (file_exists($path)) @unlink($path);
    }
    echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to delete user']);
}

$conn->close();
?>
