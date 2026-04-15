<?php
$host = "localhost";
$user = "root"; // sesuaikan dengan hostmu
$password = ""; // sesuaikan
$dbname = "hotel";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>