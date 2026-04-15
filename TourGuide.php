<?php
require_once __DIR__ . '/../database.php';

class TourGuide {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function getAllAttractions() {
        $sql = "SELECT id, name, description, latitude, longitude, image_url FROM tourist_attractions";
        $result = $this->conn->query($sql);
        if (!$result) {
            throw new Exception("Query failed: " . $this->conn->error);
        }
        $attractions = [];
        while ($row = $result->fetch_assoc()) {
            $attractions[] = $row;
        }
        return $attractions;
    }
}
?>
