<?php
require_once __DIR__ . '/../includes/db_connect.php';

if (!isset($_FILES['file'])) {
    die("No file uploaded.");
}

$file = $_FILES['file']['tmp_name'];

// Open CSV
$handle = fopen($file, "r");
if (!$handle) {
    die("Cannot open file.");
}

$imported = 0;
$skipped = 0;

// Skip first line (header)
$header = fgetcsv($handle);

while (($row = fgetcsv($handle)) !== false) {
    // Expected: Firstname, Lastname, Email
    $firstname = trim($row[0]);
    $lastname  = trim($row[1]);
    $email     = trim($row[2]);

    if ($firstname === "" || $lastname === "" || $email === "") {
        $skipped++;
        continue;
    }

    // Prevent duplicates
    $check = $pdo->prepare("SELECT id FROM students WHERE email = :em LIMIT 1");
    $check->execute(['em' => $email]);

    if ($check->rowCount() == 0) {
        // Insert new student
        $stmt = $pdo->prepare("
            INSERT INTO students (firstname, lastname, email)
            VALUES (:f, :l, :e)
        ");
        $stmt->execute([
            'f' => $firstname,
            'l' => $lastname,
            'e' => $email
        ]);

        $imported++;
    } else {
        $skipped++;
    }
}

fclose($handle);

// Redirect back to admin page
echo "<h3>Import finished</h3>";
echo "<p>Imported: $imported</p>";
echo "<p>Skipped (duplicates or invalid): $skipped</p>";
echo '<br><a href="../pages/admin_students.php">Back</a>';
