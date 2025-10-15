<?php
// Sanjay Computer Academy - Logout Handler
require_once '../config.php';

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: ../index.php');
    exit();
}
?>
