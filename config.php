<?php
// includes/config.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// DB credentials - adjust if needed
$DB_HOST = '127.0.0.1';
$DB_PORT = '3307';
$DB_NAME = 'ngo_db';
$DB_USER = 'root';
$DB_PASS = ''; // XAMPP default

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        $options
    );
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}
