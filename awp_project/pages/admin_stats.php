<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

require_once __DIR__ . '/../includes/db_connect.php';

// Count total students
$students = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();

// Count total courses
$courses = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();

// Count attendance records
$attendance = $pdo->query("SELECT COUNT(*) FROM attendance")->fetchColumn();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Statistics</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
    </style>

</head>
<body>

<nav>
    <a href="admin_home.php">Home</a>
    <a href="admin_students.php">Manage Students</a>
    <a href="admin_stats.php">Statistics</a>
    <a href="logout.php" style="color:red;">Logout</a>
</nav>

<h2>Statistics</h2>

<canvas id="statsChart" width="400" height="200"></canvas>

<script>
const ctx = document.getElementById('statsChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Students', 'Courses', 'Attendance Records'],
        datasets: [{
            label: 'Counts',
            data: [<?= $students ?>, <?= $courses ?>, <?= $attendance ?>],
        }]
    }
});
</script>

</body>
</html>
