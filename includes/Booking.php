<?php
require_once 'Database.php';

class Booking {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllBookings($limit = null, $offset = 0) {
        $sql = "SELECT b.*, g.first_name, g.last_name, g.email, r.room_number, r.type
                FROM bookings b
                JOIN guests g ON b.guest_id = g.id
                JOIN rooms r ON b.room_id = r.id
                ORDER BY b.created_at DESC";
        if ($limit) {
            $sql .= " LIMIT $limit OFFSET $offset";
        }
        return $this->db->fetchAll($sql);
    }

    public function getBookingById($id) {
        $sql = "SELECT b.*, g.first_name, g.last_name, g.email, g.phone, r.room_number, r.type, r.price_per_night
                FROM bookings b
                JOIN guests g ON b.guest_id = g.id
                JOIN rooms r ON b.room_id = r.id
                WHERE b.id = ?";
        return $this->db->fetchOne($sql, [$id]);
    }

    public function createBooking($data) {
        // Calculate total amount
        $room = $this->db->fetchOne("SELECT price_per_night FROM rooms WHERE id = ?", [$data['room_id']]);
        $checkIn = new DateTime($data['check_in_date']);
        $checkOut = new DateTime($data['check_out_date']);
        $nights = $checkOut->diff($checkIn)->days;
        $totalAmount = $room['price_per_night'] * $nights;

        return $this->db->insert(
            "INSERT INTO bookings (guest_id, room_id, check_in_date, check_out_date, status, total_amount) VALUES (?, ?, ?, ?, ?, ?)",
            [$data['guest_id'], $data['room_id'], $data['check_in_date'], $data['check_out_date'], $data['status'], $totalAmount]
        );
    }

    public function updateBooking($id, $data) {
        return $this->db->execute(
            "UPDATE bookings SET guest_id = ?, room_id = ?, check_in_date = ?, check_out_date = ?, status = ? WHERE id = ?",
            [$data['guest_id'], $data['room_id'], $data['check_in_date'], $data['check_out_date'], $data['status'], $id]
        );
    }

    public function updateBookingStatus($id, $status) {
        return $this->db->execute("UPDATE bookings SET status = ? WHERE id = ?", [$status, $id]);
    }

    public function deleteBooking($id) {
        return $this->db->execute("DELETE FROM bookings WHERE id = ?", [$id]);
    }

    public function getBookingsByDateRange($startDate, $endDate) {
        $sql = "SELECT b.*, g.first_name, g.last_name, r.room_number
                FROM bookings b
                JOIN guests g ON b.guest_id = g.id
                JOIN rooms r ON b.room_id = r.id
                WHERE b.check_in_date BETWEEN ? AND ?
                ORDER BY b.check_in_date";
        return $this->db->fetchAll($sql, [$startDate, $endDate]);
    }

    public function getTodaysBookings() {
        $today = date('Y-m-d');
        $sql = "SELECT COUNT(*) as count FROM bookings WHERE DATE(created_at) = ?";
        $result = $this->db->fetchOne($sql, [$today]);
        return $result['count'];
    }

    public function getMonthlyBookings() {
        $sql = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count
                FROM bookings
                WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
                GROUP BY DATE_FORMAT(created_at, '%Y-%m')
                ORDER BY month";
        return $this->db->fetchAll($sql);
    }

    public function getBookingStats() {
        $total = $this->db->count('bookings');
        $pending = $this->db->count('bookings', "status = 'Pending'");
        $confirmed = $this->db->count('bookings', "status = 'Confirmed'");
        $checkedIn = $this->db->count('bookings', "status = 'Checked-in'");
        $checkedOut = $this->db->count('bookings', "status = 'Checked-out'");

        return [
            'total' => $total,
            'pending' => $pending,
            'confirmed' => $confirmed,
            'checked_in' => $checkedIn,
            'checked_out' => $checkedOut
        ];
    }
}
?>
