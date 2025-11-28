<?php
require_once __DIR__ . '/../includes/db_connect.php';

// Get all students
$students = $pdo->query("SELECT firstname, lastname, email FROM students")->fetchAll(PDO::FETCH_ASSOC);

// Output as CSV
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=students_export.csv");

$output = fopen("php://output", "w");

// Header row
fputcsv($output, ["First Name", "Last Name", "Email"]);

// Data rows
foreach ($students as $s) {
    fputcsv($output, [$s['firstname'], $s['lastname'], $s['email']]);
}

fclose($output);
exit;
