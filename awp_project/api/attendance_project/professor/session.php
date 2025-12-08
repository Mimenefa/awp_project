<?php
session_start();
require '../includes/db.php';
require '../includes/functions.php';
require_role('professor');
$pid = $_SESSION['user']['id'];
$stmt=$pdo->prepare('SELECT c.id,c.title FROM courses c JOIN course_professors cp ON c.id=cp.course_id WHERE cp.professor_id=?'); $stmt->execute([$pid]); $courses=$stmt->fetchAll();
if ($_SERVER['REQUEST_METHOD']==='POST') { $course_id=(int)($_POST['course_id']??0); $date=$_POST['date']??date('Y-m-d'); if($course_id){ $ins=$pdo->prepare('INSERT INTO sessions (course_id, session_date) VALUES (?,?)'); $ins->execute([$course_id,$date]); header('Location: home.php'); exit; } }
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Create Session</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="layout">
  <?php include '../includes/sidebar.php'; ?>
  <div class="main">
    <?php include '../includes/header.php'; ?>

    <div class="card">
      <h2>Create Session</h2>
      <form method="post">
        <label>Course</label>
        <select name="course_id" required>
          <option value="">-- select --</option>
          <?php foreach($courses as $c): ?>
            <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['title'] ?? '') ?></option>
          <?php endforeach; ?>
        </select>
        <label>Date</label>
        <input type="date" name="date" value="<?= date('Y-m-d') ?>">
        <div style="margin-top:12px"><button class="btn" type="submit">Create</button></div>
      </form>
    </div>

  </div>
</div>
</body>
</html>
