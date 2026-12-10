<?php
class Auth {
    public function checkLogin() {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit;
        }
    }

    public function getUserId() {
        return $_SESSION['user_id'];
    }
}
