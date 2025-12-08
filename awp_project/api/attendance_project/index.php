<?php
session_start();
require 'includes/db.php';
$err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($email && $password) {
        $stmt = $pdo->prepare('SELECT id,email,role,name,password FROM users WHERE email=? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && hash('sha256',$password) === $user['password']) {
            $_SESSION['user'] = ['id'=>$user['id'],'email'=>$user['email'],'role'=>$user['role'],'name'=>$user['name']];
            if ($user['role']==='admin') header('Location: admin/home.php');
            elseif ($user['role']==='professor') header('Location: professor/home.php');
            else header('Location: student/home.php');
            exit;
        } else $err='Invalid credentials';
    } else $err='Please fill both fields';
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="login-wrapper">
  <div class="login-card">
    <img class="logo-large" src="assets/img/logo.png" alt="logo">
    <div class="login-title">Attendance System</div>
    <?php if($err): ?><div style="color:#e74c3c;margin-bottom:8px"><?php echo htmlspecialchars($err); ?></div><?php endif; ?>
    <form method="post">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <div style="display:flex;gap:10px;justify-content:center;margin-top:10px">
        <button class="btn" type="submit">Login</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>
