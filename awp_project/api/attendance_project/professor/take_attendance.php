<?php
session_start();
require '../includes/db.php';
require '../includes/functions.php';
require_role('professor');
$sid=(int)($_GET['id']??0);
if(!$sid){ echo '<div class="card"><p>No session selected.</p></div>'; exit; }
$stmt=$pdo->prepare('SELECT s.*, c.title as course_title, c.id as course_id FROM sessions s JOIN courses c ON s.course_id=c.id WHERE s.id=? LIMIT 1'); $stmt->execute([$sid]); $session=$stmt->fetch(); if(!$session){ echo 'Session not found'; exit; }
$students=$pdo->prepare('SELECT DISTINCT u.id AS uid,u.name,u.matricule FROM users u JOIN students_groups sg ON u.id=sg.student_id JOIN course_groups cg ON sg.group_id=cg.group_id WHERE cg.course_id=? ORDER BY u.name'); $students->execute([$session['course_id']]); $students=$students->fetchAll(); if(count($students)===0){ $students=$pdo->prepare('SELECT u.id AS uid,u.name,u.matricule FROM users u WHERE u.role="student" ORDER BY u.name'); $students->execute(); $students=$students->fetchAll(); }
if($_SERVER['REQUEST_METHOD']==='POST'){ $pdo->prepare('DELETE FROM attendance WHERE session_id=?')->execute([$sid]); $statuses=$_POST['status']??[]; $parts=$_POST['participation']??[]; foreach($students as $st){ $uid=$st['uid']; $status = ($statuses[$uid]??'absent')==='present'?'present':'absent'; $part=(int)($parts[$uid]??0); $pdo->prepare('INSERT INTO attendance (session_id,student_id,status,participation,created_at) VALUES (?,?,?,?,NOW())')->execute([$sid,$uid,$status,$part]); } header("Location: take_attendance.php?id={$sid}"); exit; }
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Take Attendance</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="layout">
  <?php include '../includes/sidebar.php'; ?>
  <div class="main">
    <?php include '../includes/header.php'; ?>
    <div class="card">
      <h2>Take Attendance — <?= htmlspecialchars($session['course_title']??'') ?> (<?= htmlspecialchars($session['session_date']??'') ?>)</h2>
      <form method="post">
        <table class="table">
          <tr><th>#</th><th>Student</th><th>Matricule</th><th>Status</th><th>Participation</th></tr>
          <?php $i=1; foreach($students as $st): ?>
            <tr>
              <td><?= $i++ ?></td>
              <td><?= htmlspecialchars($st['name']??'') ?></td>
              <td><?= htmlspecialchars($st['matricule']??'') ?></td>
              <td>
                <label><input type="radio" name="status[<?= $st['uid'] ?>]" value="present"> Present</label>
                <label style="margin-left:8px"><input type="radio" name="status[<?= $st['uid'] ?>]" value="absent" checked> Absent</label>
              </td>
              <td><input type="number" name="participation[<?= $st['uid'] ?>]" min="0" max="5" value="0" style="width:80px"></td>
            </tr>
          <?php endforeach; ?>
        </table>
        <div style="margin-top:12px"><button class="btn" type="submit">Save Attendance</button></div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
