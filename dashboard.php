<?php
require_once 'functions.php';
require_login();
include 'header.php';
global $conn;


$t_emp = $conn->query("SELECT COUNT(*) AS c FROM employees")->fetch_assoc()['c'];
$t_dept = $conn->query("SELECT COUNT(*) AS c FROM departments")->fetch_assoc()['c'];

echo "<h2>Dashboard</h2>";
echo "<p>Tổng nhân viên: $t_emp</p>";
echo "<p>Tổng phòng ban: $t_dept</p>";


$res = $conn->query("SELECT * FROM notifications ORDER BY created_at DESC LIMIT 5");
echo "<h3>Thông báo mới</h3><ul>";
while ($r = $res->fetch_assoc()) {
    echo "<li><b>".esc($r['title'])."</b> - ".esc($r['content'])." (".esc($r['created_at']).")</li>";
}
echo "</ul>";
include 'footer.php';
