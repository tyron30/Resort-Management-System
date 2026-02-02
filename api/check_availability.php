<?php
require_once '../includes/config.php';
require_once '../includes/Database.php';

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

if (!isset($_GET['room_id']) || !isset($_GET['check_in']) || !isset($_GET['check_out'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Room ID, check-in and check-out dates required']);
    exit();
}

$db = new Database();

// Check if room is available for the given dates
$roomId = (int)$_GET['room_id'];
$checkIn = $_GET['check_in'];
$checkOut = $_GET['check_out'];

$conflictingBookings = $db->fetchAll("
    SELECT id FROM bookings
    WHERE room_id = ?
    AND status IN ('Confirmed', 'Checked-in')
    AND (
        (check_in_date <= ? AND check_out_date > ?) OR
        (check_in_date < ? AND check_out_date >= ?) OR
        (check_in_date >= ? AND check_out_date <= ?)
    )
", [$roomId, $checkIn, $checkOut, $checkOut, $checkIn, $checkIn, $checkOut]);

$available = count($conflictingBookings) === 0;

echo json_encode(['available' => $available]);
?>
