<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function is_logged_in() { return isset($_SESSION['user']); }

function require_role($role) {
    if (!is_logged_in() || ($_SESSION['user']['role'] ?? '') !== $role) {
        header('Location: /attendance_project/index.php');
        exit;
    }
}

function clean_filename($name) { return preg_replace('/[^A-Za-z0-9_.-]/', '_', $name); }

function csv_export($rows, $headers, $filename='export.csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="'.$filename.'"');
    $out = fopen('php://output', 'w');
    fputcsv($out, $headers);
    foreach($rows as $r) fputcsv($out, $r);
    fclose($out);
    exit;
}
?>
