<?php
session_start();
require_once 'classes/AddFavorite.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$userId = $_SESSION['user_id'];
$type = $_POST['type'] ?? '';
$itemId = $_POST['item_id'] ?? '';

if (empty($type) || empty($itemId)) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing parameters']);
    exit;
}

try {
    $addFavorite = new AddFavorite($userId);
    $status = $addFavorite->toggleFavorite($type, $itemId);
    echo json_encode(['status' => $status]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
