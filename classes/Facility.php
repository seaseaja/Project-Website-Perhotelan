<?php
require_once __DIR__ . '/../database.php';

class Facility {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function getFacilitiesByType() {
        $sql = "SELECT nama, gambar, jenis FROM fasilitas_hotel ORDER BY jenis, nama";
        $result = $this->conn->query($sql);
        if (!$result) {
            throw new Exception("Query failed: " . $this->conn->error);
        }
        $internalFacilities = [];
        $externalFacilities = [];
        while ($row = $result->fetch_assoc()) {
            if (strtolower($row['jenis']) === 'internal') {
                $internalFacilities[] = $row;
            } elseif (strtolower($row['jenis']) === 'external') {
                $externalFacilities[] = $row;
            }
        }
        return ['internal' => $internalFacilities, 'external' => $externalFacilities];
    }
}
?>
