<?php
require_once '../includes/config.php';
require_once '../includes/Database.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Guest ID required']);
    exit();
}

$db = new Database();
$guest = $db->fetchOne("SELECT * FROM guests WHERE id = ?", [(int)$_GET['id']]);

if ($guest) {
    echo json_encode($guest);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Guest not found']);
}
?>
