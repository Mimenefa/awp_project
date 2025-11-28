<?php
require_once __DIR__.'/../includes/db_connect.php';
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role']!=='professor') {
    header('Location: ' . BASE_URL);
    exit;
}

$sid = intval($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT u.id AS student_id, u.firstname, u.lastname,
           a.present, a.participated, a.id AS attendance_id
    FROM users u
    LEFT JOIN attendance a 
        ON a.student_id = u.id AND a.session_id = :sid
    WHERE u.role = 'student'
    ORDER BY u.lastname
");
$stmt->execute(['sid' => $sid]);
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Session</title>
</head>
<body>

<h2>Attendance for Session #<?= $sid ?></h2>

<form method="post" action="/awp_project/api/save_attendance.php">
    <input type="hidden" name="session_id" value="<?= $sid ?>">

    <table border="1" cellpadding="6">
        <tr>
            <th>Student</th>
            <th>Present</th>
            <th>Participated</th>
        </tr>

        <?php foreach($rows as $r): ?>
        <tr>
            <td><?= htmlspecialchars($r['firstname'].' '.$r['lastname']) ?></td>

            <td>
                <input type="checkbox"
                       name="present[<?= $r['student_id'] ?>]"
                       <?= $r['present'] ? 'checked' : '' ?>>
            </td>

            <td>
                <input type="checkbox"
                       name="participated[<?= $r['student_id'] ?>]"
                       <?= $r['participated'] ? 'checked' : '' ?>>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <button>Save Attendance</button>
</form>

</body>
</html>
