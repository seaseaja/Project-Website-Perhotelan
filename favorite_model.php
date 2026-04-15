<?php
class FavoriteModel {
    private $db;

    public function __construct() {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    public function getFavoriteRooms($userId) {
        $rooms = [];

        $stmt = $this->db->prepare("
            SELECT r.id, r.name, r.description, r.price_per_night, r.size_sqm, r.max_guests, r.amenities, r.image
            FROM favorite_rooms fr
            JOIN rooms r ON fr.room_id = r.id
            WHERE fr.user_id = ?
        ");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $rooms[] = $row;
        }

        $stmt->close();
        return $rooms;
    }
}
?>