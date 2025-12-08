<?php
session_start();
require '../includes/db.php';
require '../includes/functions.php';
require_role('admin');
$stmt = $pdo->query("SELECT u.name, COALESCE(SUM(a.status='absent'),0) AS absences FROM users u LEFT JOIN attendance a ON u.id=a.student_id WHERE u.role='student' GROUP BY u.id ORDER BY absences DESC");
$data = $stmt->fetchAll(); $labels=[]; $values=[]; foreach($data as $d){ $labels[]=$d['name']; $values[]=(int)$d['absences']; }
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Statistics</title><link rel="stylesheet" href="../assets/css/style.css"><script src="https://cdn.jsdelivr.net/npm/chart.js"></script></head>
<body>
<div class="layout">
  <?php include '../includes/sidebar.php'; ?>
  <div class="main">
    <?php include '../includes/header.php'; ?>

    <div class="card">
      <h2>Absences per student</h2>
      <div style="max-width:900px;margin-top:12px">
        <canvas id="absChart" height="120"></canvas>
      </div>
    </div>

    <div class="card">
      <h3>Details</h3>
      <table class="table">
        <tr><th>Student</th><th>Absences</th></tr>
        <?php foreach($data as $d): ?>
        <tr>
          <td><?= htmlspecialchars($d['name'] ?? '') ?></td>
          <td><?= (int)$d['absences'] ?></td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>

  </div>
</div>

<script>
const labels = <?php echo json_encode($labels); ?>;
const values = <?php echo json_encode($values); ?>;
const ctx = document.getElementById('absChart').getContext('2d');
new Chart(ctx, { type: 'bar', data: { labels: labels, datasets:[{label:'Absences',data:values,borderWidth:1}] }, options:{scales:{y:{beginAtZero:true,stepSize:1}}} });
</script>
</body>
</html>
