<?php
require_once __DIR__ . '/../includes/db_connect.php';

$id = intval($_POST['id']);

$stmt = $pdo->prepare("DELETE FROM students WHERE id = :id");
$stmt->execute(['id' => $id]);

echo "Student deleted";
