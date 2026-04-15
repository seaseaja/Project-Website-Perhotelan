<?php
require_once __DIR__ . '/../database.php';

class Ballroom {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function getAllBallrooms() {
        $sql = "SELECT * FROM ballrooms";
        $result = $this->conn->query($sql);
        if (!$result) {
            throw new Exception("Query failed: " . $this->conn->error);
        }
        $ballrooms = [];
        while ($row = $result->fetch_assoc()) {
            $row['amenities'] = json_decode($row['amenities'], true);
            $ballrooms[] = $row;
        }
        return $ballrooms;
    }
}
?>
