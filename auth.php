<?php
// Handles the login and register forms (login.php / register.php post here).
session_start();
require_once __DIR__ . '/koneksi.php';

function back_with_error($page, $message) {
    $_SESSION['auth_error'] = $message;
    header("Location: $page");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'login') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        back_with_error('login.php', 'Email and password are required.');
    }

    $stmt = $conn->prepare("SELECT id, full_name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$user || !password_verify($password, $user['password'])) {
        back_with_error('login.php', 'Incorrect email or password.');
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['full_name'] = $user['full_name'];
    header("Location: index.php");
    exit;
}

if ($action === 'register') {
    $first = trim($_POST['first_name'] ?? '');
    $last = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($first === '' || $last === '' || $email === '' || $phone === '' || $password === '') {
        back_with_error('register.php', 'Please fill in every field.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        back_with_error('register.php', 'Please enter a valid email address.');
    }
    if (!preg_match('/^\+?[0-9 ]{8,20}$/', $phone)) {
        back_with_error('register.php', 'Please enter a valid phone number.');
    }
    if (strlen($password) < 8) {
        back_with_error('register.php', 'Password must be at least 8 characters.');
    }
    if ($password !== $confirm) {
        back_with_error('register.php', 'Passwords do not match.');
    }
    if (empty($_POST['terms'])) {
        back_with_error('register.php', 'Please accept the terms and conditions.');
    }

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $exists = $stmt->get_result()->num_rows > 0;
    $stmt->close();
    if ($exists) {
        back_with_error('register.php', 'An account with this email already exists.');
    }

    $full_name = $first . ' ' . $last;
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $photo = 'uploads/default_user.png';

    $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, phone, foto_user) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $full_name, $email, $hash, $phone, $photo);
    if (!$stmt->execute()) {
        error_log('Register failed: ' . $stmt->error);
        back_with_error('register.php', 'Registration failed, please try again.');
    }
    $newId = $stmt->insert_id;
    $stmt->close();

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $newId;
    $_SESSION['full_name'] = $full_name;
    header("Location: index.php");
    exit;
}

header("Location: login.php");
exit;
