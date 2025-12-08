<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$user = $_SESSION['user'] ?? null;
$role = $user['role'] ?? '';
$current = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
  <div class="sidebar-logo">
    <img src="/attendance_project/assets/img/logo.png" alt="logo">
    <div>AIS <div style="font-size:12px;color:#6b7280">Attendance</div></div>
  </div>

  <nav class="nav">
    <?php if ($role === 'admin'): ?>
      <a href="/attendance_project/admin/home.php" class="<?= $current==='home.php' ? 'active':'' ?>">Dashboard</a>
      <a href="/attendance_project/admin/manage_students.php" class="<?= $current==='manage_students.php' ? 'active':'' ?>">Students</a>
      <a href="/attendance_project/admin/courses.php" class="<?= $current==='courses.php' ? 'active':'' ?>">Courses</a>
      <a href="/attendance_project/admin/justifications.php" class="<?= $current==='justifications.php' ? 'active':'' ?>">Justifications</a>
      <a href="/attendance_project/admin/stats.php" class="<?= $current==='stats.php' ? 'active':'' ?>">Statistics</a>
    <?php elseif ($role === 'professor'): ?>
      <a href="/attendance_project/professor/home.php" class="<?= $current==='home.php' ? 'active':'' ?>">Home</a>
      <a href="/attendance_project/professor/session.php" class="<?= $current==='session.php' ? 'active':'' ?>">Create Session</a>
      <a href="/attendance_project/professor/summary.php" class="<?= $current==='summary.php' ? 'active':'' ?>">Attendance Summary</a>
    <?php else: ?>
      <a href="/attendance_project/student/home.php" class="<?= $current==='home.php' ? 'active':'' ?>">My Courses</a>
      <a href="/attendance_project/student/attendance.php" class="<?= $current==='attendance.php' ? 'active':'' ?>">My Attendance</a>
    <?php endif; ?>
  </nav>

  <div style="margin-top:auto;padding-top:12px">
    <?php if ($user): ?>
      <div class="small">Signed in as</div>
      <div style="margin:8px 0;font-weight:700"><?php echo htmlspecialchars($user['name'] ?? ''); ?></div>
      <a class="btn-muted" href="/attendance_project/logout.php">Logout</a>
    <?php else: ?>
      <a class="btn" href="/attendance_project/index.php">Login</a>
    <?php endif; ?>
  </div>
</div>
