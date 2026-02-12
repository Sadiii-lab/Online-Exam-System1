<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
// Update last activity
$_SESSION['last_activity'] = time();
?>
