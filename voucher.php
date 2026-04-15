<?php
session_start();
require_once 'classes/Voucher.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

try {
    $voucher = new Voucher();
    $vouchers = $voucher->getAvailableVouchers($userId);
} catch (Exception $e) {
    die("Error fetching vouchers: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Recommended Vouchers</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: auto;
        }
        .voucher-card {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }
        .voucher-header {
            background: linear-gradient(to right, #007bff, #0056b3);
            color: black;
            padding: 15px;
        }
        .voucher-title {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
        }
        .voucher-validity {
            font-size: 14px;
            margin-top: 5px;
        }
        .voucher-body {
            padding: 15px;
        }
        .claim-button {
            width: 100%;
            background-color: #28a745;
            color: black;
            padding: 12px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            border-radius: 0 0 8px 8px;
            transition: background-color 0.3s ease;
        }
        .claim-button:hover {
            background-color: #218838;
        }
        @media (min-width: 768px) {
            .grid-container {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 20px;
            }
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Rekomendasi Voucher</h2>

<div class="container">
    <div class="grid-container">
        <?php if (empty($vouchers)): ?>
            <p>No vouchers available at the moment.</p>
        <?php else: ?>
            <?php foreach ($vouchers as $voucherItem): ?>
                <form method="POST" action="claim_voucher.php">
                    <div class="voucher-card">
                        <div class="voucher-header">
                            <div class="voucher-title"><?php echo htmlspecialchars($voucherItem['code']); ?></div>
                            <div class="voucher-validity">Berlaku hingga <?php echo date('d M Y', strtotime($voucherItem['valid_to'])); ?></div>
                        </div>
                        <div class="voucher-body">
                            <strong><?php echo htmlspecialchars($voucherItem['name']); ?></strong><br>
                            <small><?php echo nl2br(htmlspecialchars($voucherItem['description'])); ?></small>
                        </div>
                        <input type="hidden" name="voucher_id" value="<?php echo $voucherItem['id']; ?>" />
                        <button type="submit" class="claim-button">Klaim Voucher</button>
                    </div>
                </form>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<a href="notifications.php" style="display:block; text-align:center; margin-top:20px; color:#007bff; text-decoration:underline;">Lihat Riwayat Klaim</a>

</body>
</html>
