<?php
require_once __DIR__ . '/../database.php';

class Room {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function getAllRooms() {
        $sql = "SELECT id, name, description, price_per_night, size_sqm, max_guests, amenities, image FROM rooms";
        $result = $this->conn->query($sql);
        if (!$result) {
            throw new Exception("Query failed: " . $this->conn->error);
        }
        $rooms = [];
        while ($row = $result->fetch_assoc()) {
            $row['amenities'] = json_decode($row['amenities'], true);
            $rooms[] = $row;
        }
        return $rooms;
    }
}
?>
