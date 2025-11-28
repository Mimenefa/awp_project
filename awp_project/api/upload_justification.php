<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    die("Access denied.");
}

$student_id = $_SESSION['user']['id'];
$session_id = $_POST['session_id'] ?? 0;

if (!isset($_FILES['file'])) {
    die("No file uploaded.");
}

$filename = time() . "_" . basename($_FILES['file']['name']);
$target = __DIR__ . '/../uploads/' . $filename;

if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {

    $pdo->prepare("
        UPDATE attendance 
        SET justification = :f 
        WHERE session_id = :sid AND student_id = :stu
    ")->execute([
        'f'   => $filename,
        'sid' => $session_id,
        'stu' => $student_id
    ]);

    echo "<script>alert('Justification uploaded!'); window.history.back();</script>";

} else {
    echo "Upload failed.";
}
