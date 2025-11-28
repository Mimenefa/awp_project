<?php
session_start();
require_once __DIR__ . '/../includes/db_connect.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'professor') {
    header("Location: ../index.php");
    exit;
}

$prof_id = $_SESSION['user']['id'];

// Fetch courses assigned to this professor
$stmt = $pdo->prepare("SELECT * FROM courses WHERE professor_id = :pid");
$stmt->execute(['pid' => $prof_id]);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Professor Dashboard</title>

<style>
nav {
    background: #222;
    padding: 10px;
}
nav a {
    color: white;
    margin-right: 15px;
    text-decoration: none;
    font-weight: bold;
}
nav a:hover {
    text-decoration: underline;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
th, td {
    border: 1px solid black;
    padding: 8px;
    text-align: center;
}
</style>

</head>
<body>

<nav>
    <a href="professor_home.php">Home</a>
    <a href="logout.php" style="color:red;">Logout</a>
</nav>

<h2>Welcome Professor <?= htmlspecialchars($_SESSION['user']['firstname']) ?></h2>

<h3>Your Courses</h3>

<table>
<tr>
    <th>Code</th>
    <th>Course</th>
    <th>Group</th>
    <th>Actions</th>
</tr>

<?php foreach ($courses as $c): ?>
<tr>
    <td><?= $c['code'] ?></td>
    <td><?= $c['title'] ?></td>
    <td><?= $c['group_name'] ?></td>
    <td>
        <a href="professor_sessions.php?course=<?= $c['id'] ?>">Sessions</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>
