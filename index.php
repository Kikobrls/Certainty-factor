<?php
session_start();
include 'config/database.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

include 'includes/header.php';

switch ($page) {
    case 'konsultasi':
        include 'pages/konsultasi.php';
        break;
    case 'hasil':
        include 'pages/hasil.php';
        break;
    case 'admin':
        include 'pages/admin/index.php';
        break;
    default:
        include 'pages/home.php';
        break;
}

include 'includes/footer.php';
?>
