<?php

if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'functions.php';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Quản lý nhân sự</title>
</head>
<body>
<table width="100%" cellpadding="8" cellspacing="0" border="0" bgcolor="#F4F4F4">
<tr>
    <td>
        <h1 style="margin:0; padding:0">Hệ thống Quản lý nhân sự</h1>
        <div style="font-size:90%;">Quản trị nội bộ</div>
    </td>
    <td align="right" valign="top">
        <?php if (is_logged()): ?>
            <div>
                Xin chào: <b><?= esc($_SESSION['user']['username']) ?></b>
                (<?= esc($_SESSION['user']['role']) ?>)
            </div>
            <div>
                <a href="index.php">Trang chủ</a> |
                <a href="employees.php">Nhân viên</a> |
                <a href="departments.php">Phòng ban</a> |
                <a href="attendance.php">Chấm công</a> |
                <a href="notifications.php">Thông báo</a>
                <?php if (has_role(['Admin','HR'])): ?>
                    | <a href="payroll.php">Quản lý lương</a>
                <?php endif; ?>
                <?php if (has_role(['Admin'])): ?>
                    | <a href="users.php">Người dùng</a>
                <?php endif; ?>
                | <a href="logout.php">Đăng xuất</a>
            </div>
        <?php else: ?>
            <a href="login.php">Đăng nhập</a>
        <?php endif; ?>
    </td>
</tr>
</table>
<hr>
