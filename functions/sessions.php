
<?php

// CHECK ACTIVE USER SESSION
function hasActiveUserSession($pdo, $user_id){

    $sql = "
        SELECT session_id
        FROM user_sessions
        WHERE user_id = :user_id
            AND logout_time IS NULL
        LIMIT 1
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':user_id' => $user_id
    ]);

    return $stmt->fetch() !== false;
}


// START USER SESSION
function startUserSession($pdo){

    $user_id = $_SESSION['user_id'];

    // Generate session token
    $session_token = bin2hex(random_bytes(16));

    // Store session token
    $_SESSION['session_token'] = $session_token;

    // Application query: Insert User Session
    $sql = "
        INSERT INTO user_sessions (
            user_id,
            session_token,
            ip_address,
            user_agent,
            login_time
        )
        VALUES (
            :user_id,
            :session_token,
            :ip_address,
            :user_agent,
            NOW()
        )
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':user_id' => $user_id,
        ':session_token' => $session_token,
        ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ':user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
    ]);

    return $pdo->lastInsertId();
}


// END USER SESSION
function endUserSession($pdo){

    if(!isset($_SESSION['session_id'])){
        return false;
    }

    // Application query: Update User Session
    $sql = "
        UPDATE user_sessions
        SET
            logout_time = NOW(),
            session_end = NOW(),
            session_duration = TIMESTAMPDIFF(
                SECOND,
                login_time,
                NOW()
            )
        WHERE session_id = :session_id
            AND user_id = :user_id
            AND logout_time IS NULL
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':session_id' => $_SESSION['session_id'],
        ':user_id' => $_SESSION['user_id']
    ]);

    return $stmt->rowCount() > 0;
}

?>
