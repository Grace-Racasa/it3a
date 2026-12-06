
<?php
require_once __DIR__ . '/../../config/config.php';

requireRole(['reporter']);

$stmt = $pdo->prepare(
    'SELECT
        s.*,
        l.location_name
     FROM sightings s
     INNER JOIN locations l
        ON l.location_id = s.location_id
     WHERE s.reporter_id = ?
     ORDER BY s.created_at DESC'
);

$stmt->execute([$_SESSION['user_id']]);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Reports</title>
</head>

<body>

    <h1>My Dog Sighting Reports</h1>

    <?php if (isset($_GET['submitted'])): ?>
        <p>Your report was submitted.</p>
    <?php endif; ?>

    <table border="1" cellpadding="6">

        <tr>
            <th>ID</th>
            <th>Dog Description</th>
            <th>Number of Dogs</th>
            <th>Location</th>
            <th>Date Seen</th>
            <th>Status</th>
        </tr>

        <?php foreach ($reports as $r): ?>

            <tr>

                <td>
                    <?= (int)$r['sighting_id'] ?>
                </td>

                <td>
                    <?= htmlspecialchars($r['dog_description']) ?>
                </td>

                <td>
                    <?= (int)$r['number_of_dogs'] ?>
                </td>

                <td>
                    <?= htmlspecialchars($r['location_name']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($r['sighting_date']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($r['status']) ?>
                </td>

            </tr>

        <?php endforeach; ?>

    </table>

    <p>
        <a href="index.php">Back to dashboard</a>
    </p>

</body>
</html>
