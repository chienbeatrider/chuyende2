<?php

require_once 'functions.php';
require_login();
include 'header.php';
global $conn;


$t_emp = $conn->query("SELECT COUNT(*) AS c FROM employees")->fetch_assoc()['c'];
$t_dept = $conn->query("SELECT COUNT(*) AS c FROM departments")->fetch_assoc()['c'];

echo "<h2>Trang Chủ</h2>";
echo "<table cellpadding='8' cellspacing='0' border='1'><tr><td>Tổng nhân viên</td><td align='right'>{$t_emp}</td></tr>";
echo "<tr><td>Tổng phòng ban</td><td align='right'>{$t_dept}</td></tr></table>";


$res = $conn->query("SELECT * FROM notifications ORDER BY created_at DESC LIMIT 5");
echo "<h3>Thông báo mới</h3>";
if ($res->num_rows === 0) echo "<p>(Chưa có thông báo)</p>";
else {
    echo "<table cellpadding='6' cellspacing='0' border='1'>";
    echo "<tr><th>Tiêu đề</th><th>Nội dung</th><th>Ngày</th></tr>";
    while ($r = $res->fetch_assoc()) {
        echo "<tr><td>".esc($r['title'])."</td><td>".esc($r['content'])."</td><td>".esc($r['created_at'])."</td></tr>";
    }
    echo "</table>";
}
include 'footer.php';
