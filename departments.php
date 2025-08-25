<?php

require_once 'functions.php';
require_login();
include 'header.php';

$res = $conn->query("SELECT d.*, (SELECT COUNT(*) FROM employees e WHERE e.department_id=d.id) as emp_count FROM departments d ORDER BY d.id DESC");
?>
<h2>Danh sách phòng ban</h2>
<?php if (has_role(['Admin','HR'])): ?>
<p><a href="add_department.php">+ Thêm phòng ban</a></p>
<?php endif; ?>
<table border="1" cellpadding="6" cellspacing="0" width="100%">
<tr><th>ID</th><th>Mã</th><th>Tên</th><th>Mô tả</th><th>Số NV</th><th>Hành động</th></tr>
<?php while($r=$res->fetch_assoc()): ?>
<tr>
  <td><?= $r['id'] ?></td>
  <td><?= esc($r['code']) ?></td>
  <td><?= esc($r['name']) ?></td>
  <td><?= esc($r['description']) ?></td>
  <td><?= $r['emp_count'] ?></td>
  <td>
    <a href="edit_departments.php?id=<?= $r['id'] ?>">Sửa</a> |
    <a href="delete_department.php?id=<?= $r['id'] ?>" onclick="return confirm('Xóa?')">Xóa</a>
  </td>
</tr>
<?php endwhile; ?>
</table>
<?php include 'footer.php'; ?>
