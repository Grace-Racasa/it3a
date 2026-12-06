<?php
function logActivity(PDO $pdo, ?int $userId, string $action, string $details = ''): void {
    $stmt = $pdo->prepare(
        'INSERT INTO activity_logs (user_id, action, details) VALUES (?, ?, ?)'
    );
    $stmt->execute([$userId, $action, $details]);
}
