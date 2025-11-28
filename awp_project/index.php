<?php
session_start();

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db_connect.php';

$err = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'] ?? "";
    $password = $_POST['password'] ?? "";

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u LIMIT 1");
    $stmt->execute(['u' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $hash = hash('sha256', $password);

        if ($hash === $user['password_hash']) {

            $_SESSION['user'] = $user;

            if ($user['role'] === 'admin') {
                header("Location: pages/admin_home.php");
                exit;
            }
            if ($user['role'] === 'professor') {
                header("Location: pages/professor_home.php");
                exit;
            }
            header("Location: pages/student_home.php");
            exit;
        }
    }

    $err = "Invalid username or password!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>

<body>

<h2>Login</h2>

<?php if ($err): ?>
    <p style="color:red;"><?= $err ?></p>
<?php endif; ?>

<form method="POST">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>

</body>
</html>
