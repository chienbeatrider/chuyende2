<?php

require_once 'functions.php';
require_role(['Admin','HR']);
include 'header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'] ?? date('Y-m-d');
    if (!empty($_POST['status_single'])) {
        $emp_id = intval($_POST['employee_id']);
        $status = $_POST['status_single'];
        $note = trim($_POST['note_single'] ?? '');
        $stmt = $conn->prepare("INSERT INTO attendance (employee_id,date,status,note) VALUES (?,?,?,?)");
        $stmt->bind_param("isss",$emp_id,$date,$status,$note);
        $stmt->execute(); $stmt->close();
    } else {
        foreach ($_POST['status'] as $emp_id => $st) {
            $emp_id = intval($emp_id);
            $note = trim($_POST['note'][$emp_id] ?? '');
            $stmt = $conn->prepare("INSERT INTO attendance (employee_id,date,status,note) VALUES (?,?,?,?)");
            $stmt->bind_param("isss",$emp_id,$date,$st,$note);
            $stmt->execute(); $stmt->close();
        }
    }
    log_action($_SESSION['user']['id'],'mark_attendance',"Marked attendance for $date");
    header("Location: attendance.php"); exit;
}

$employees = $conn->query("SELECT id,emp_code,name FROM employees ORDER BY name");
?>
<h2>Chấm công</h2>
<p>Chấm công theo ngày:</p>
<form method="post" id="batch_form">
<table border="1" cellpadding="6" cellspacing="0" width="100%">
<tr><th>Mã</th><th>Tên</th><th>Trạng thái</th><th>Ghi chú</th></tr>
<?php while($e=$employees->fetch_assoc()): ?>
<tr>
  <td><?= esc($e['emp_code']) ?></td>
  <td><?= esc($e['name']) ?></td>
  <td>
    <select name="status[<?= $e['id'] ?>]">
      <option value="Đi làm">Đi làm</option>
      <option value="Nghỉ phép">Nghỉ phép</option>
      <option value="Nghỉ bệnh">Nghỉ bệnh</option>
    </select>
  </td>
  <td><input type="text" name="note[<?= $e['id'] ?>]"></td>
</tr>
<?php endwhile; ?>
</table>
<p>Ngày: <input type="date" name="date" value="<?= date('Y-m-d') ?>"> <button type="submit">Lưu cả trang</button></p>
</form>

<hr>
<h3>Chấm lẻ (chọn 1 nhân viên)</h3>
<form method="post">
<p>Nhân viên:
<select name="employee_id">
<?php
$emps = $conn->query("SELECT id,emp_code,name FROM employees ORDER BY name");
while($ee=$emps->fetch_assoc()) echo "<option value='{$ee['id']}'>".esc($ee['emp_code'])." - ".esc($ee['name'])."</option>";
?>
</select>
</p>
<p>Ngày: <input type="date" name="date" value="<?= date('Y-m-d') ?>"></p>
<p>Trạng thái:
<select name="status_single"><option value="Đi làm">Đi làm</option><option value="Nghỉ phép">Nghỉ phép</option><option value="Nghỉ bệnh">Nghỉ bệnh</option></select>
</p>
<p>Ghi chú: <input name="note_single"></p>
<p><button type="submit">Lưu</button></p>
</form>

<?php include 'footer.php'; ?>
