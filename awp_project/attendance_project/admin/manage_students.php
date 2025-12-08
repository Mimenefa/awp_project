<?php
session_start();
require '../includes/db.php';
require '../includes/functions.php';
require_role('admin');
if (isset($_GET['delete'])) { $id=(int)$_GET['delete']; $pdo->prepare('DELETE FROM users WHERE id=? AND role="student"')->execute([$id]); header('Location: manage_students.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save_student'])) {
    $id = $_POST['id'] ?? null;
    $email = trim($_POST['email'] ?? ''); $name = trim($_POST['name'] ?? ''); $matricule = trim($_POST['matricule'] ?? ''); $phone = trim($_POST['phone'] ?? ''); $password = $_POST['password'] ?? '';
    if ($id) {
        if (!empty($password)) { $stmt=$pdo->prepare('UPDATE users SET email=?, name=?, matricule=?, phone=?, password=SHA2(?,256) WHERE id=? AND role="student"'); $stmt->execute([$email,$name,$matricule,$phone,$password,$id]); }
        else { $stmt=$pdo->prepare('UPDATE users SET email=?, name=?, matricule=?, phone=? WHERE id=? AND role="student"'); $stmt->execute([$email,$name,$matricule,$phone,$id]); }
    } else {
        $stmt=$pdo->prepare('INSERT INTO users (email,password,role,name,matricule,phone) VALUES (?,SHA2(?,256),"student",?,?,?)'); $stmt->execute([$email,$password,$name,$matricule,$phone]);
    }
    header('Location: manage_students.php'); exit;
}
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['students_csv'])) {
    if ($_FILES['students_csv']['error']===UPLOAD_ERR_OK) {
        $tmp=$_FILES['students_csv']['tmp_name'];
        if (($handle=fopen($tmp,'r'))!==FALSE) {
            $first=true;
            while (($data=fgetcsv($handle,1000,','))!==FALSE) {
                if ($first) { $first=false; continue; }
                $email=$data[0]??''; $name=$data[1]??''; $matricule=$data[2]??''; $phone=$data[3]??''; $pwd=$data[4]??'student123';
                if ($email && $name) { $stmt=$pdo->prepare('INSERT INTO users (email,password,role,name,matricule,phone) VALUES (?,SHA2(?,256),"student",?,?,?)'); try{$stmt->execute([$email,$pwd,$name,$matricule,$phone]);}catch(Exception $e){} }
            }
            fclose($handle);
        }
    }
    header('Location: manage_students.php'); exit;
}
if (isset($_GET['export']) && $_GET['export']==='students') {
    $rows=[]; $stmt=$pdo->query('SELECT email,name,matricule,phone FROM users WHERE role="student" ORDER BY name');
    while ($r=$stmt->fetch(PDO::FETCH_ASSOC)) $rows[] = [$r['email'],$r['name'],$r['matricule'],$r['phone']];
    csv_export($rows,['email','name','matricule','phone'],'students_export.csv');
}
$students = $pdo->query('SELECT * FROM users WHERE role="student" ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Manage Students</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="layout">
  <?php include '../includes/sidebar.php'; ?>
  <div class="main">
    <?php include '../includes/header.php'; ?>

    <div class="card">
      <h2>Manage Students</h2>

      <form method="post" enctype="multipart/form-data" style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div>
          <label>Email</label>
          <input name="email" id="stu_email" required>

          <label>Full name</label>
          <input name="name" id="stu_name" required>

          <label>Matricule</label>
          <input name="matricule" id="stu_matricule">

          <label>Phone</label>
          <input name="phone" id="stu_phone">

          <label>Password (for new or change)</label>
          <input name="password" id="stu_password" placeholder="Leave blank to keep current">

          <input type="hidden" name="id" id="stu_id">
          <div style="margin-top:10px">
            <button class="btn" name="save_student" type="submit">Save</button>
            <button type="button" id="stu_reset" class="btn-muted">Reset</button>
          </div>
        </div>

        <div>
          <label>Import CSV (email,name,matricule,phone,password)</label>
          <input type="file" name="students_csv" accept=".csv">
          <div style="margin-top:10px">
            <button class="btn" type="submit">Upload</button>
            <a class="btn-muted" href="?export=students" style="margin-left:8px">Export CSV</a>
          </div>
        </div>
      </form>
    </div>

    <div class="card">
      <h3>Student List</h3>
      <table class="table">
        <tr><th>ID</th><th>Email</th><th>Name</th><th>Matricule</th><th>Phone</th><th>Actions</th></tr>
        <?php foreach ($students as $s): ?>
        <tr>
          <td><?= (int)$s['id'] ?></td>
          <td><?= htmlspecialchars($s['email'] ?? '') ?></td>
          <td><?= htmlspecialchars($s['name'] ?? '') ?></td>
          <td><?= htmlspecialchars($s['matricule'] ?? '') ?></td>
          <td><?= htmlspecialchars($s['phone'] ?? '') ?></td>
          <td>
            <?php $json = json_encode(['id'=>(int)$s['id'],'email'=>$s['email']??'','name'=>$s['name']??'','matricule'=>$s['matricule']??'','phone'=>$s['phone']??'']); ?>
            <a href="#" onclick='editStudent(<?= $json; ?>);return false;'>Edit</a> |
            <a href="?delete=<?= (int)$s['id'] ?>" onclick="return confirm('Delete student?');">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>

  </div>
</div>

<script>
function editStudent(obj){
  document.getElementById('stu_id').value = obj.id;
  document.getElementById('stu_email').value = obj.email;
  document.getElementById('stu_name').value = obj.name;
  document.getElementById('stu_matricule').value = obj.matricule;
  document.getElementById('stu_phone').value = obj.phone;
  document.getElementById('stu_password').value = '';
  window.scrollTo(0,0);
}
document.getElementById('stu_reset').addEventListener('click', function(){
  document.getElementById('stu_id').value = '';
  document.getElementById('stu_email').value = '';
  document.getElementById('stu_name').value = '';
  document.getElementById('stu_matricule').value = '';
  document.getElementById('stu_phone').value = '';
  document.getElementById('stu_password').value = '';
});
</script>
</body>
</html>
