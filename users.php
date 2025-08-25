<?php

require_once 'functions.php';
require_role(['Admin']);
include 'header.php';

// Lấy danh sách người dùng
$res = $conn->query("SELECT id, username, role FROM users");

echo "<h2>Quản lý người dùng</h2>";
echo "<p><a href='add_user.php'>+ Thêm user</a></p>";
echo "<table border='1' cellpadding='6' cellspacing='0'>";
echo "<tr><th>ID</th><th>Username</th><th>Role</th><th>Hành động</th></tr>";

while ($r = $res->fetch_assoc()) {
    echo "<tr>
        <td>{$r['id']}</td>
        <td>" . esc($r['username']) . "</td>
        <td>" . esc($r['role']) . "</td>
        <td>
            <a href='edit_user.php?id={$r['id']}'>Sửa</a> | 
            <a href='delete_user.php?id={$r['id']}' onclick=\"return confirm('Bạn có chắc muốn xóa người dùng này?');\">Xóa</a>
        </td>
    </tr>";
}

echo "</table>";
include 'footer.php';
?>
