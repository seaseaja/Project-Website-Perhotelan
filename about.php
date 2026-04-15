<?php
require_once 'classes/AboutPage.php';

$aboutPage = new AboutPage();
$aboutPage->redirectIfNotLoggedIn();
$aboutPage->render();
?>
