<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'professor') {
    header("Location: ../index.php");
    exit;
}

$course_id = $_GET['course'] ?? 0;
$prof_id = $_SESSION['user']['id'];

// Verify professor owns the course
$course = $pdo->prepare("SELECT * FROM courses WHERE id = :cid AND professor_id = :pid");
$course->execute(['cid' => $course_id, 'pid' => $prof_id]);
$course = $course->fetch();

if (!$course) {
    die("Access denied.");
}

// Fetch students
$students = $pdo->query("SELECT * FROM students")->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Summary</title>

<style>
nav { background:#222; padding:10px; }
nav a { color:white; margin-right:15px; font-weight:bold; text-decoration:none; }
table { width:100%; border-collapse:collapse; margin-top:20px; }
th,td { border:1px solid black; padding:8px; text-align:center; }
</style>

</head>
<body>

<nav>
    <a href="professor_home.php">Home</a>
    <a href="logout.php" style="color:red;">Logout</a>
</nav>

<h2><?= $course['title'] ?> — Attendance Summary</h2>

<table>
<tr>
    <th>Student</th>
    <th>Present</th>
    <th>Absent</th>
    <th>Participated</th>
    <th>Attendance %</th>
</tr>

<?php foreach ($students as $stu):

    // Fetch attendance stats
    $stmt = $pdo->prepare("
        SELECT 
            SUM(CASE WHEN present = 1 THEN 1 ELSE 0 END) AS presents,
            SUM(CASE WHEN present = 0 THEN 1 ELSE 0 END) AS absents,
            SUM(participated) AS participations,
            COUNT(*) AS total
        FROM attendance a
        JOIN sessions s ON s.id = a.session_id
        WHERE a.student_id = :sid AND s.course_id = :cid
    ");
    $stmt->execute(['sid' => $stu['id'], 'cid' => $course_id]);
    $data = $stmt->fetch();

    $present = $data['presents'] ?? 0;
    $absent = $data['absents'] ?? 0;
    $part = $data['participations'] ?? 0;
    $total = $data['total'] ?? 0;

    $percent = ($total > 0) ? round(($present / $total) * 100) : 100;

?>
<tr>
    <td><?= $stu['firstname']." ".$stu['lastname'] ?></td>
    <td><?= $present ?></td>
    <td><?= $absent ?></td>
    <td><?= $part ?></td>
    <td><?= $percent ?>%</td>
</tr>

<?php endforeach; ?>
</table>

</body>
</html>
