<?php

require_once 'functions.php';
require_login();
include 'header.php';

$res = $conn->query("SELECT a.*, e.emp_code, e.name FROM attendance a JOIN employees e ON e.id=a.employee_id ORDER BY a.date DESC");
?>
<h2>Chấm công</h2>
<?php if (has_role(['Admin','HR'])): ?><p><a href="attendance_mark.php">+ Chấm công</a></p><?php endif; ?>
<table border="1" cellpadding="6" cellspacing="0" width="100%">
<tr><th>Ngày</th><th>Mã NV</th><th>Tên</th><th>Trạng thái</th><th>Ghi chú</th></tr>
<?php while($r=$res->fetch_assoc()): ?>
<tr>
<td><?= esc($r['date']) ?></td>
<td><?= esc($r['emp_code']) ?></td>
<td><?= esc($r['name']) ?></td>
<td><?= esc($r['status']) ?></td>
<td><?= esc($r['note']) ?></td>
</tr>
<?php endwhile; ?>
</table>
<?php include 'footer.php'; ?>
