<?php
session_start();
require_once '../config.php';
require_once '../admin_helper.php';

header('Content-Type: application/json');
requireAdmin();

$json = file_get_contents('php://input');
$data = json_decode($json, true);
$item_id = intval($data['item_id'] ?? 0);

if (!$item_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid item ID']);
    exit();
}

// Get image path to delete the file
$stmt = $conn->prepare("SELECT image_url FROM items WHERE id = ?");
$stmt->bind_param("i", $item_id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();

if (!$item) {
    echo json_encode(['success' => false, 'message' => 'Item not found']);
    exit();
}

// Remove from cart first (foreign key safety)
$conn->query("DELETE FROM cart WHERE item_id = $item_id");

// Delete item
$del = $conn->prepare("DELETE FROM items WHERE id = ?");
$del->bind_param("i", $item_id);

if ($del->execute()) {
    // Delete image file if it exists
    if (!empty($item['image_url'])) {
        $file_path = '../' . ltrim($item['image_url'], '/');
        if (file_exists($file_path)) @unlink($file_path);
    }
    echo json_encode(['success' => true, 'message' => 'Item deleted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to delete item']);
}

$conn->close();
?>
