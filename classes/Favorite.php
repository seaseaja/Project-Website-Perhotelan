<?php
require_once __DIR__ . '/../database.php';

class Favorite {
    private $conn;
    private $userId;

    public function __construct($userId) {
        $this->conn = Database::getInstance()->getConnection();
        $this->userId = $userId;
    }

    public function toggleFavorite($itemId, $itemType) {
        $validTypes = ['room', 'ballroom', 'dining'];
        if (!in_array($itemType, $validTypes)) {
            throw new Exception("Invalid item type");
        }

        // Check if already favorited
        $checkSql = "SELECT * FROM favorites WHERE user_id = ? AND item_id = ? AND item_type = ?";
        $stmt = $this->conn->prepare($checkSql);
        $stmt->bind_param("iii", $this->userId, $itemId, $itemType);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // Remove from favorites
            $deleteSql = "DELETE FROM favorites WHERE user_id = ? AND item_id = ? AND item_type = ?";
            $stmt = $this->conn->prepare($deleteSql);
            $stmt->bind_param("iii", $this->userId, $itemId, $itemType);
        } else {
            // Add to favorites
            $insertSql = "INSERT INTO favorites (user_id, item_id, item_type) VALUES (?, ?, ?)";
            $stmt = $this->conn->prepare($insertSql);
            $stmt->bind_param("iii", $this->userId, $itemId, $itemType);
        }

        return $stmt->execute();
    }

    public function getUserFavorites() {
        $sql = "SELECT item_id, item_type FROM favorites WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $this->userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $favorites = [];
        while ($row = $result->fetch_assoc()) {
            $favorites[] = $row;
        }
        $stmt->close();
        return $favorites;
    }
}
?>
