<?php
session_start();
require '../includes/db.php';
require '../includes/functions.php';
require_role('student');
$student = $_SESSION['user'];
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Student Home</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="layout">
  <?php include '../includes/sidebar.php'; ?>
  <div class="main">
    <?php include '../includes/header.php'; ?>

    <div class="card">
      <h2>Welcome, <?= htmlspecialchars($student['name']??'') ?></h2>
      <p class="small">Use the left menu to navigate your courses and attendance.</p>
    </div>

  </div>
</div>
</body>
</html>
