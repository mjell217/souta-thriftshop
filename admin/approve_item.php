<?php
session_start();
require_once '../config.php';
require_once '../admin_helper.php';

header('Content-Type: application/json');

requireAdmin();

$json = file_get_contents('php://input');
$data = json_decode($json, true);

$item_id = $data['item_id'] ?? 0;
$action = $data['action'] ?? '';
$reason = $data['reason'] ?? '';

if (empty($item_id) || empty($action)) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$admin_id = $_SESSION['user_id'];

if ($action === 'approve') {
    $stmt = $conn->prepare("UPDATE items SET status = 'approved', approved_by = ?, approved_at = NOW() WHERE id = ?");
    $stmt->bind_param("ii", $admin_id, $item_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Item approved successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to approve item']);
    }
} elseif ($action === 'reject') {
    $stmt = $conn->prepare("UPDATE items SET status = 'rejected', rejection_reason = ? WHERE id = ?");
    $stmt->bind_param("si", $reason, $item_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Item rejected']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to reject item']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

$stmt->close();
$conn->close();
?>