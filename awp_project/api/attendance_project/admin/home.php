<?php
session_start();
require '../includes/db.php';
require '../includes/functions.php';
require_role('admin');
$total_students = $pdo->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
$total_courses = $pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn();
$total_sessions = $pdo->query('SELECT COUNT(*) FROM sessions')->fetchColumn();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Admin - Dashboard</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="layout">
  <?php include '../includes/sidebar.php'; ?>
  <div class="main">
    <?php include '../includes/header.php'; ?>

    <div class="card">
      <div style="display:flex;gap:18px;align-items:center;justify-content:space-between">
        <div>
          <h2>Welcome back, <?php echo htmlspecialchars($_SESSION['user']['name'] ?? ''); ?></h2>
          <div class="small">Overview of system</div>
        </div>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:18px">
      <div class="card">
        <div class="small">Students</div>
        <div style="font-size:24px;font-weight:700;margin-top:8px"><?php echo (int)$total_students ?></div>
      </div>
      <div class="card">
        <div class="small">Courses</div>
        <div style="font-size:24px;font-weight:700;margin-top:8px"><?php echo (int)$total_courses ?></div>
      </div>
      <div class="card">
        <div class="small">Sessions</div>
        <div style="font-size:24px;font-weight:700;margin-top:8px"><?php echo (int)$total_sessions ?></div>
      </div>
    </div>

  </div>
</div>
</body>
</html>
