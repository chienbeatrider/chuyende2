<?php

require_once 'functions.php';
require_login();
include 'header.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT e.*, d.name as dept FROM employees e LEFT JOIN departments d ON e.department_id=d.id WHERE e.id=?");
$stmt->bind_param("i",$id); $stmt->execute(); $emp=$stmt->get_result()->fetch_assoc(); $stmt->close();
if (!$emp){ echo "<p>Không tìm thấy</p>"; include 'footer.php'; exit; }
?>
<h2>Chi tiết nhân viên</h2>
<table cellpadding="6" cellspacing="0" border="1">
<tr><td><b>Mã</b></td><td><?= esc($emp['emp_code']) ?></td></tr>
<tr><td><b>Tên</b></td><td><?= esc($emp['name']) ?></td></tr>
<tr><td><b>Ngày sinh</b></td><td><?= esc($emp['dob']) ?></td></tr>
<tr><td><b>Giới tính</b></td><td><?= esc($emp['gender']) ?></td></tr>
<tr><td><b>Phone</b></td><td><?= esc($emp['phone']) ?></td></tr>
<tr><td><b>Email</b></td><td><?= esc($emp['email']) ?></td></tr>
<tr><td><b>Địa chỉ</b></td><td><?= esc($emp['address']) ?></td></tr>
<tr><td><b>Ngày vào</b></td><td><?= esc($emp['joined_at']) ?></td></tr>
<tr><td><b>Phòng ban</b></td><td><?= esc($emp['dept']) ?></td></tr>
<tr><td><b>Chức vụ</b></td><td><?= esc($emp['position']) ?></td></tr>
<tr><td><b>Trình độ</b></td><td><?= esc($emp['education']) ?></td></tr>
<tr><td><b>Trạng thái</b></td><td><?= esc($emp['status']) ?></td></tr>
<tr><td><b>Avatar</b></td><td><?= $emp['avatar']? "<img src='uploads/".esc($emp['avatar'])."' width='120'>":"(chưa có)" ?></td></tr>
</table>
<p><a href="employees.php">← Quay lại</a></p>
<?php include 'footer.php'; ?>
