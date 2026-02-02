<?php
require_once 'Database.php';

class Room {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllRooms($limit = null, $offset = 0) {
        $sql = "SELECT * FROM rooms ORDER BY room_number";
        if ($limit) {
            $sql .= " LIMIT $limit OFFSET $offset";
        }
        return $this->db->fetchAll($sql);
    }

    public function getRoomById($id) {
        return $this->db->fetchOne("SELECT * FROM rooms WHERE id = ?", [$id]);
    }

    public function addRoom($data) {
        return $this->db->insert(
            "INSERT INTO rooms (room_number, type, status, price_per_night, description) VALUES (?, ?, ?, ?, ?)",
            [$data['room_number'], $data['type'], $data['status'], $data['price_per_night'], $data['description']]
        );
    }

    public function updateRoom($id, $data) {
        return $this->db->execute(
            "UPDATE rooms SET room_number = ?, type = ?, status = ?, price_per_night = ?, description = ? WHERE id = ?",
            [$data['room_number'], $data['type'], $data['status'], $data['price_per_night'], $data['description'], $id]
        );
    }

    public function deleteRoom($id) {
        return $this->db->execute("DELETE FROM rooms WHERE id = ?", [$id]);
    }

    public function getAvailableRooms($checkIn, $checkOut) {
        $sql = "SELECT r.* FROM rooms r
                WHERE r.status = 'Available'
                AND r.id NOT IN (
                    SELECT b.room_id FROM bookings b
                    WHERE b.status IN ('Confirmed', 'Checked-in')
                    AND ((b.check_in_date <= ? AND b.check_out_date > ?) OR (b.check_in_date < ? AND b.check_out_date >= ?))
                )";
        return $this->db->fetchAll($sql, [$checkOut, $checkIn, $checkOut, $checkIn]);
    }

    public function getRoomStats() {
        $total = $this->db->count('rooms');
        $available = $this->db->count('rooms', "status = 'Available'");
        $occupied = $this->db->count('rooms', "status = 'Occupied'");
        $maintenance = $this->db->count('rooms', "status = 'Maintenance'");

        return [
            'total' => $total,
            'available' => $available,
            'occupied' => $occupied,
            'maintenance' => $maintenance
        ];
    }
}
?>
