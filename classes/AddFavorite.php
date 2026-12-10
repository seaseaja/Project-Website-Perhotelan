<?php
require_once __DIR__ . '/../database.php';

class AddFavorite {
    private $conn;
    private $userId;
    private $tableMap = [
        'room' => ['table' => 'favorite_rooms', 'column' => 'room_id'],
    ];

    public function __construct($userId) {
        $this->conn = Database::getInstance()->getConnection();
        $this->userId = $userId;
    }

    public function toggleFavorite($type, $itemId) {
        if (!array_key_exists($type, $this->tableMap)) {
            throw new Exception("Invalid type");
        }

        $table = $this->tableMap[$type]['table'];
        $column = $this->tableMap[$type]['column'];

        // Check if already favorited
        $checkStmt = $this->conn->prepare("SELECT id FROM $table WHERE user_id = ? AND $column = ?");
        if (!$checkStmt) {
            throw new Exception("Prepare failed");
        }
        $checkStmt->bind_param("ii", $this->userId, $itemId);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            // Remove favorite
            $checkStmt->close();
            $delStmt = $this->conn->prepare("DELETE FROM $table WHERE user_id = ? AND $column = ?");
            if (!$delStmt) {
                throw new Exception("Delete prepare failed");
            }
            $delStmt->bind_param("ii", $this->userId, $itemId);
            $delStmt->execute();
            $delStmt->close();
            return 'removed';
        } else {
            // Add favorite
            $checkStmt->close();
            $insStmt = $this->conn->prepare("INSERT INTO $table (user_id, $column) VALUES (?, ?)");
            if (!$insStmt) {
                throw new Exception("Insert prepare failed");
            }
            $insStmt->bind_param("ii", $this->userId, $itemId);
            $insStmt->execute();
            $insStmt->close();
            return 'added';
        }
    }
}
?>
