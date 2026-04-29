<?php
session_start();
require_once 'config.php';
require_once 'admin_helper.php';

header('Content-Type: application/json');

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$user_id = $_SESSION['user_id'];
$title = trim($_POST['title'] ?? '');
$category_id = $_POST['category_id'] ?? null;
$description = trim($_POST['description'] ?? '');
$price = $_POST['price'] ?? 0;
$condition_status = $_POST['condition_status'] ?? 'Good';
$image_url = '';

// Validation
if (empty($title) || empty($description) || empty($price)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields']);
    exit();
}

if ($price < 0) {
    echo json_encode(['success' => false, 'message' => 'Price must be a positive number']);
    exit();
}

// Handle file upload
if (isset($_FILES['item_image']) && $_FILES['item_image']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['item_image'];
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $max_size = 5 * 1024 * 1024; // 5MB

    // Validate file type
    if (!in_array($file['type'], $allowed_types)) {
        echo json_encode(['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF, and WebP are allowed']);
        exit();
    }

    // Validate file size
    if ($file['size'] > $max_size) {
        echo json_encode(['success' => false, 'message' => 'File too large. Maximum size is 5MB']);
        exit();
    }

    // Create uploads directory if it doesn't exist
    $upload_dir = 'uploads/items/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'item_' . $user_id . '_' . time() . '_' . uniqid() . '.' . $extension;
    $filepath = $upload_dir . $filename;

    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        echo json_encode(['success' => false, 'message' => 'Failed to upload image']);
        exit();
    }

    $image_url = $filepath;
}

// If admin posts, auto-approve
$status = isAdmin() ? 'approved' : 'pending';
$approved_by = isAdmin() ? $user_id : null;
$approved_at = isAdmin() ? date('Y-m-d H:i:s') : null;

// Insert item
$stmt = $conn->prepare("INSERT INTO items (user_id, category_id, title, description, price, condition_status, image_url, status, approved_by, approved_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iissdsssis", $user_id, $category_id, $title, $description, $price, $condition_status, $image_url, $status, $approved_by, $approved_at);

if ($stmt->execute()) {
    if (isAdmin()) {
        echo json_encode([
            'success' => true,
            'message' => 'Item posted successfully!'
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'message' => 'Item submitted for approval! Admin will review it soon.'
        ]);
    }
} else {
    // Delete uploaded file if database insert fails
    if (!empty($image_url) && file_exists($image_url)) {
        unlink($image_url);
    }
    echo json_encode(['success' => false, 'message' => 'Failed to post item. Please try again.']);
}

$stmt->close();
$conn->close();
?>