<?php
require_once __DIR__ . '/../database.php';

class Voucher {
    private $conn;

    public function __construct() {
        $this->conn = Database::getInstance()->getConnection();
    }

    /** Active, currently valid vouchers the user has not claimed yet. */
    public function getAvailableVouchers($userId) {
        $stmt = $this->conn->prepare(
            "SELECT v.id, v.code, v.name, v.description, v.type, v.discount_value, v.min_order, v.valid_to
             FROM vouchers v
             WHERE v.is_active = 1 AND NOW() BETWEEN v.valid_from AND v.valid_to
               AND NOT EXISTS (SELECT 1 FROM user_vouchers uv WHERE uv.voucher_id = v.id AND uv.user_id = ?)
             ORDER BY v.valid_to"
        );
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function claimVoucher($userId, $voucherId) {
        $stmt = $this->conn->prepare(
            "SELECT name FROM vouchers WHERE id = ? AND is_active = 1 AND NOW() BETWEEN valid_from AND valid_to"
        );
        $stmt->bind_param('i', $voucherId);
        $stmt->execute();
        $voucher = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$voucher) {
            throw new Exception('Voucher is not available.');
        }

        $stmt = $this->conn->prepare("SELECT 1 FROM user_vouchers WHERE user_id = ? AND voucher_id = ?");
        $stmt->bind_param('ii', $userId, $voucherId);
        $stmt->execute();
        $already = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        if ($already) {
            throw new Exception('You have already claimed this voucher.');
        }

        $stmt = $this->conn->prepare("INSERT INTO user_vouchers (user_id, voucher_id) VALUES (?, ?)");
        $stmt->bind_param('ii', $userId, $voucherId);
        $ok = $stmt->execute();
        $stmt->close();

        if ($ok) {
            $title = 'Voucher claimed';
            $message = 'You claimed the voucher "' . $voucher['name'] . '".';
            $stmt = $this->conn->prepare("INSERT INTO notifications (user_id, type, title, message) VALUES (?, 'promo', ?, ?)");
            $stmt->bind_param('iss', $userId, $title, $message);
            $stmt->execute();
            $stmt->close();
        }
        return $ok;
    }
}
