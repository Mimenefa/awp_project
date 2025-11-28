<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'professor') {
    header("Location: ../index.php");
    exit;
}

$session_id = $_GET['session'] ?? 0;

// Fetch session + verify ownership
$stmt = $pdo->prepare("
SELECT s.*, c.title, c.professor_id 
FROM sessions s 
JOIN courses c ON s.course_id = c.id
WHERE s.id = :sid
");
$stmt->execute(['sid' => $session_id]);
$session = $stmt->fetch();

if (!$session || $session['professor_id'] != $_SESSION['user']['id']) {
    die("Access denied.");
}

/* ----------------------------
   FETCH STUDENTS + ATTENDANCE
-----------------------------*/

// Fetch students
$students = $pdo->query("SELECT * FROM students")->fetchAll(PDO::FETCH_ASSOC);

// Fetch existing attendance
$att = $pdo->prepare("SELECT * FROM attendance WHERE session_id = :sid");
$att->execute(['sid' => $session_id]);

$existing = [];
foreach ($att->fetchAll(PDO::FETCH_ASSOC) as $a) {
    $existing[$a['student_id']] = $a;
}

/* ----------------------------
         SAVE ATTENDANCE
-----------------------------*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($students as $stu) {

        $stu_id = $stu['id'];

        $present = isset($_POST['present_'.$stu_id]) ? 1 : 0;
        $participated = isset($_POST['part_'.$stu_id]) ? 1 : 0;

        // Insert or update attendance
        $pdo->prepare("
            INSERT INTO attendance (session_id, student_id, present, participated)
            VALUES (:sid, :stu, :p, :pa)
            ON DUPLICATE KEY UPDATE
                present = VALUES(present),
                participated = VALUES(participated)
        ")->execute([
            'sid' => $session_id,
            'stu' => $stu_id,
            'p' => $present,
            'pa' => $participated
        ]);
    }

    echo "<p style='color:green;'>Attendance saved!</p>";
}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Mark Attendance</title>

<style>
table { width:100%; border-collapse:collapse; }
th,td { border:1px solid black; padding:8px; text-align:center; }
nav { background:#222; padding:10px; }
nav a { color:white; margin-right:15px; font-weight:bold; text-decoration:none; }
</style>

</head>
<body>

<nav>
    <a href="professor_home.php">Home</a>
    <a href="logout.php" style="color:red;">Logout</a>
</nav>

<h2><?= $session['title'] ?> — <?= $session['session_date'] ?></h2>

<form method="post">

<table>
<tr>
    <th>Student</th>
    <th>Present</th>
    <th>Participated</th>
</tr>

<?php foreach ($students as $stu): ?>
<tr>
    <td><?= $stu['firstname']." ".$stu['lastname'] ?></td>

    <td>
        <input type="checkbox" name="present_<?= $stu['id'] ?>"
        <?= isset($existing[$stu['id']]) && $existing[$stu['id']]['present'] == 1 ? 'checked' : '' ?>>
    </td>

    <td>
        <input type="checkbox" name="part_<?= $stu['id'] ?>"
        <?= isset($existing[$stu['id']]) && $existing[$stu['id']]['participated'] == 1 ? 'checked' : '' ?>>
    </td>
</tr>
<?php endforeach; ?>

</table>

<br>
<button>Save Attendance</button>

</form>

</body>
</html>

