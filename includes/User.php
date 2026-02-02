<?php
require_once 'Database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function authenticate($username, $password) {
        $user = $this->db->fetchOne("SELECT * FROM users WHERE username = ?", [$username]);

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }

    public function getUserById($id) {
        return $this->db->fetchOne("SELECT id, username, role, created_at FROM users WHERE id = ?", [$id]);
    }

    public function createUser($data) {
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->db->insert(
            "INSERT INTO users (username, password, role) VALUES (?, ?, ?)",
            [$data['username'], $hashedPassword, $data['role']]
        );
    }

    public function updateUser($id, $data) {
        $params = [$data['username'], $data['role'], $id];
        $sql = "UPDATE users SET username = ?, role = ? WHERE id = ?";

        if (!empty($data['password'])) {
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            $sql = "UPDATE users SET username = ?, password = ?, role = ? WHERE id = ?";
            $params = [$data['username'], $hashedPassword, $data['role'], $id];
        }

        return $this->db->execute($sql, $params);
    }

    public function deleteUser($id) {
        return $this->db->execute("DELETE FROM users WHERE id = ?", [$id]);
    }

    public function getAllUsers() {
        return $this->db->fetchAll("SELECT id, username, role, created_at FROM users ORDER BY created_at DESC");
    }

    public function usernameExists($username, $excludeId = null) {
        $sql = "SELECT COUNT(*) as count FROM users WHERE username = ?";
        $params = [$username];

        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }

        $result = $this->db->fetchOne($sql, $params);
        return $result['count'] > 0;
    }
}
?>
