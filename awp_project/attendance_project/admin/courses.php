<?php
session_start();
require '../includes/db.php';
require '../includes/functions.php';
require_role('admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_course'])) {
    $id = $_POST['id'] ?? null; $code = trim($_POST['code'] ?? ''); $title = trim($_POST['title'] ?? ''); $desc = trim($_POST['description'] ?? ''); $prof = (int)($_POST['professor_id'] ?? 0); $groups = $_POST['groups'] ?? [];
    if ($id) {
        $pdo->prepare('UPDATE courses SET code=?, title=?, description=?, professor_id=? WHERE id=?')->execute([$code,$title,$desc,$prof,$id]);
        $pdo->prepare('DELETE FROM course_professors WHERE course_id=?')->execute([$id]);
        $pdo->prepare('INSERT INTO course_professors (course_id,professor_id) VALUES (?,?)')->execute([$id,$prof]);
        $pdo->prepare('DELETE FROM course_groups WHERE course_id=?')->execute([$id]);
        foreach($groups as $g) $pdo->prepare('INSERT INTO course_groups (course_id,group_id) VALUES (?,?)')->execute([$id,(int)$g]);
    } else {
        $pdo->prepare('INSERT INTO courses (code,title,description,professor_id) VALUES (?,?,?,?)')->execute([$code,$title,$desc,$prof]);
        $cid = $pdo->lastInsertId();
        if ($prof) $pdo->prepare('INSERT INTO course_professors (course_id,professor_id) VALUES (?,?)')->execute([$cid,$prof]);
        foreach($groups as $g) $pdo->prepare('INSERT INTO course_groups (course_id,group_id) VALUES (?,?)')->execute([$cid,(int)$g]);
    }
    header('Location: courses.php'); exit;
}
if (isset($_GET['delete'])) { $id=(int)$_GET['delete']; $pdo->prepare('DELETE FROM courses WHERE id=?')->execute([$id]); header('Location: courses.php'); exit; }
$profs = $pdo->prepare("SELECT id,name FROM users WHERE role='professor' ORDER BY name"); $profs->execute(); $profs=$profs->fetchAll(PDO::FETCH_ASSOC);
$groups = $pdo->query('SELECT * FROM groups_tbl ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
$courses = $pdo->query('SELECT c.*, cp.professor_id FROM courses c LEFT JOIN course_professors cp ON cp.course_id=c.id')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Courses</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<div class="layout">
  <?php include '../includes/sidebar.php'; ?>
  <div class="main">
    <?php include '../includes/header.php'; ?>

    <div class="card">
      <h2>Manage Courses</h2>
      <form method="post">
        <input type="hidden" name="id" id="course_id">
        <div class="form-row">
          <div class="col">
            <label>Code</label>
            <input name="code" id="course_code" placeholder="e.g. CS301">
          </div>
          <div class="col">
            <label>Title</label>
            <input name="title" id="course_title" placeholder="Course title" required>
          </div>
        </div>
        <label>Description</label>
        <textarea name="description" id="course_desc" rows="2"></textarea>

        <div style="display:flex;gap:12px;margin-top:8px;align-items:center">
          <div style="flex:1">
            <label>Professor</label>
            <select name="professor_id" id="course_prof">
              <option value="0">-- choose --</option>
              <?php foreach($profs as $p): ?>
                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div style="flex:2">
            <label>Groups (attach)</label>
            <div style="display:flex;gap:8px;flex-wrap:wrap">
              <?php foreach($groups as $g): ?>
                <label style="margin-right:8px"><input type="checkbox" name="groups[]" value="<?= $g['id'] ?>"> <?= htmlspecialchars($g['name']) ?></label>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <div style="margin-top:12px">
          <button class="btn" name="save_course" type="submit">Save Course</button>
          <button type="button" class="btn-muted" id="resetCourse">Reset</button>
        </div>
      </form>
    </div>

    <div class="card">
      <h3>Courses</h3>
      <table class="table">
        <tr><th>ID</th><th>Code</th><th>Title</th><th>Professor</th><th>Groups</th><th>Actions</th></tr>
        <?php foreach($courses as $c): 
          $prof_name = '';
          if ($c['professor_id']) {
            $p = $pdo->prepare('SELECT name FROM users WHERE id=? LIMIT 1'); $p->execute([$c['professor_id']]); $pn = $p->fetch(PDO::FETCH_ASSOC);
            $prof_name = $pn['name'] ?? '';
          }
          $gstmt = $pdo->prepare('SELECT g.name FROM course_groups cg JOIN groups_tbl g ON cg.group_id=g.id WHERE cg.course_id=?');
          $gstmt->execute([$c['id']]);
          $glist = $gstmt->fetchAll(PDO::FETCH_COLUMN);
        ?>
        <tr>
          <td><?= $c['id'] ?></td>
          <td><?= htmlspecialchars($c['code'] ?? '') ?></td>
          <td><?= htmlspecialchars($c['title']) ?></td>
          <td><?= htmlspecialchars($prof_name) ?></td>
          <td><?= htmlspecialchars(implode(', ',$glist)) ?></td>
          <td>
            <a href="#" onclick='editCourse(<?= json_encode($c) ?>);return false;'>Edit</a> |
            <a href="?delete=<?= $c['id'] ?>" onclick="return confirm('Delete course?')">Delete</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </table>
    </div>

  </div>
</div>

<script>
function editCourse(c){
  document.getElementById('course_id').value = c.id;
  document.getElementById('course_code').value = c.code ?? '';
  document.getElementById('course_title').value = c.title ?? '';
  document.getElementById('course_desc').value = c.description ?? '';
  document.getElementById('course_prof').value = c.professor_id ?? 0;
  document.querySelectorAll('input[name="groups[]"]').forEach(cb=>cb.checked=false);
}
document.getElementById('resetCourse').addEventListener('click', function(){
  document.getElementById('course_id').value = '';
  document.getElementById('course_code').value = '';
  document.getElementById('course_title').value = '';
  document.getElementById('course_desc').value = '';
  document.getElementById('course_prof').value = 0;
  document.querySelectorAll('input[name="groups[]"]').forEach(cb=>cb.checked=false);
});
</script>
</body>
</html>
