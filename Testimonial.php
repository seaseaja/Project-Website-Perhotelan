<?php
require_once __DIR__ . '/../database.php';

class Testimonial {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function getAllTestimonials() {
        $sql = "SELECT guest_name, role, rating, comment, published_at FROM testimonials ORDER BY published_at DESC";
        $result = $this->conn->query($sql);
        if (!$result) {
            throw new Exception("Query failed: " . $this->conn->error);
        }
        $testimonials = [];
        while ($row = $result->fetch_assoc()) {
            $testimonials[] = $row;
        }
        return $testimonials;
    }

    public function addTestimonial($guestName, $role, $rating, $comment) {
        $stmt = $this->conn->prepare("INSERT INTO testimonials (guest_name, role, rating, comment, published_at) VALUES (?, ?, ?, ?, NOW())");
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $this->conn->error);
        }
        $stmt->bind_param("ssis", $guestName, $role, $rating, $comment);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
}
?>
