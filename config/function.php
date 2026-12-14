
<?php

function redirect($path) {
    header("Location: " . BASE_URL . $path);
    exit;
}

function loginUser($pdo, $login, $password) {

    // Allowed roles
    $allowedRoles = ['admin', 'staff', 'reporter'];

    // Check if input is a role
    if (in_array(strtolower($login), $allowedRoles, true)) {

        $sql = "
            SELECT
                user_id,
                user_email,
                user_username,
                user_password,
                user_role
            FROM users
            WHERE user_role = ?
            AND account_status = 'active'
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([strtolower($login)]);

        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $user = false;

        // Find account using password
        foreach ($users as $account) {
            if (password_verify($password, $account['user_password'])) {
                $user = $account;
                break;
            }
        }

    } else {

        // Login using email or username
        $sql = "
            SELECT
                user_id,
                user_email,
                user_username,
                user_password,
                user_role
            FROM users
            WHERE (user_email = :login OR user_username = :login)
            AND account_status = 'active'
            LIMIT 1
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':login' => $login]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && !password_verify($password, $user['user_password'])) {
            return false;
        }
    }

    if (!$user) {
        return false;
    }

    // Check existing active session
    $checkSession = $pdo->prepare("
        SELECT session_id
        FROM user_sessions
        WHERE user_id = ?
        AND logout_time IS NULL
        LIMIT 1
    ");

    $checkSession->execute([$user['user_id']]);

    if ($checkSession->fetch()) {
        return 'already_logged_in';
    }

    // Regenerate session ID
    session_regenerate_id(true);

    // Session variables
    $_SESSION['user_id'] = (int) $user['user_id'];
    $_SESSION['user_email'] = $user['user_email'];
    $_SESSION['user_username'] = $user['user_username'];
    $_SESSION['user_role'] = $user['user_role'];

    // Record user session
    $sessionStmt = $pdo->prepare("
        INSERT INTO user_sessions (
            user_id,
            session_token,
            ip_address,
            user_agent
        )
        VALUES (?, ?, ?, ?)
    ");

    $sessionStmt->execute([
        $user['user_id'],
        session_id(),
        $_SERVER['REMOTE_ADDR'] ?? null,
        substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255)
    ]);

    $_SESSION['session_record_id'] = (int) $pdo->lastInsertId();

    return true;
}


function requireLogin() {

    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . '/app/auth/login.php');
        exit;
    }
}


function requireRole($role) {

    requireLogin();

    if ($_SESSION['user_role'] !== $role) {
        http_response_code(403);
        die('Access denied');
    }
}

?>
