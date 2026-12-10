<?php
require_once __DIR__ . '/../database.php';

class DiningOption {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function getAllDiningOptions() {
        $sql = "SELECT id, nama, kategori, harga, deskripsi, gambar FROM dining_options";
        $result = $this->conn->query($sql);
        if (!$result) {
            throw new Exception("Query failed: " . $this->conn->error);
        }
        $diningOptions = [];
        while ($row = $result->fetch_assoc()) {
            $diningOptions[] = $row;
        }
        return $diningOptions;
    }
}
?>
