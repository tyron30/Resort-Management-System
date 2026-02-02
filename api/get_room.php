<?php
require_once '../includes/config.php';
require_once '../includes/Database.php';
require_once '../includes/Room.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Room ID required']);
    exit();
}

$roomModel = new Room();
$room = $roomModel->getRoomById((int)$_GET['id']);

if ($room) {
    echo json_encode($room);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Room not found']);
}
?>
