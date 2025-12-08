<?php
session_start();
require '../includes/db.php';
require '../includes/functions.php';
require_role('professor');
$pid = $_SESSION['user']['id'];
$stmt = $pdo->prepare('SELECT c.id,c.code,c.title FROM courses c JOIN course_professors cp ON c.id=cp.course_id WHERE cp.professor_id=?'); $stmt->execute([$pid]); $courses=$stmt->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Attendance Summary</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="layout">
  <?php include '../includes/sidebar.php'; ?>
  <div class="main">
    <?php include '../includes/header.php'; ?>

    <div class="card">
      <h2>Attendance Summary</h2>
      <table class="table">
        <tr><th>Course</th><th>Present</th><th>Absent</th></tr>
        <?php foreach ($courses as $c): 
          $present=$pdo->prepare('SELECT COUNT(*) FROM attendance a JOIN sessions s ON a.session_id=s.id WHERE s.course_id=? AND a.status="present"'); $present->execute([$c['id']]); $presentCount=$present->fetchColumn();
          $absent=$pdo->prepare('SELECT COUNT(*) FROM attendance a JOIN sessions s ON a.session_id=s.id WHERE s.course_id=? AND a.status="absent"'); $absent->execute([$c['id']]); $absentCount=$absent->fetchColumn();
        ?>
        <tr>
          <td><?= htmlspecialchars(((($c['code'] ? $c['code'].' - ' : '') . $c['title']) ?? '')) ?></td>
          <td><?= (int)$presentCount ?></td>
          <td><?= (int)$absentCount ?></td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>

  </div>
</div>
</body>
</html>
