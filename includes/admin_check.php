<?php include 'auth_check.php'; ?>
<?php if ($_SESSION['role'] !== 'admin') {
    header('Location: ../student/dashboard.php');
    exit();
} ?>
