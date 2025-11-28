<?php
require_once __DIR__.'/../includes/db_connect.php';
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role']!=='professor') {
    http_response_code(403);
    echo "Forbidden";
    exit;
}

$session_id = intval($_POST['session_id'] ?? 0);
$present = $_POST['present'] ?? [];
$participated = $_POST['participated'] ?? [];

// list all students
$stmt = $pdo->query("SELECT id FROM users WHERE role='student'");
$students = $stmt->fetchAll(PDO::FETCH_COLUMN);

foreach ($students as $stu_id) {
    $is_present = isset($present[$stu_id]) ? 1 : 0;
    $is_part = isset($participated[$stu_id]) ? 1 : 0;

    $chk = $pdo->prepare("SELECT id FROM attendance WHERE session_id=:sid AND student_id=:uid");
    $chk->execute(['sid'=>$session_id, 'uid'=>$stu_id]);
    $found = $chk->fetchColumn();

    if ($found) {
        $upd = $pdo->prepare("UPDATE attendance 
                              SET present=:p, participated=:pa 
                              WHERE id=:id");
        $upd->execute([
            'p'=>$is_present,
            'pa'=>$is_part,
            'id'=>$found
        ]);
    } else {
        $ins = $pdo->prepare("INSERT INTO attendance 
            (session_id, student_id, present, participated) 
            VALUES (:sid, :uid, :p, :pa)");
        $ins->execute([
            'sid'=>$session_id,
            'uid'=>$stu_id,
            'p'=>$is_present,
            'pa'=>$is_part
        ]);
    }
}

header("Location: ".$_SERVER['HTTP_REFERER']);
