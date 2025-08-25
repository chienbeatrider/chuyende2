<?php
require_once 'functions.php';
require_role(['Admin', 'HR']);
include 'header.php';

echo "<h2>Quản lý lương</h2>";
echo "<p><a href='payroll_generate.php'>+ Tạo bảng lương mới</a></p>";

// Lấy danh sách bảng lương
$res = $conn->query("SELECT * FROM payrolls ORDER BY year DESC, month DESC");

echo "<table border='1' cellpadding='6' cellspacing='0' width='100%'>";
echo "<tr>
        <th>ID</th>
        <th>Tháng</th>
        <th>Ghi chú</th>
        <th>Ngày tạo</th>
        <th>Hành động</th>
      </tr>";

while ($r = $res->fetch_assoc()) {
    echo "<tr>
        <td>{$r['id']}</td>
        <td>{$r['month']}/{$r['year']}</td>
        <td>" . esc($r['note']) . "</td>
        <td>{$r['created_at']}</td>
        <td>
            <a href='payroll_edit.php?id={$r['id']}'>✏ Sửa</a> | 
            <a href='export.php?type=payroll&id={$r['id']}'>⬇ Xuất Excel</a> | 
            <a href='payroll_delete.php?id={$r['id']}' onclick=\"return confirm('Bạn có chắc muốn xóa bảng lương này?');\">🗑 Xóa</a>
        </td>
    </tr>";
}

echo "</table>";
include 'footer.php';
?>
