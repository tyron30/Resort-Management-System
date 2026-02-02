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
    echo json_encode(['error' => 'Staff ID required']);
    exit();
}

$db = new Database();
$staff = $db->fetchOne("SELECT * FROM staff WHERE id = ?", [(int)$_GET['id']]);

if ($staff) {
    echo json_encode($staff);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Staff member not found']);
}
?>
