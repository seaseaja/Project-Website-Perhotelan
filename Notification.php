<?php
require_once __DIR__ . '/../database.php';

class Notification {
    private $conn;
    private $userId;

    public function __construct($userId) {
        $this->conn = Database::getInstance()->getConnection();
        $this->userId = $userId;
    }

    public function getUnreadCount() {
        $count = 0;
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
        $stmt->bind_param("i", $this->userId);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();
        return $count;
    }

    public function getNotifications() {
        $stmt = $this->conn->prepare("SELECT id, message, is_read, created_at FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->bind_param("i", $this->userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $notifications = [];
        while ($row = $result->fetch_assoc()) {
            $notifications[] = $row;
        }
        $stmt->close();
        return $notifications;
    }
}
?>
