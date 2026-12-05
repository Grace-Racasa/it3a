
<?php
require_once(__DIR__ . '/../../config/config.php');

requireRole(['staff', 'admin']);

// CRUD Operations
$action = $_GET['action'] ?? '';


//----------------------------------
// Update Sighting Status
//----------------------------------

if ($action === 'update') {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $id = (int)($_POST['sighting_id'] ?? 0);
        $status = $_POST['status'] ?? '';

        $allowed = [
            'Pending',
            'Verified',
            'Investigating',
            'Resolved',
            'Rejected'
        ];

        if ($id > 0 && in_array($status, $allowed, true)) {

            $sql = "
                UPDATE sightings
                SET
                    status = ?,
                    reviewed_by = ?
                WHERE sighting_id = ?
            ";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $status,
                $_SESSION['user_id'],
                $id
            ]);

            logActivity(
                $pdo,
                $_SESSION['user_id'],
                $_SESSION['user_email'],
                'sighting_status_updated',
                'success'
            );
        }

        header("Location: index.php");
        exit;
    }
}


//----------------------------------
// Fetch Sighting Reports
// Including Reporter and Location Details
//----------------------------------

$stmt = $pdo->query("
    SELECT
        s.*,
        u.full_name AS reporter_name,
        l.location_name
    FROM sightings s
    INNER JOIN users u
        ON s.reporter_id = u.user_id
    INNER JOIN locations l
        ON s.location_id = l.location_id
    ORDER BY s.created_at DESC
");

$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard</title>
</head>

<body>

    <h1>Staff Dashboard - Sighting Reports</h1>

    <p>
        Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>.
    </p>

    <!-- Sighting Reports -->

    <table border="1" cellpadding="6">

        <thead>
            <tr>
                <th>ID</th>
                <th>Reporter</th>
                <th>Dog Description</th>
                <th>Number of Dogs</th>
                <th>Location</th>
                <th>Date</th>
                <th>Status</th>
                <th>Update</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($reports as $report): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars($report['sighting_id']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($report['reporter_name']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($report['dog_description']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($report['number_of_dogs']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($report['location_name']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($report['sighting_date']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($report['status']) ?>
                    </td>

                    <td>

                        <form method="POST" action="index.php?action=update">

                            <input
                                type="hidden"
                                name="sighting_id"
                                value="<?= (int)$report['sighting_id'] ?>"
                            >

                            <select name="status">

                                <?php foreach (
                                    ['Pending', 'Verified', 'Investigating', 'Resolved', 'Rejected']
                                    as $status
                                ): ?>

                                    <option
                                        value="<?= htmlspecialchars($status) ?>"
                                        <?= $report['status'] === $status ? 'selected' : '' ?>
                                    >
                                        <?= htmlspecialchars($status) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                            <button type="submit">
                                Save
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

    <p>
        <a href="../../auth/logout.php">Logout</a>
    </p>

</body>
</html>
