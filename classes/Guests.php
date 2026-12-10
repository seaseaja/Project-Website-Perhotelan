<?php
require_once __DIR__ . '/../database.php';

class Guests {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function getAllGuests() {
        $result = $this->conn->query(
            "SELECT id, full_name, email, phone, created_at FROM guests ORDER BY created_at DESC"
        );
        if (!$result) {
            throw new Exception('Could not load guests.');
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /** Bookings per user, newest first (room, ballroom or dining). */
    public function getRentalsByGuest() {
        $result = $this->conn->query(
            "SELECT b.id, b.user_id, u.full_name, b.check_in, b.check_out, b.total_price, b.payment_method,
                    COALESCE(r.name, br.name, d.nama) AS item_name
             FROM bookings b
             LEFT JOIN users u ON u.id = b.user_id
             LEFT JOIN rooms r ON r.id = b.room_id
             LEFT JOIN ballrooms br ON br.id = b.ballroom_id
             LEFT JOIN dining_options d ON d.id = b.dining_id
             ORDER BY b.booking_date DESC"
        );
        if (!$result) {
            throw new Exception('Could not load bookings.');
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
