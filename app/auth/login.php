<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("
    SELECT * 
    FROM users 
    WHERE email = ? 
    AND account_status = 'active' 
    LIMIT 1"
    );
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['user_id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        $sessionStmt = $pdo->prepare(
            'INSERT INTO user_sessions (
            user_id, 
            session_token, 
            ip_address, 
            user_agent
            ) VALUES (?, ?, ?, ?)'
        );
        $sessionStmt->execute([
            $user['user_id'],
            session_id(),
            $_SERVER['REMOTE_ADDR'] ?? null,
            substr(
                $_SERVER['HTTP_USER_AGENT'] ?? '',
                0,
                255
            )
        ]);
        $_SESSION['session_record_id'] = (int) $pdo->lastInsertId();

        logActivity(
            $pdo,
            (int) $user['user_id'],
            'login',
            'Successful login'
        );
        redirectByRole();
    } else {
        $error = 'Invalid email or password.';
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
    <title>Login</title>
</head>

<body>
    <h1>Dog Sighting System - Login</h1>
    <?php if (isset($_GET['registered'])): ?>
        <p>Account created. You can now log in.</p>
    <?php endif; ?>
    <?php if ($error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <label>Email <input type="email" name="email" required>
        </label>
        <br>
        <label>Password <input type="password" name="password" required>
        </label>
        <br>
        <button type="submit">Login</button>
    </form>
</body>

</html>