<?php
require_once __DIR__ . '/../../config/config.php';

requireRole(['reporter']);
$stmt = $pdo->prepare('
    SELECT COUNT(*) 
    FROM sightings 
    WHERE reporter_id = ?
');

$stmt->execute([$_SESSION['user_id']]);
$total = (int) $stmt->fetchColumn();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Reporter Dashboard</title>
</head>

<body>

    <h1>Reporter Dashboard</h1>

    <p>
        Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>.
    </p>
    <p>
        Your submitted reports: <?= $total ?>
    </p>
    <ul>
        <li>
            <a href="reports.php">Submit a Dog Sighting</a>
        </li>
        <li>
            <a href="my_reports.php">My Reports</a>
        </li>
        <li>
            <a href="../auth/signout.php">Logout</a>
        </li>
    </ul>
</body>

</html>