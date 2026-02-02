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
    echo json_encode(['error' => 'Payment ID required']);
    exit();
}

$db = new Database();
$payment = $db->fetchOne("SELECT * FROM payments WHERE id = ?", [(int)$_GET['id']]);

if ($payment) {
    echo json_encode($payment);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Payment not found']);
}
?>
