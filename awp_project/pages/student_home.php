<?php
require_once __DIR__.'/../includes/db_connect.php';
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: ../index.php");
    exit;
}

$student_id = $_SESSION['user']['id'];

// Get all courses (later we will filter per student)
$courses = $pdo->query("SELECT * FROM courses")->fetchAll();

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Student Dashboard</title>

<style>
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    border: 1px solid black;
    padding: 8px;
    text-align: center;
}
</style>

</head>
<body>

<h2>Welcome <?= htmlspecialchars($_SESSION['user']['firstname']) ?></h2>

<h3>Your Courses</h3>

<table>
<tr>
    <th>Course</th>
    <th>Absences</th>
    <th>Participations</th>
    <th>Attendance %</th>
    <th>Action</th>
</tr>

<?php foreach ($courses as $c): ?>

<?php
// Count absences & participations for THIS student and THIS course
$stmt = $pdo->prepare("
    SELECT 
        SUM(CASE WHEN present = 0 THEN 1 ELSE 0 END) AS absences,
        SUM(CASE WHEN participated = 1 THEN 1 ELSE 0 END) AS participations,
        COUNT(*) AS total
    FROM attendance a
    JOIN sessions s ON s.id = a.session_id
    WHERE a.student_id = :stu AND s.course_id = :cid
");
$stmt->execute(['stu' => $student_id, 'cid' => $c['id']]);
$data = $stmt->fetch();

$abs = $data['absences'] ?? 0;
$part = $data['participations'] ?? 0;
$total = $data['total'] ?? 0;

$percent = $total > 0 ? round((($total - $abs) / $total) * 100) : 100;
?>

<tr>
    <td><?= htmlspecialchars($c['title']) ?></td>
    <td><?= $abs ?></td>
    <td><?= $part ?></td>
    <td><?= $percent ?>%</td>
    <td><a href="student_attendance.php?course=<?= $c['id'] ?>">View</a></td>
</tr>

<?php endforeach; ?>

</table>

</body>
</html>
