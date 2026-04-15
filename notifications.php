<?php
// Cegah session_start() ganda
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Ambil notifikasi pengguna
$notifications = [];

// Query notifikasi
$notif_query = $conn->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
if ($notif_query === false) {
    die("Prepare failed for notifications: " . $conn->error);
}
$notif_query->bind_param("i", $_SESSION['user_id']);
$notif_query->execute();
$notif_result = $notif_query->get_result();

while ($row = $notif_result->fetch_assoc()) {
    $notifications[] = $row;
}
$notif_query->close();

// Ambil voucher yang sudah diklaim
$claimed_vouchers = [];

// Query voucher yang diklaim
$cv_query = $conn->prepare("
    SELECT v.code, v.name, v.description, uv.claimed_at 
    FROM user_vouchers uv
    JOIN vouchers v ON uv.voucher_id = v.id
    WHERE uv.user_id = ?
");
if ($cv_query === false) {
    die("Prepare failed for claimed vouchers: " . $conn->error);
}
$cv_query->bind_param("i", $_SESSION['user_id']);
$cv_query->execute();
$cv_result = $cv_query->get_result();

while ($row = $cv_result->fetch_assoc()) {
    $claimed_vouchers[] = $row;
}
$cv_query->close();

// Ambil rekomendasi voucher (voucher yang belum diklaim)
$recommended_vouchers = [];
$rq_query = $conn->prepare("
    SELECT v.id, v.code, v.name, v.description, v.valid_to 
    FROM vouchers v
    LEFT JOIN user_vouchers uv ON v.id = uv.voucher_id AND uv.user_id = ?
    WHERE v.is_active = 1 AND NOW() BETWEEN v.valid_from AND v.valid_to AND uv.voucher_id IS NULL
");
if ($rq_query === false) {
    die("Prepare failed for recommended vouchers: " . $conn->error);
}
$rq_query->bind_param("i", $_SESSION['user_id']);
$rq_query->execute();
$rq_result = $rq_query->get_result();

while ($row = $rq_result->fetch_assoc()) {
    $recommended_vouchers[] = $row;
}
$rq_query->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Notifications</title>
    <script src="https://cdn.tailwindcss.com"></script> 

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #000000;
            color: #000000;
        }

        .notifications {
            background-color: #000000;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(222, 184, 135, 0.5);
            padding: 20px;
            margin: 20px;
        }

        .notifications h2 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #deb887;
        }

        .notifications .error {
            color: #ff0000;
            background-color: #ffe6e6;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .notification-card {
            background-color: #1a1a1a;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(222, 184, 135, 0.5);
            overflow: hidden;
            transition: transform 0.3s ease;
            margin-bottom: 20px;
            color: #deb887;
        }

        .notification-card:hover {
            transform: scale(1.02);
        }

        .notification-header {
            display: flex;
            align-items: center;
            padding: 15px;
        }

        .notification-title {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
            color: #deb887;
        }

        .notification-body {
            padding: 15px;
            color: #deb887;
        }

        .notification-footer {
            padding: 15px;
            border-top: 1px solid #deb887;
        }

        .view-details {
            color: #deb887;
            text-decoration: none;
            font-weight: bold;
        }

        .icon-success {
            width: 24px;
            height: 24px;
            fill: #deb887;
            margin-right: 10px;
        }

        .icon-event {
            width: 24px;
            height: 24px;
            fill: #deb887;
            margin-right: 10px;
        }

        .notification-card.promo {
            background: linear-gradient(to bottom, #deb887, #000000);
        }

        .notification-card.access {
            background: linear-gradient(to bottom, #deb887, #000000);
        }

        .notification-card.promo .notification-body,
        .notification-card.access .notification-body {
            background-color: #000000;
            padding: 15px;
            color: #deb887;
        }

        .notification-card.promo button,
        .notification-card.access button {
            background-color: #000000;
            color: #deb887;
            border: 2px solid #deb887;
            padding: 10px 20px;
            border-radius: 5px;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
            display: inline-block;
            width: 100%;
        }

        .notification-card.promo button:hover,
        .notification-card.access button:hover {
            background-color: #deb887;
            color: #000000;
        }

        .voucher-card {
            background-color:rgb(255, 147, 219);
            color: black;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            transition: transform 0.3s ease;
        }

        .voucher-card.golf {
            background-color:rgb(125, 57, 243);
            color: black;
        }

        .voucher-card.restaurant {
            background-color:rgb(255, 147, 219);
            color: black;
        }

        .voucher-card.weekend_deal {
            background-color:rgb(255, 166, 88);
            color: black;
        }
        
        .voucher-card.welcome_back {
            background-color:rgb(234, 255, 117);
            color: black;
        }
        
        .voucher-card.service_free_shipping {
            background-color:rgb(255, 147, 219);
            color: black;
        }

        .voucher-card:hover {
            transform: scale(1.02);
        }

        .voucher-card p {
            margin: 10px 0;
        }

        .claim-voucher {
            background-color: #000000;
            color: black;
            border: 2px solid black;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.3s;
            display: inline-block;
            width: 100%;
        }

        .claim-voucher:hover {
            background-color: black;
            color: #000000;
        }
    </style>
</head>
<body class="bg-gray-100 p-6">

<h2 class="text-2xl font-bold mb-6">Notifications</h2>
<
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Notifications</title>
    <script src="https://cdn.tailwindcss.com"></script> 

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
        }

        .notification-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .notification-card:hover {
            transform: scale(1.01);
        }

        .notification-header {
            display: flex;
            align-items: center;
            padding: 15px;
        }

        .notification-title {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
        }

        .notification-body {
            padding: 15px;
        }

        .notification-footer {
            padding: 15px;
            border-top: 1px solid #eee;
        }

        .view-details {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }

        .icon-success {
            width: 24px;
            height: 24px;
            fill: green;
            margin-right: 10px;
        }

        .icon-event {
            width: 24px;
            height: 24px;
            fill: blue;
            margin-right: 10px;
        }

        .notification-card.booking .notification-header {
            border-left: 4px solid green;
        }

        .notification-card.event .notification-header {
            border-left: 4px solid blue;
        }
    </style>
</head>
<body class="bg-gray-100 p-6">

<!-- Success/Error Message -->
<?php if (isset($_SESSION['success'])): ?>
    <div class="bg-green-100 text-green-700 p-3 mb-4 rounded"><?= $_SESSION['success'] ?></div>
    <?php unset($_SESSION['success']); ?>
<?php elseif (isset($_SESSION['error'])): ?>
    <div class="bg-red-100 text-red-700 p-3 mb-4 rounded"><?= $_SESSION['error'] ?></div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<!-- Daftar Notifikasi -->
<div class="space-y-4">
    <?php if (empty($notifications)): ?>
        <p>Tidak ada notifikasi.</p>
    <?php else: ?>
        <?php foreach ($notifications as $notif): ?>
            <div class="notification-card <?= strtolower(htmlspecialchars($notif['type'])) ?>">
                <div class="notification-header">
                    <?php if ($notif['type'] === 'booking'): ?>
                        <!-- Icon Sukses -->
                        <svg class="icon-success" viewBox="0 0 24 24">
                            <path d="M12 2L15.05 4.01C19 8.21 21 12.5 21 17C21 19.76 19.76 22 17 22H7C4.24 22 3 19.76 3 17C3 12.5 5 8.21 8.95 4.01L12 2ZM12 17L20 9L18.59 7.58L12 14.17L5.41 7.58L4 9L12 17Z"/>
                        </svg>
                    <?php elseif ($notif['type'] === 'event'): ?>
                        <!-- Icon Event -->
                        <svg class="icon-event" viewBox="0 0 24 24">
                            <path d="M19 3H18V1H16V3H8V1H6V3H5C3.9 3 3.01 3.9 3.01 5L3 19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM19 19H5V8H19V19ZM19 5H5V5H19V5Z"/>
                        </svg>
                    <?php else: ?>
                        <!-- Icon Default -->
                        <svg class="icon-event" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20Z"/>
                            <path d="M12 6C9.79 6 8 7.79 8 10H10C10 9.45 10.45 9 11 9H13C13.55 9 14 9.45 14 10V16C14 16.55 13.55 17 13 17H11C10.45 17 10 16.55 10 16V12H12C12.55 12 13 11.55 13 11H10C9.45 11 9 10.55 9 10V8C9 7.45 9.45 7 10 7H14C14.55 7 15 7.45 15 8V10C15 11.55 13.55 13 12 13H10V14C10 14.55 10.45 15 11 15H13C14.66 15 16 13.66 16 12C16 10.34 14.66 9 13 9H12V6C12 5.45 11.55 5 11 5H12Z"/>
                        </svg>
                    <?php endif; ?>
                    <h3 class="notification-title"><?= htmlspecialchars($notif['title']) ?></h3>
                </div>
                <div class="notification-body">
                    <p><?= htmlspecialchars($notif['message']) ?></p>
                </div>
                <div class="notification-footer">
                    <a href="#" class="view-details">View details →</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Rekomendasi Voucher -->
<div class="mt-8">
    <h3 class="text-xl font-semibold mb-3">Recommended Vouchers For You</h3>
    <?php if (empty($recommended_vouchers)): ?>
        <p>Tidak ada voucher yang tersedia saat ini.</p>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php foreach ($recommended_vouchers as $voucher): ?>
                <form method="POST" action="claim_voucher.php" class="voucher-card <?= strtolower(str_replace(' ', '-', $voucher['code'])) ?>">
                    <div class="voucher-header">
                        <h3 class="font-bold text-lg"><?= htmlspecialchars($voucher['code']) ?></h3>
                        <p class="text-sm mt-1">Valid until <?= date('F d, Y', strtotime($voucher['valid_to'])) ?></p>
                    </div>
                    <div class="voucher-body">
                        <p><?= htmlspecialchars($voucher['description']) ?></p>
                    </div>
                    <input type="hidden" name="voucher_id" value="<?= $voucher['id'] ?>">
                    <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white py-2 transition">
                        Claim Voucher
                    </button>
                </form>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<!-- Voucher yang sudah diklaim -->
<div class="mt-8">
    <h3 class="text-xl font-semibold mb-3">Voucher Saya</h3>
    <?php if (empty($claimed_vouchers)): ?>
        <p>Belum ada voucher yang diklaim.</p>
    <?php else: ?>
        <ul class="space-y-4">
            <?php foreach ($claimed_vouchers as $cv): ?>
                <li class="bg-white p-4 shadow rounded">
                    <strong><?= htmlspecialchars($cv['code']) ?> - <?= htmlspecialchars($cv['name']) ?></strong><br>
                    <small><?= htmlspecialchars($cv['description']) ?></small><br>
                    <em>Diklaim pada: <?= date('d M Y H:i', strtotime($cv['claimed_at'])) ?></em>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>

</body>
</html>
