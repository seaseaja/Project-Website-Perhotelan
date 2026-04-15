<?php
require_once 'classes/LoginPage.php';

$loginPage = new LoginPage();
$loginPage->redirectIfLoggedIn();
$loginPage->render();
?>
