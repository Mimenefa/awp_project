<?php
session_start();
require '../includes/db.php';
require '../includes/functions.php';
require_role('professor');
$pid = $_SESSION['user']['id'];
$stmt = $pdo->prepare('SELECT s.id,s.session_date,c.title FROM sessions s JOIN courses c ON s.course_id=c.id JOIN course_professors cp ON c.id=cp.course_id WHERE cp.professor_id=? ORDER BY s.session_date DESC'); $stmt->execute([$pid]); $sessions=$stmt->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Professor Home</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="layout">
  <?php include '../includes/sidebar.php'; ?>
  <div class="main">
    <?php include '../includes/header.php'; ?>

    <div class="card">
      <h2>My Sessions</h2>
      <a class="btn" href="session.php">Create New Session</a>
      <table class="table" style="margin-top:16px">
        <tr><th>Date</th><th>Course</th><th>Action</th></tr>
        <?php foreach($sessions as $s): ?>
        <tr>
          <td><?= htmlspecialchars($s['session_date'] ?? '') ?></td>
          <td><?= htmlspecialchars($s['title'] ?? '') ?></td>
          <td><a href="take_attendance.php?id=<?= (int)$s['id'] ?>">Take Attendance</a></td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>

  </div>
</div>
</body>
</html>
