<?php
require_once __DIR__ . '/config/config.php';

if (isset($_SESSION['user_id'])) {
    redirectByRole();
}
header('Location: ' . BASE_URL . '/app/auth/login.php');
exit;
?>

