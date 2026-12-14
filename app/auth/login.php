
<?php

require_once __DIR__ . '/../../config/config.php';

$error = '';

// Generate CSRF token
$csrfToken = generateCsrfToken();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Verify CSRF token
    requireCsrfToken();

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Find active user
    $stmt = $pdo->prepare("
        SELECT *
        FROM users
        WHERE email = ?
        AND account_status = 'active'
        LIMIT 1
    ");

    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify user password
    if ($user && password_verify($password, $user['password'])) {

        // CHECK EXISTING ACTIVE SESSION
        $checkSession = $pdo->prepare("
            SELECT session_id
            FROM user_sessions
            WHERE user_id = ?
            AND logout_time IS NULL
            LIMIT 1
        ");

        $checkSession->execute([$user['user_id']]);

        if ($checkSession->fetch()) {

            // Account is already logged in
            $error = 'This account is already logged in on another browser or device.';

        } else {

            // Regenerate session ID
            session_regenerate_id(true);

            // Store user information
            $_SESSION['user_id'] = (int) $user['user_id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];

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

            // Store session record ID
            $_SESSION['session_record_id'] = (int) $pdo->lastInsertId();

            // Log successful login
            logActivity(
                $pdo,
                (int) $user['user_id'],
                'login',
                'Successful login'
            );

            // Redirect based on user role
            redirectByRole();

            exit;
        }

    } else {

        $error = 'Invalid email or password.';

        // Log failed login
        logActivity(
            $pdo,
            null,
            'login_failed',
            'Failed login attempt for ' . $email
        );
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>

    <h1>Dog Sighting System - Login</h1>

    <?php if (isset($_GET['registered'])): ?>
        <p>Account created. You can now log in.</p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="">

        <!-- CSRF Token -->
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
        >

        <label>
            Email
            <input type="email" name="email" required>
        </label>

        <br><br>

        <label>
            Password
            <input type="password" name="password" required>
        </label>

        <br><br>

        <button type="submit">Login</button>

    </form>
    <!-- Your existing form -->
    <h1>User Login</h1>
    <form method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generateCsrfToken()) ?>" >
        <label> Username or email</label>
        <input type="text" name="login" required>
        <br>
        <label>Password</label>
        <input type="password" name="password" required>
        <br>
        <button type="submit">Sign In</button>
    </form>

    <!-- ADD THIS OUTSIDE THE FORM -->
    <hr>
    <a href="<?= BASE_URL ?>/auth/google-redirect.php"
       style="display:inline-block;padding:10px 16px;background:#4285F4;color:#fff;
              text-decoration:none;border-radius:4px;">
        Sign in with Google
    </a>

    <!-- Show error if Google login failed -->
    <?php if (($_GET['error'] ?? '') === 'oauth'): ?>
        <p style="color:red;">Google sign-in failed. Please try again.</p>
    <?php endif; ?>

</body>
</html>
