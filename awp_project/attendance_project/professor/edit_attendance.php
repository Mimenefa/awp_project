<?php
session_start();
require '../includes/db.php';
require '../includes/functions.php';
require_role('professor');

$session = (int)($_GET['session'] ?? 0);
$student = (int)($_GET['student'] ?? 0);

if (!$session || !$student) { echo 'Missing'; exit; }

// load record if exists
$stmt = $pdo->prepare('SELECT * FROM attendance WHERE session_id=? AND student_id=? LIMIT 1');
$stmt->execute([$session,$student]);
$rec = $stmt->fetch(PDO::FETCH_ASSOC);

// handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? 'absent';
    $part = (int)($_POST['participation'] ?? 0);
    if ($rec) {
        $upd = $pdo->prepare('UPDATE attendance SET status=?, participation=?, updated_at=NOW() WHERE id=?');
        $upd->execute([$status,$part,$rec['id']]);
    } else {
        $ins = $pdo->prepare('INSERT INTO attendance (session_id, student_id, status, participation) VALUES (?,?,?,?)');
        $ins->execute([$session,$student,$status,$part]);
    }
    header("Location: take_attendance.php?id={$session}");
    exit;
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Edit</title>
<link rel="stylesheet" href="../assets/css/style.css"></head><body>
<div class="card" style="max-width:500px;margin:20px auto">
<h2>Edit Attendance</h2>
<form method="post">
  <label>Status
    <select name="status">
      <option value="present" <?php if($rec && $rec['status']=='present') echo 'selected'; ?>>Present</option>
      <option value="absent" <?php if(!$rec || $rec['status']=='absent') echo 'selected'; ?>>Absent</option>
    </select>
  </label>
  <label>Participation
    <input type="number" name="participation" min="0" max="5" value="<?php echo $rec['participation'] ?? 0; ?>">
  </label>
  <button class="btn" type="submit">Save</button>
  <a href="take_attendance.php?id=<?php echo $session; ?>" class="btn" style="background:#ddd;color:#000">Cancel</a>
</form>
</div>
</body></html>
