
<?php
require_once __DIR__ . '/../../config/config.php';

requireRole(['reporter']);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $description = trim($_POST['dog_description'] ?? '');
    $numberOfDogs = (int)($_POST['number_of_dogs'] ?? 1);
    $location = trim($_POST['location'] ?? '');
    $sightingDate = $_POST['sighting_date'] ?? '';

    if (
        $description === '' ||
        $numberOfDogs < 1 ||
        $location === '' ||
        $sightingDate === ''
    ) {
        $error = 'Please complete all required fields.';
    } else {

        //----------------------------------
        // Save Location Description
        //----------------------------------

        $locationStmt = $pdo->prepare(
            'INSERT INTO locations (location_name)
             VALUES (?)'
        );

        $locationStmt->execute([
            $location
        ]);

        $locationId = (int)$pdo->lastInsertId();


        //----------------------------------
        // Save Dog Sighting
        //----------------------------------

        $stmt = $pdo->prepare(
            'INSERT INTO sightings
            (reporter_id, location_id, dog_description,
             number_of_dogs, sighting_date)
            VALUES (?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            $_SESSION['user_id'],
            $locationId,
            $description,
            $numberOfDogs,
            $sightingDate
        ]);

        $sightingId = (int)$pdo->lastInsertId();


        //----------------------------------
        // Log Activity
        //----------------------------------

        logActivity(
            $pdo,
            (int)$_SESSION['user_id'],
            'sighting_submitted',
            'Sighting #' . $sightingId
        );


        //----------------------------------
        // Redirect After Submission
        //----------------------------------

        header('Location: my_reports.php?submitted=1');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Submit Dog Sighting</title>
</head>

<body>

    <h1>Submit Dog Sighting</h1>

    <?php if ($error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Dog Description</label><br>
        <textarea name="dog_description" required></textarea>
        <br><br>

        <label>Number of Dogs</label><br>
        <input
            type="number"
            name="number_of_dogs"
            min="1"
            value="1"
            required
        >
        <br><br>

        <label>Location Description</label><br>
        <textarea
            name="location"
            placeholder="Describe where the dog was spotted..."
            required
        ></textarea>
        <br><br>

        <label>Date and Time of Sighting</label><br>
        <input
            type="datetime-local"
            name="sighting_date"
            required
        >
        <br><br>

        <button type="submit">Submit Report</button>

    </form>

    <p>
        <a href="index.php">Back to Dashboard</a>
    </p>

</body>
</html>
