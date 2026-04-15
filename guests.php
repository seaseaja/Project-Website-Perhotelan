<?php
session_start();
require_once 'classes/Guests.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$guestsModel = new Guests();
try {
    $guests = $guestsModel->getAllGuests();
    $rentals = $guestsModel->getRentalsByGuest();
} catch (Exception $e) {
    die("Error fetching guests data: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Daftar Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"  rel="stylesheet" />
</head>
<body class="container mt-4" style="background-color: #2c2c2c; color: #d2b48c;">
    <h2 style="color: #d2b48c;">Daftar Tamu Hotel</h2>

    <table class="table table-bordered table-striped" style="background-color: #1a1a1a; color: #d2b48c;">
        <thead>
            <tr>
                <th style="color: #deb887;">ID</th>
                <th style="color: #deb887;">Nama Lengkap</th>
                <th style="color: #deb887;">Email</th>
                <th style="color: #deb887;">No HP</th>
                <th style="color: #deb887;">Tanggal Registrasi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($guests as $guest): ?>
                <tr>
                    <td><?= htmlspecialchars($guest['id']) ?></td>
                    <td><?= htmlspecialchars($guest['full_name']) ?></td>
                    <td><?= htmlspecialchars($guest['email']) ?></td>
                    <td><?= htmlspecialchars($guest['phone']) ?></td>
                    <td><?= htmlspecialchars($guest['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
