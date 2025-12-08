<?php
session_start();
require '../includes/db.php';
require '../includes/functions.php';
require_role('admin');
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id=(int)$_GET['id'];
    if ($_GET['action']==='accept') $pdo->prepare('UPDATE attendance SET justification_status="accepted" WHERE id=?')->execute([$id]);
    elseif ($_GET['action']==='reject') $pdo->prepare('UPDATE attendance SET justification_status="rejected" WHERE id=?')->execute([$id]);
    elseif ($_GET['action']==='delete') {
        $rec=$pdo->prepare('SELECT justification_file FROM attendance WHERE id=? LIMIT 1'); $rec->execute([$id]); $r=$rec->fetch(); if($r && $r['justification_file']){ $path=__DIR__.'/../'.$r['justification_file']; if(file_exists($path)) @unlink($path); } $pdo->prepare('UPDATE attendance SET justification_file=NULL, justification_status="none" WHERE id=?')->execute([$id]);
    }
    header('Location: justifications.php'); exit;
}
if (isset($_GET['export']) && $_GET['export']==='justifications') {
    $rows=[]; $stmt=$pdo->query('SELECT a.id,u.name as student,s.session_date,c.title,a.justification_file,a.justification_status FROM attendance a JOIN users u ON a.student_id=u.id JOIN sessions s ON a.session_id=s.id JOIN courses c ON s.course_id=c.id WHERE a.justification_file IS NOT NULL ORDER BY s.session_date DESC');
    while($r=$stmt->fetch()) $rows[] = [$r['id'],$r['student'],$r['session_date'],$r['title'],$r['justification_file'],$r['justification_status']];
    csv_export($rows,['id','student','date','course','file','status'],'justifications_export.csv');
}
$stmt=$pdo->query('SELECT a.id,u.name as student,s.session_date,c.title,a.justification_file,a.justification_status FROM attendance a JOIN users u ON a.student_id=u.id JOIN sessions s ON a.session_id=s.id JOIN courses c ON s.course_id=c.id WHERE a.justification_file IS NOT NULL ORDER BY s.session_date DESC');
$data=$stmt->fetchAll();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Justifications</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="layout">
  <?php include '../includes/sidebar.php'; ?>
  <div class="main">
    <?php include '../includes/header.php'; ?>

    <div class="card">
      <h2>Justifications</h2>
      <p><a class="btn" href="?export=justifications">Export CSV</a></p>
      <table class="table">
        <tr><th>ID</th><th>Student</th><th>Date</th><th>Course</th><th>File</th><th>Status</th><th>Actions</th></tr>
        <?php foreach($data as $r): ?>
        <tr>
          <td><?php echo $r['id'] ?></td>
          <td><?php echo htmlspecialchars($r['student']) ?></td>
          <td><?php echo htmlspecialchars($r['session_date']) ?></td>
          <td><?php echo htmlspecialchars($r['title']) ?></td>
          <td><?php if($r['justification_file']) echo '<a href="../'.htmlspecialchars($r['justification_file']).'" target="_blank">View</a>'; else echo '-'; ?></td>
          <td><?php echo htmlspecialchars($r['justification_status']) ?></td>
          <td>
            <a href="?action=accept&id=<?php echo $r['id'] ?>">Accept</a> |
            <a href="?action=reject&id=<?php echo $r['id'] ?>">Reject</a> |
            <a href="?action=delete&id=<?php echo $r['id'] ?>" onclick="return confirm('Remove file?');">Delete File</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>

  </div>
</div>
</body>
</html>
