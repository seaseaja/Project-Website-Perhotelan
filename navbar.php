<?php
require_once 'classes/Navbar.php';

session_start();
$userId = $_SESSION['user_id'] ?? null;

$navbar = new Navbar($userId);
$navbar->render();
?>
