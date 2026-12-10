<?php
require_once __DIR__ . '/../database.php';

class Report {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    private function scalar($sql, $types = '', ...$params) {
        $stmt = $this->conn->prepare($sql);
        if ($types !== '') {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $row = $stmt->get_result()->fetch_row();
        $stmt->close();
        return $row ? $row[0] : 0;
    }

    public function getTotalGuests() {
        return (int) $this->scalar("SELECT COUNT(*) FROM guests");
    }

    public function getTotalRooms() {
        return (int) $this->scalar("SELECT COUNT(*) FROM rooms");
    }

    /** Rooms with a booking that covers $date. */
    public function getOccupiedRooms($date) {
        return (int) $this->scalar(
            "SELECT COUNT(DISTINCT room_id) FROM bookings
             WHERE room_id IS NOT NULL AND check_in <= ? AND check_out >= ?",
            'ss', $date, $date
        );
    }

    public function getAvailableRooms($date) {
        return max(0, $this->getTotalRooms() - $this->getOccupiedRooms($date));
    }

    /** Revenue recorded for $date plus bookings placed on $date. */
    public function getTodayRevenue($date) {
        $recorded = (float) $this->scalar("SELECT COALESCE(SUM(amount), 0) FROM revenue WHERE date = ?", 's', $date);
        $booked = (float) $this->scalar(
            "SELECT COALESCE(SUM(total_price), 0) FROM bookings WHERE DATE(booking_date) = ?", 's', $date
        );
        return $recorded + $booked;
    }
}
