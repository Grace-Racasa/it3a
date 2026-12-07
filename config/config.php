<?php
session_start();

require_once __DIR__ . '/../functions/auth.php';
require_once __DIR__ . '/../functions/activity.php';
require_once __DIR__ . '/../functions/sessions.php';
require_once __DIR__ . '/../functions/auth.php';

require_once(__DIR__ . '/../vendor/autoload.php');
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

define('DB_HOST',$_ENV['DB_HOST'] ?? '');
define('DB_NAME',$_ENV['DB_NAME'] ?? '');
define('DB_USER',$_ENV['DB_USER'] ?? '');
define('DB_PASS',$_ENV['DB_PASS'] ?? '');

define('BASE_URL','http://localhost/it3a'); // Change this if your project folder has a different name.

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


