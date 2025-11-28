<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'student') {
    header("Location: ../index.php");
    exit;
}

$student_id = $_SESSION['user']['id'];
$course_id = $_GET['course'] ?? 0;

// Fetch course info
$course = $pdo->prepare("SELECT * FROM courses WHERE id = :cid");
$course->execute(['cid' => $course_id]);
$course = $course->fetch();

if (!$course) {
    die("Invalid course.");
}

// Fetch sessions + attendance for this student
$stmt = $pdo->prepare("
    SELECT s.id AS session_id, s.session_date, a.present, a.participated, a.justification
    FROM sessions s
    LEFT JOIN attendance a 
        ON a.session_id = s.id AND a.student_id = :sid
    WHERE s.course_id = :cid
    ORDER BY s.session_date
");
$stmt->execute(['sid' => $student_id, 'cid' => $course_id]);
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Your Attendance</title>

<style>
table { width:100%; border-collapse:collapse; margin-top:20px; }
th,td { border:1px solid black; padding:8px; text-align:center; }
nav { background:#222; padding:10px; }
nav a { color:white; margin-right:15px; text-decoration:none; font-weight:bold; }
</style>

</head>
<body>

<nav>
    <a href="student_home.php">Home</a>
    <a href="logout.php" style="color:red;">Logout</a>
</nav>

<h2><?= $course['title'] ?> — Attendance</h2>

<table>
<tr>
    <th>Date</th>
    <th>Present</th>
    <th>Participated</th>
    <th>Justification</th>
</tr>

<?php foreach ($sessions as $s): ?>
<tr>
    <td><?= $s['session_date'] ?></td>

    <td><?= $s['present'] === null ? '-' : ($s['present'] ? '✔' : '❌') ?></td>

    <td><?= $s['participated'] ? '✔' : '—' ?></td>

    <td>
        <?php if ($s['present'] == 0): ?>
            
            <?php if ($s['justification']): ?>
                <a href="../uploads/<?= $s['justification'] ?>" target="_blank">View File</a>
            <?php else: ?>
                <form method="POST" action="../api/upload_justification.php" enctype="multipart/form-data">
                    <input type="hidden" name="session_id" value="<?= $s['session_id'] ?>">
                    <input type="file" name="file" required>
                    <button>Upload</button>
                </form>
            <?php endif; ?>

        <?php else: ?>
            -
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>
