<?php
// includes/db.php - update DB_USER/DB_PASS if needed
define('DB_HOST','127.0.0.1');
define('DB_NAME','attendance_db');
define('DB_USER','root');
define('DB_PASS','');

try {
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    echo 'Database connection failed: '.htmlspecialchars($e->getMessage());
    exit;
}
?>
