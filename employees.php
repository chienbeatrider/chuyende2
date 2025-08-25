<?php

require 'functions.php';
require_login();

$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM employees WHERE name LIKE ?";
$stmt = $conn->prepare($sql);
$like = "%$search%";
$stmt->bind_param("s", $like);
$stmt->execute();
$result = $stmt->get_result();

include 'header.php';
?>
<h2>Danh sách nhân viên</h2>

<form method="get" style="margin-bottom:10px;">
    <input name="search" value="<?= esc($search) ?>" placeholder="Tìm...">
    <button type="submit">Tìm</button>
</form>

<?php if (has_role(['Admin','HR'])): ?>
    <p><a href="add_employee.php">+ Thêm nhân viên</a> | <a href="export.php?type=employees"> Xuất danh sách Excel</a></p>
<?php endif; ?>

<table border="1" cellpadding="6" cellspacing="0" width="100%">
    <tr>
        <th>ID</th>
        <th>Tên</th>
        <th>Email</th>
        <th>Điện thoại</th>
        <th>Chức vụ</th>
        <?php if (has_role(['Admin','HR'])): ?><th>Hành động</th><?php endif; ?>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= esc($row['id']) ?></td>
        <td><a href="employee_view.php?id=<?= $row['id'] ?>"><?= esc($row['name']) ?></a></td>
        <td><?= esc($row['email']) ?></td>
        <td><?= esc($row['phone']) ?></td>
        <td><?= esc($row['position']) ?></td>
        <?php if (has_role(['Admin','HR'])): ?>
            <td>
                <a href="edit_employee.php?id=<?= $row['id'] ?>">✏ Sửa</a> |
                <a href="delete_employee.php?id=<?= $row['id'] ?>" onclick="return confirm('Xóa nhân viên này?')">🗑 Xóa</a>
            </td>
        <?php endif; ?>
    </tr>
    <?php endwhile; ?>
</table>

<?php include 'footer.php'; ?>
