<?php
require_once __DIR__ . '/../includes/db_connect.php';
session_start();

// TEMPORARY bypass login until your admin login works
// REMOVE LATER
// if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
//     header("Location: ../index.php");
//     exit;
// }

$students = $pdo->query("SELECT * FROM students ORDER BY lastname, firstname")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Student Management</title>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>
table { border-collapse: collapse; width: 100%; }
th, td { border: 1px solid #000; padding: 6px; text-align: center; }
</style>

</head>
<body>

<h1>Manage Students</h1>
<p>
    <a href="../api/export_students.php" target="_blank">
        <button>Export Students to Excel</button>
    </a>
</p>


<a href="admin_home.php">⬅ Back to Dashboard</a>

<h2>Student List</h2>

<table>
<tr>
    <th>ID</th>
    <th>First Name</th>
    <th>Last Name</th>
    <th>Email</th>
    <th>Action</th>
</tr>

<?php foreach ($students as $s): ?>
<tr>
    <td><?= $s['id'] ?></td>
    <td><?= htmlspecialchars($s['firstname']) ?></td>
    <td><?= htmlspecialchars($s['lastname']) ?></td>
    <td><?= htmlspecialchars($s['email']) ?></td>
    <td>
        <button class="delete-btn" data-id="<?= $s['id'] ?>">Delete</button>
    </td>
</tr>
<?php endforeach; ?>

</table>

<h2>Add Student</h2>
<h2>Import Students (CSV / Excel)</h2>

<form action="../api/import_students.php" method="POST" enctype="multipart/form-data">
    <input type="file" name="file" accept=".csv" required>
    <button type="submit">Import</button>
</form>


<form id="addStudentForm">
    <input type="text" name="firstname" placeholder="First Name" required>
    <input type="text" name="lastname" placeholder="Last Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <button type="submit">Add</button>
</form>

<script>
$(document).on("submit", "#addStudentForm", function(e){
    e.preventDefault();

    $.post("../api/add_student.php", $(this).serialize(), function(response){
        alert(response);
        location.reload();
    });
});

$(".delete-btn").click(function(){
    let id = $(this).data("id");

    $.post("../api/delete_student.php", {id:id}, function(response){
        alert(response);
        location.reload();
    });
});
</script>

</body>
</html>
