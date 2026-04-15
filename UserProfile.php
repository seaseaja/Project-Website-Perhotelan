<?php
require_once __DIR__ . '/../database.php';

class UserProfile {
    private $conn;
    private $userId;

    public function __construct($userId) {
        $this->conn = Database::getInstance()->getConnection();
        $this->userId = $userId;
    }

    public function getUserInfo() {
        $stmt = $this->conn->prepare("SELECT full_name, email, phone, foto_user FROM users WHERE id = ?");
        $stmt->bind_param("i", $this->userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if (!$user) {
            return [
                'full_name' => '',
                'email' => '',
                'phone' => '',
                'foto_user' => 'uploads/default_user.png'
            ];
        }

        return [
            'full_name' => $user['full_name'] ?? '',
            'email' => $user['email'] ?? '',
            'phone' => $user['phone'] ?? '',
            'foto_user' => $user['foto_user'] ?? 'uploads/default_user.png'
        ];
    }

    public function updateProfile($name, $email, $phone, $profilePhoto, $password = null) {
        if ($password !== null) {
            $stmt = $this->conn->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, foto_user = ?, password = ? WHERE id = ?");
            $stmt->bind_param("sssssi", $name, $email, $phone, $profilePhoto, $password, $this->userId);
        } else {
            $stmt = $this->conn->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, foto_user = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $name, $email, $phone, $profilePhoto, $this->userId);
        }
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
}
?>
