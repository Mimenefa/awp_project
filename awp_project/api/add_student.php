<?php
require_once __DIR__ . '/../includes/db_connect.php';

$fn = trim($_POST['firstname']);
$ln = trim($_POST['lastname']);
$em = trim($_POST['email']);

$stmt = $pdo->prepare("INSERT INTO students (firstname, lastname, email) VALUES (:fn, :ln, :em)");
$stmt->execute([
    'fn' => $fn,
    'ln' => $ln,
    'em' => $em
]);

echo "Student added successfully";
