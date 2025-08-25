<?php

require_once 'functions.php';
require_role(['Admin', 'HR']); // chỉ Admin hoặc HR mới được xóa

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Thiếu ID bảng lương");
}

$id = intval($_GET['id']);

// Xác nhận bảng lương tồn tại
$stmt = $conn->prepare("SELECT id FROM payrolls WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $stmt->close();
    die("Bảng lương không tồn tại");
}
$stmt->close();

// Xóa các bản ghi chi tiết lương trước
$del_items = $conn->prepare("DELETE FROM payroll_items WHERE payroll_id = ?");
$del_items->bind_param("i", $id);
$del_items->execute();
$del_items->close();

// Xóa bảng lương
$del_payroll = $conn->prepare("DELETE FROM payrolls WHERE id = ?");
$del_payroll->bind_param("i", $id);
$del_payroll->execute();
$del_payroll->close();

// Ghi log
log_action($_SESSION['user']['id'], 'delete_payroll', "payroll_id=$id");

// Quay lại trang payroll.php
header("Location: payroll.php");
exit;
