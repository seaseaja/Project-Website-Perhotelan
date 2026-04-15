<?php
session_start();
require_once 'classes/Voucher.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['voucher_id'])) {
    $voucherId = intval($_POST['voucher_id']);
    $userId = $_SESSION['user_id'];

    try {
        $voucher = new Voucher();
        $success = $voucher->claimVoucher($userId, $voucherId);
        if ($success) {
            $_SESSION['success'] = "Voucher berhasil diklaim.";
        } else {
            $_SESSION['error'] = "Gagal mengklaim voucher.";
        }
    } catch (Exception $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }

    header("Location: index.php");
    exit;
}
?>
