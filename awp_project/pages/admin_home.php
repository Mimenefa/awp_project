<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Home Page</title>
    <meta charset="UTF-8">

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

<h2>Welcome, Admin</h2>

<p>Select an action from the menu.</p>

</body>
</html>
