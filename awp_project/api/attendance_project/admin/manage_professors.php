<?php
session_start();
require '../includes/db.php';
require '../includes/functions.php';
require_role('admin');

// CREATE / UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    
    if ($id) {
        // UPDATE
        if ($password !== '') {
            $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, password=SHA2(?,256) WHERE id=? AND role='professor'");
            $stmt->execute([$name, $email, $password, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET name=?, email=? WHERE id=? AND role='professor'");
            $stmt->execute([$name, $email, $id]);
        }
    } else {
        // CREATE
        $stmt = $pdo->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,SHA2(?,256),'professor')");
        $stmt->execute([$name, $email, $password]);
    }

    header("Location: manage_professors.php");
    exit;
}

// DELETE
if (isset($_GET['delete'])) {
    $delete = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM users WHERE id=? AND role='professor'")->execute([$delete]);
    header("Location: manage_professors.php");
    exit;
}

// LIST
$stmt = $pdo->query("SELECT * FROM users WHERE role='professor'");
$professors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<link rel="stylesheet" href="../assets/css/style.css">
<title>Manage Professors</title>
</head>
<body>

<div class="layout">

<?php include '../includes/sidebar.php'; ?>

<div class="main">

<?php include '../includes/header.php'; ?>

<div class="card">
    <h2>Manage Professors</h2>

    <form method="post" class="card" style="margin-top: 18px;">
        <input type="hidden" name="id" id="prof-id">

        <label>Name</label>
        <input type="text" name="name" id="prof-name" required>

        <label>Email</label>
        <input type="email" name="email" id="prof-email" required>

        <label>Password (new or update)</label>
        <input type="password" name="password" id="prof-password">
        
        <button class="btn">Save</button>
        <button type="reset" class="btn-muted">Reset</button>
    </form>
</div>

<div class="card">
    <h3>Professor List</h3>

    <table class="table">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($professors as $p): ?>
        <tr>
            <td><?= $p['id']; ?></td>
            <td><?= htmlspecialchars($p['name']); ?></td>
            <td><?= htmlspecialchars($p['email']); ?></td>
            <td>
                <button class="btn-muted"
                    onclick="editProf(<?= $p['id'] ?>,'<?= addslashes($p['name']) ?>','<?= addslashes($p['email']) ?>')">
                    Edit
                </button>
                <a class="btn-muted" href="?delete=<?= $p['id'] ?>" onclick="return confirm('Delete this professor?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>
</div>

<script>
function editProf(id,name,email){
    document.getElementById("prof-id").value = id;
    document.getElementById("prof-name").value = name;
    document.getElementById("prof-email").value = email;
    document.getElementById("prof-password").value = "";
}
</script>

</div>
</div>

</body>
</html>
