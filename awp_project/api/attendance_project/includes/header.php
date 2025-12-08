<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$user = $_SESSION['user'] ?? null;
?>
<div class="header">
  <div class="title">Attendance Management System</div>
  <div class="right">
    <?php if ($user): ?>
      <div class="small" style="margin-right:12px"><?php echo htmlspecialchars($user['name'] ?? ''); ?> · <?php echo htmlspecialchars($user['role'] ?? ''); ?></div>
    <?php else: ?>
      <a class="btn" href="/attendance_project/index.php">Login</a>
    <?php endif; ?>
  </div>
</div>
