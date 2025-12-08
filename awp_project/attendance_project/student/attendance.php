<?php
session_start();
require '../includes/db.php';
require '../includes/functions.php';
require_role('student');
$student_id = $_SESSION['user']['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['just_file'])) {
    $attendance_id = (int)($_POST['attendance_id'] ?? 0);
    if ($attendance_id && isset($_FILES['just_file']) && $_FILES['just_file']['error'] === UPLOAD_ERR_OK) {
        $u = $_FILES['just_file']; $ext = pathinfo($u['name'], PATHINFO_EXTENSION);
        $fname = 'just_' . $attendance_id . '_' . time() . '.' . $ext; $fname = clean_filename($fname);
        $destDir = __DIR__ . '/../uploads/justifications/'; if (!is_dir($destDir)) mkdir($destDir, 0755, true);
        $full = $destDir.$fname; move_uploaded_file($u['tmp_name'], $full);
        $stmt = $pdo->prepare('UPDATE attendance SET justification_status=?, justification_file=? WHERE id=? AND student_id=?');
        $stmt->execute(['pending','uploads/justifications/'.$fname,$attendance_id,$student_id]);
        header('Location: attendance.php'); exit;
    }
}
$stmt = $pdo->prepare('SELECT a.*, s.session_date, c.title FROM attendance a JOIN sessions s ON a.session_id=s.id JOIN courses c ON s.course_id=c.id WHERE a.student_id=? ORDER BY s.session_date DESC'); $stmt->execute([$student_id]); $rows=$stmt->fetchAll();
$danger_count=0; foreach($rows as $r) if ($r['status']==='absent' && ($r['justification_status']==='none' || $r['justification_status']==='pending' || $r['justification_status']==='rejected')) $danger_count++;
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>My Attendance</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="layout">
  <?php include '../includes/sidebar.php'; ?>
  <div class="main">
    <?php include '../includes/header.php'; ?>

    <div class="card">
      <h2>My Attendance <?php if($danger_count>=3) echo '<span class="badge-danger">Danger: '.$danger_count.' absences</span>'; ?></h2>
      <table class="table">
        <tr><th>Date</th><th>Course</th><th>Status</th><th>Participation</th><th>Justification</th></tr>
        <?php foreach($rows as $r): $is_danger = ($r['status']=='absent' && ($r['justification_status']=='none' || $r['justification_status']=='pending' || $r['justification_status']=='rejected')); ?>
        <tr <?php if($is_danger) echo 'class="tr-danger"'; ?>>
          <td><?= htmlspecialchars($r['session_date'] ?? '') ?></td>
          <td><?= htmlspecialchars($r['title'] ?? '') ?></td>
          <td><?= htmlspecialchars($r['status'] ?? '') ?></td>
          <td><?= (int)($r['participation'] ?? 0) ?></td>
          <td>
            <?php if ($r['status']=='absent' && !$r['justification_file']): ?>
              <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="attendance_id" value="<?= (int)$r['id'] ?>">
                <input type="file" name="just_file" required>
                <button class="btn" type="submit">Submit</button>
              </form>
            <?php else:
              if ($r['justification_file']) {
                echo '<a href="../'.htmlspecialchars($r['justification_file']).'" target="_blank">View</a> ';
                echo '(' . htmlspecialchars($r['justification_status'] ?? '') . ')';
              } else {
                echo '-';
              }
            endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>

  </div>
</div>
</body>
</html>
