<?php
require_once __DIR__.'/../includes/db_connect.php';
session_start();

// Only professor and admin can see this page
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['professor','admin'])) {
    header("Location: ../index.php");
    exit;
}

// Get all students with absence + participation counts
$sql = "
    SELECT
        u.id,
        u.firstname,
        u.lastname,
        
        -- Count ABSENCES (present=0)
        SUM(CASE WHEN a.present = 0 THEN 1 ELSE 0 END) AS absences,
        
        -- Count PARTICIPATIONS
        SUM(CASE WHEN a.participated = 1 THEN 1 ELSE 0 END) AS participations
        
    FROM users u
    LEFT JOIN attendance a ON a.student_id = u.id
    WHERE u.role = 'student'
    GROUP BY u.id
    ORDER BY u.lastname, u.firstname
";
$stmt = $pdo->query($sql);
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Attendance Summary</title>

    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            font-size: 15px;
        }

        th, td {
            border: 1px solid #444;
            padding: 8px;
            text-align: center;
        }

        .green {
            background-color: #c8f7c5;
        }
        .yellow {
            background-color: #f7f3c5;
        }
        .red {
            background-color: #f7c5c5;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>
<body>

<h2>Attendance Summary</h2>

<table id="summaryTable">
    <tr>
        <th>Student</th>
        <th>Absences</th>
        <th>Participations</th>
        <th>Status Message</th>
    </tr>

    <?php foreach ($students as $s): ?>
    <tr data-abs="<?= $s['absences'] ?>" data-part="<?= $s['participations'] ?>">
        <td><?= htmlspecialchars($s['lastname'].' '.$s['firstname']) ?></td>
        <td><?= $s['absences'] ?></td>
        <td><?= $s['participations'] ?></td>
        <td class="msg"></td>
    </tr>
    <?php endforeach; ?>
</table>

<script>
// Apply logic from Tutorial 2 using jQuery
$("#summaryTable tr").each(function(){
    let abs = parseInt($(this).attr("data-abs"));
    let msgCell = $(this).find(".msg");

    if (!isNaN(abs)) {
        if (abs <= 2) {
            $(this).addClass("green");
            msgCell.text("Excellent attendance");
        }
        else if (abs <= 4) {
            $(this).addClass("yellow");
            msgCell.text("Warning: moderate absences");
        }
        else {
            $(this).addClass("red");
            msgCell.text("CRITICAL: too many absences");
        }
    }
});
</script>

</body>
</html>
