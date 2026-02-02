<?php
require_once 'Database.php';

class Staff {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllStaff($limit = null, $offset = 0) {
        $sql = "SELECT * FROM staff ORDER BY created_at DESC";
        if ($limit) {
            $sql .= " LIMIT $limit OFFSET $offset";
        }
        return $this->db->fetchAll($sql);
    }

    public function getStaffById($id) {
        return $this->db->fetchOne("SELECT * FROM staff WHERE id = ?", [$id]);
    }

    public function addStaff($data) {
        return $this->db->insert(
            "INSERT INTO staff (first_name, last_name, email, phone, role, shift_schedule) VALUES (?, ?, ?, ?, ?, ?)",
            [$data['first_name'], $data['last_name'], $data['email'], $data['phone'], $data['role'], $data['shift_schedule']]
        );
    }

    public function updateStaff($id, $data) {
        return $this->db->execute(
            "UPDATE staff SET first_name = ?, last_name = ?, email = ?, phone = ?, role = ?, shift_schedule = ? WHERE id = ?",
            [$data['first_name'], $data['last_name'], $data['email'], $data['phone'], $data['role'], $data['shift_schedule'], $id]
        );
    }

    public function deleteStaff($id) {
        return $this->db->execute("DELETE FROM staff WHERE id = ?", [$id]);
    }

    public function searchStaff($query) {
        $sql = "SELECT * FROM staff WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ? ORDER BY first_name";
        $searchTerm = "%$query%";
        return $this->db->fetchAll($sql, [$searchTerm, $searchTerm, $searchTerm]);
    }

    public function getStaffByRole($role) {
        return $this->db->fetchAll("SELECT * FROM staff WHERE role = ? ORDER BY first_name", [$role]);
    }

    public function getTotalStaff() {
        return $this->db->count('staff');
    }

    public function getStaffStats() {
        $receptionists = $this->db->count('staff', "role = 'Receptionist'");
        $housekeeping = $this->db->count('staff', "role = 'Housekeeping'");
        $managers = $this->db->count('staff', "role = 'Manager'");

        return [
            'receptionists' => $receptionists,
            'housekeeping' => $housekeeping,
            'managers' => $managers,
            'total' => $receptionists + $housekeeping + $managers
        ];
    }
}
?>
