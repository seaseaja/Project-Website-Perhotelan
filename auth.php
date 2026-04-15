<?php
class Auth {
    public function checkLogin() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit;
        }
    }

    public function getUserId() {
        return $_SESSION['user_id'];
    }
}
?>