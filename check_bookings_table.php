<?php
include 'koneksi.php';

if (!$conn) {
    die("Database connection failed.");
}

$sql = "DESCRIBE bookings";
$result = $conn->query($sql);

if (!$result) {
    die("Query failed: (" . $conn->errno . ") " . $conn->error);
}

echo "Columns in 'bookings' table:\n";
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
?>
