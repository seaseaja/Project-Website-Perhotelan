<?php
require_once 'classes/RoomUploader.php';

$roomUploader = new RoomUploader();

if ($roomUploader->handleRequest()) {
    header("Location: navbar.php?message=Room added successfully");
    exit;
} else {
    $roomUploader->renderForm();
}

?>
