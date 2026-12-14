<?php
session_start();

require_once __DIR__ . '/../functions/auth.php';
require_once __DIR__ . '/../functions/activity.php';
require_once __DIR__ . '/../functions/sessions.php';
require_once __DIR__ . '/../functions/auth.php';
require_once(__DIR__ . '/../functions/csrf.php');

define('BASE_URL','http://localhost/it3a'); // Change this if your project folder has a different name.

// ---- Google OAuth ----

define('GOOGLE_CLIENT_ID',     $_ENV['GOOGLE_CLIENT_ID']     ?? '');
define('GOOGLE_CLIENT_SECRET', $_ENV['GOOGLE_CLIENT_SECRET'] ?? '');
define('GOOGLE_REDIRECT_URI',  $_ENV['GOOGLE_REDIRECT_URI']  ?? BASE_URL . '/auth/google-callback.php');


$host = 'localhost';
$dbname = 'dog_sighting_db';
$dbuser = 'root';
$dbpass = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $dbuser,
        $dbpass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    exit('Database connection failed. Check config/config.php and database.sql.');
}