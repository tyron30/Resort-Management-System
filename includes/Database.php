<?php
require_once 'config.php';

class Database {
    private $conn;

    public function __construct() {
        $this->conn = getDBConnection();
    }

    // Generic query method
    public function query($sql, $params = []) {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    // Get single row
    public function fetchOne($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get multiple rows
    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Insert and return last insert id
    public function insert($sql, $params = []) {
        $this->query($sql, $params);
        return $this->conn->lastInsertId();
    }

    // Update/Delete
    public function execute($sql, $params = []) {
        return $this->query($sql, $params)->rowCount();
    }

    // Get total count
    public function count($table, $where = '', $params = []) {
        $sql = "SELECT COUNT(*) as count FROM $table";
        if ($where) {
            $sql .= " WHERE $where";
        }
        $result = $this->fetchOne($sql, $params);
        return $result['count'];
    }
}
?>
