<?php
require_once __DIR__ . '/../database.php';

/**
 * Room booking: loads the selected room, validates the form, stores the guest
 * and the booking. Mirrors the rules used by booking_ballroom.php.
 */
class Booking {
    private $conn;
    private $userId;
    private $roomId = 0;
    private $ballroomId = 0;
    private $roomName = '';
    private $pricePerNight = 0.0;
    private $data = [];
    private $errors = [];
    private $totalPrice = 0.0;

    const PAYMENT_METHODS = ['PayPal', 'QRIS', 'Visa', 'Bank Transfer'];

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
        $this->userId = (int) ($_SESSION['user_id'] ?? 0);
    }

    public function loadRoomDetails($roomId, $ballroomId = 0, $diningId = 0) {
        if ($roomId > 0) {
            $table = 'rooms';
            $id = (int) $roomId;
            $this->roomId = $id;
        } elseif ($ballroomId > 0) {
            $table = 'ballrooms';
            $id = (int) $ballroomId;
            $this->ballroomId = $id;
        } else {
            throw new Exception('No room selected.');
        }

        $stmt = $this->conn->prepare("SELECT name, price_per_night FROM $table WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$row) {
            throw new Exception('Room not found.');
        }
        $this->roomName = $row['name'];
        $this->pricePerNight = (float) $row['price_per_night'];
    }

    public function getFacilityList() {
        $result = $this->conn->query("SELECT nama FROM fasilitas_hotel ORDER BY nama");
        return $result ? array_column($result->fetch_all(MYSQLI_ASSOC), 'nama') : [];
    }

    public function validateBookingData(array $post) {
        $this->errors = [];
        $this->data = [
            'full_name' => trim($post['full_name'] ?? ''),
            'email' => trim($post['email'] ?? ''),
            'phone' => trim($post['phone'] ?? ''),
            'start_date' => $post['start_date'] ?? '',
            'end_date' => $post['end_date'] ?? '',
            'payment_method' => $post['payment_method'] ?? '',
        ];
        $d = $this->data;
        $start = DateTime::createFromFormat('!Y-m-d', $d['start_date']);
        $end = DateTime::createFromFormat('!Y-m-d', $d['end_date']);
        $today = new DateTime('today');

        if ($d['full_name'] === '') $this->errors[] = 'Full name is required.';
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $this->errors[] = 'Valid email is required.';
        if ($d['phone'] === '') $this->errors[] = 'Phone number is required.';
        if (!$start) $this->errors[] = 'Start date is required.';
        if (!$end) $this->errors[] = 'End date is required.';
        if ($start && $start < $today) $this->errors[] = 'Start date cannot be in the past.';
        if ($start && $end && $start > $end) $this->errors[] = 'End date must be after start date.';
        if (!in_array($d['payment_method'], self::PAYMENT_METHODS, true)) $this->errors[] = 'Payment method is required.';

        if (empty($this->errors) && $this->roomId > 0 && $this->isRoomTaken($d['start_date'], $d['end_date'])) {
            $this->errors[] = 'This room is already booked for the selected dates.';
        }
        return empty($this->errors);
    }

    private function isRoomTaken($start, $end) {
        $stmt = $this->conn->prepare(
            "SELECT 1 FROM bookings WHERE room_id = ? AND check_in <= ? AND check_out >= ? LIMIT 1"
        );
        $stmt->bind_param('iss', $this->roomId, $end, $start);
        $stmt->execute();
        $taken = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        return $taken;
    }

    public function getNights() {
        $start = strtotime($this->data['start_date'] ?? '');
        $end = strtotime($this->data['end_date'] ?? '');
        if (!$start || !$end || $start > $end) {
            return 0;
        }
        // Same counting rule as booking_ballroom.php and the price preview.
        return (int) round(($end - $start) / 86400) + 1;
    }

    public function calculateTotalPrice() {
        $this->totalPrice = $this->getNights() * $this->pricePerNight;
        return $this->totalPrice;
    }

    public function saveBooking() {
        $d = $this->data;
        if ($this->totalPrice <= 0) {
            $this->calculateTotalPrice();
        }

        $this->conn->begin_transaction();
        try {
            // Upsert the guest record by email
            $stmt = $this->conn->prepare("SELECT id FROM guests WHERE email = ?");
            $stmt->bind_param('s', $d['email']);
            $stmt->execute();
            $guest = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($guest) {
                $stmt = $this->conn->prepare("UPDATE guests SET full_name = ?, phone = ? WHERE id = ?");
                $stmt->bind_param('ssi', $d['full_name'], $d['phone'], $guest['id']);
            } else {
                $stmt = $this->conn->prepare("INSERT INTO guests (full_name, email, phone) VALUES (?, ?, ?)");
                $stmt->bind_param('sss', $d['full_name'], $d['email'], $d['phone']);
            }
            $stmt->execute();
            $stmt->close();

            $roomId = $this->roomId ?: null;
            $ballroomId = $this->ballroomId ?: null;
            $stmt = $this->conn->prepare(
                "INSERT INTO bookings (user_id, room_id, ballroom_id, check_in, check_out, total_price, payment_method)
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param('iiissds', $this->userId, $roomId, $ballroomId,
                $d['start_date'], $d['end_date'], $this->totalPrice, $d['payment_method']);
            $stmt->execute();
            $stmt->close();

            $title = 'Booking confirmed';
            $message = sprintf('%s booked from %s to %s. Total: $%s',
                $this->roomName, $d['start_date'], $d['end_date'], number_format($this->totalPrice, 2));
            $stmt = $this->conn->prepare("INSERT INTO notifications (user_id, type, title, message) VALUES (?, 'booking', ?, ?)");
            $stmt->bind_param('iss', $this->userId, $title, $message);
            $stmt->execute();
            $stmt->close();

            $this->conn->commit();
            return true;
        } catch (Throwable $e) {
            $this->conn->rollback();
            error_log('Booking failed: ' . $e->getMessage());
            $this->errors[] = 'Failed to save booking. Please try again.';
            return false;
        }
    }

    public function getErrors() { return $this->errors; }
    public function getRoomName() { return $this->roomName; }
    public function getPricePerNight() { return $this->pricePerNight; }
}
