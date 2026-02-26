<?php
require_once __DIR__ . '/../includes/config.php';
$u = 'admin';
$pw = 'admin123';
$hash = password_hash($pw, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare('INSERT INTO admins (username,password) VALUES (?,?)');
    $stmt->execute([$u,$hash]);
    echo "Admin created: $u / $pw";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
