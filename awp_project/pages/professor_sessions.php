<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'professor') {
    header("Location: ../index.php");
    exit;
}

$prof_id = $_SESSION['user']['id'];
$course_id = $_GET['course'] ?? 0;

// Ensure professor owns this course
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = :cid AND professor_id = :pid");
$stmt->execute(['cid' => $course_id, 'pid' => $prof_id]);
$course = $stmt->fetch();

if (!$course) {
    die("Access denied.");
}

// Fetch sessions
$sessions = $pdo->prepare("SELECT * FROM sessions WHERE course_id = :cid ORDER BY session_date DESC");
$sessions->execute(['cid' => $course_id]);
$s_list = $sessions->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Sessions</title>

<style>
nav { background:#222; padding:10px; }
nav a { color:white; margin-right:15px; text-decoration:none; font-weight:bold; }
nav a:hover { text-decoration:underline; }
table { width:100%; border-collapse:collapse; margin-top:20px; }
th,td { border:1px solid black; padding:8px; text-align:center; }
</style>

</head>
<body>

<nav>
    <a href="professor_home.php">Home</a>
    <a href="logout.php" style="color:red;">Logout</a>
</nav>

<h2><?= $course['title'] ?> — Sessions</h2>
<p><a href="professor_summary.php?course=<?= $course_id ?>">View Summary</a></p>


<table>
<tr>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php foreach ($s_list as $s): ?>
<tr>
    <td><?= $s['session_date'] ?></td>
    <td>
        <a href="professor_attendance.php?session=<?= $s['id'] ?>">Mark Attendance</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>
