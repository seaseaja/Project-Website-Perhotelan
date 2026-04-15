<?php
session_start();
require_once 'classes/UserProfile.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('HTTP/1.1 401 Unauthorized');
    exit();
}

$user_id = $_SESSION['user_id'];
$userProfile = new UserProfile($user_id);

// Handle profile update request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_name = trim($_POST['name']);
    $new_email = trim($_POST['email']);
    $new_phone = trim($_POST['phone']);
    $new_password = $_POST['password'] ?? '';
    $new_password_confirm = $_POST['password_confirm'] ?? '';

    // Handle profile photo upload
    $profile_photo = null;
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $tmp_name = $_FILES['profile_photo']['tmp_name'];
        $filename = basename($_FILES['profile_photo']['name']);
        $target_file = $upload_dir . time() . '_' . $filename;
        if (move_uploaded_file($tmp_name, $target_file)) {
            $profile_photo = $target_file;
        } else {
            $profile_photo = null;
        }
    } else {
        // Get current photo to keep if no new upload
        $userInfo = $userProfile->getUserInfo();
        $profile_photo = $userInfo['foto_user'] ?? 'uploads/default_user.png';
    }

    // Validate and update password if provided
    if (!empty($new_password)) {
        if ($new_password !== $new_password_confirm) {
            echo json_encode(['success' => false, 'message' => 'Password confirmation does not match.']);
            exit();
        } else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $updateResult = $userProfile->updateProfile($new_name, $new_email, $new_phone, $profile_photo, $hashed_password);
            if ($updateResult) {
                error_log("User profile updated with password for user_id: $user_id");
            } else {
                error_log("Failed to update user profile with password for user_id: $user_id");
            }
        }
    } else {
        $updateResult = $userProfile->updateProfile($new_name, $new_email, $new_phone, $profile_photo);
        if ($updateResult) {
            error_log("User profile updated without password for user_id: $user_id");
        } else {
            error_log("Failed to update user profile without password for user_id: $user_id");
        }
    }

    // Return success response with updated data
    echo json_encode([
        'success' => true,
        'name' => $new_name,
        'profile_photo' => $profile_photo
    ]);

    // Update session with new name and photo
    $_SESSION['full_name'] = $new_name;
    $_SESSION['user_photo'] = $profile_photo;
} else {
    header('HTTP/1.1 405 Method Not Allowed');
    exit();
}
?>
