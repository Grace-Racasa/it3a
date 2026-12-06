
<?php 

// LOGIN USER
function loginUser($pdo, $login, $password){
    
    // Application query #2
    $sql = "
        SELECT
            user_id,
            user_email,
            user_username,
            user_password,
            user_role
        FROM users
        WHERE user_email = :login
            OR user_username = :login
        LIMIT 1
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':login' => $login]);

    $user = $stmt->fetch();

    if(!$user){
        return false;
    }

    if(!password_verify($password, $user['user_password'])){
        return false;
    }

    // Check if user already has an active session
    if(hasActiveUserSession($pdo, $user['user_id'])){
        return 'active_session';
    }

    // Session Variables
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['user_email'] = $user['user_email'];
    $_SESSION['user_username'] = $user['user_username'];
    $_SESSION['user_role'] = $user['user_role'];

    // Initialize session in database
    $_SESSION['session_id'] = startUserSession($pdo);

    // Initialize last activity
    $_SESSION['last_activity'] = time();

    return true;
}


// CHECK IF USER IS LOGGED IN
function isLoggedIn(): bool {

    return isset($_SESSION['user_id']);
}


// CHECK SESSION TIMEOUT
function checkSessionTimeout(): void {

    $timeout_duration = 1800; // 30 minutes

    if(isset($_SESSION['last_activity'])){

        if(time() - $_SESSION['last_activity'] > $timeout_duration){

            // Destroy expired session
            session_unset();
            session_destroy();

            header('Location: ' . BASE_URL . '/app/auth/login.php?timeout=1');
            exit;
        }
    }

    // Update last activity
    $_SESSION['last_activity'] = time();
}


// REQUIRE LOGIN
function requireLogin(): void {

    if(!isLoggedIn()){
        header('Location: ' . BASE_URL . '/app/auth/login.php');
        exit;
    }

    checkSessionTimeout();
}


// REQUIRE ROLE
function requireRole(array $roles): void {

    requireLogin();

    if(!in_array($_SESSION['user_role'], $roles, true)){
        http_response_code(403);
        exit('Access denied.');
    }
}


// REDIRECT USER BASED ON ROLE
function redirectByRole(): void {

    $role = $_SESSION['user_role'] ?? '';

    if($role === 'admin'){

        header('Location: ' . BASE_URL . '/app/admin/index.php');

    } elseif($role === 'staff'){

        header('Location: ' . BASE_URL . '/app/manager/index.php');

    } elseif($role === 'reporter'){

        header('Location: ' . BASE_URL . '/app/user/index.php');

    } else {

        http_response_code(403);
        exit('Invalid user role.');
    }

    exit;
}

?>
