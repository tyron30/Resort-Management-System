<?php
require_once 'Database.php';

class Payment {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllPayments($limit = null, $offset = 0) {
        $sql = "SELECT p.*, b.id as booking_id, g.first_name, g.last_name, r.room_number
                FROM payments p
                JOIN bookings b ON p.booking_id = b.id
                JOIN guests g ON b.guest_id = g.id
                JOIN rooms r ON b.room_id = r.id
                ORDER BY p.payment_date DESC";
        if ($limit) {
            $sql .= " LIMIT $limit OFFSET $offset";
        }
        return $this->db->fetchAll($sql);
    }

    public function getPaymentById($id) {
        $sql = "SELECT p.*, b.id as booking_id, g.first_name, g.last_name, r.room_number
                FROM payments p
                JOIN bookings b ON p.booking_id = b.id
                JOIN guests g ON b.guest_id = g.id
                JOIN rooms r ON b.room_id = r.id
                WHERE p.id = ?";
        return $this->db->fetchOne($sql, [$id]);
    }

    public function addPayment($data) {
        return $this->db->insert(
            "INSERT INTO payments (booking_id, amount, payment_method, payment_date, invoice_number) VALUES (?, ?, ?, ?, ?)",
            [$data['booking_id'], $data['amount'], $data['payment_method'], $data['payment_date'], $data['invoice_number']]
        );
    }

    public function updatePayment($id, $data) {
        return $this->db->execute(
            "UPDATE payments SET booking_id = ?, amount = ?, payment_method = ?, payment_date = ?, invoice_number = ? WHERE id = ?",
            [$data['booking_id'], $data['amount'], $data['payment_method'], $data['payment_date'], $data['invoice_number'], $id]
        );
    }

    public function deletePayment($id) {
        return $this->db->execute("DELETE FROM payments WHERE id = ?", [$id]);
    }

    public function getPaymentsByBooking($bookingId) {
        $sql = "SELECT * FROM payments WHERE booking_id = ? ORDER BY payment_date DESC";
        return $this->db->fetchAll($sql, [$bookingId]);
    }

    public function getTotalRevenue($startDate = null, $endDate = null) {
        $sql = "SELECT SUM(amount) as total FROM payments";
        $params = [];

        if ($startDate && $endDate) {
            $sql .= " WHERE payment_date BETWEEN ? AND ?";
            $params = [$startDate, $endDate];
        }

        $result = $this->db->fetchOne($sql, $params);
        return $result['total'] ?? 0;
    }

    public function getMonthlyRevenue() {
        $sql = "SELECT DATE_FORMAT(payment_date, '%Y-%m') as month, SUM(amount) as revenue
                FROM payments
                WHERE payment_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
                GROUP BY DATE_FORMAT(payment_date, '%Y-%m')
                ORDER BY month";
        return $this->db->fetchAll($sql);
    }

    public function generateInvoiceNumber() {
        $date = date('Ymd');
        $count = $this->db->count('payments', "DATE(created_at) = CURDATE()") + 1;
        return 'INV-' . $date . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
    }
}
?>
