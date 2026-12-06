
<?php

require_once '../../config/config.php';

// Check if user is logged in
if(isset($_SESSION['user_id'])){

    // Record logout activity
    logActivity(
        $pdo,
        $_SESSION['user_id'],
        'LOGOUT',
        'users',
        $_SESSION['user_id'],
        'User logged out of the system'
    );

    // Update database session
    endUserSession($pdo);

}

// Destroy PHP session
session_unset();
session_destroy();

// Redirect to login
header('Location: ' . BASE_URL . '/app/auth/login.php');
exit;

?>
