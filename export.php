<?php
require_once 'functions.php';
require_login();

function output_bom() {
    echo "\xEF\xBB\xBF"; // BOM UTF-8
}

$type = $_GET['type'] ?? '';

if ($type === 'employees') {
    header("Content-Type: text/csv; charset=utf-8");
    header("Content-Disposition: attachment; filename=employees.csv");
    output_bom();
    echo "Mã,Tên,Email,Phone,Phòng ban,Chức vụ,Trình độ\n";
    $res = $conn->query("SELECT e.*, d.name AS dept 
                         FROM employees e 
                         LEFT JOIN departments d ON e.department_id=d.id");
    while ($r = $res->fetch_assoc()) {
        echo esc($r['emp_code']).",".
             esc($r['name']).",".
             esc($r['email']).",".
             esc($r['phone']).",".
             esc($r['dept']).",".
             esc($r['position']).",".
             esc($r['education'])."\n";
    }
    exit;
}

if ($type === 'department') {
    $did = intval($_GET['id'] ?? 0);
    header("Content-Type: text/csv; charset=utf-8");
    header("Content-Disposition: attachment; filename=department_{$did}.csv");
    output_bom();
    echo "Mã,Tên,Email,Phone,Chức vụ\n";
    $res = $conn->query("SELECT * FROM employees WHERE department_id=$did");
    while ($r = $res->fetch_assoc()) {
        echo esc($r['emp_code']).",".
             esc($r['name']).",".
             esc($r['email']).",".
             esc($r['phone']).",".
             esc($r['position'])."\n";
    }
    exit;
}

if ($type === 'payroll') {
    $pid = intval($_GET['id'] ?? 0);
    header("Content-Type: text/csv; charset=utf-8");
    header("Content-Disposition: attachment; filename=payroll_{$pid}.csv");
    output_bom();
    echo "Mã,Tên,Lương cơ bản,Ngày công,Phụ cấp,Khấu trừ,Lương thực nhận\n";
    $res = $conn->query("SELECT pi.*, e.emp_code, e.name 
                         FROM payroll_items pi 
                         JOIN employees e ON pi.employee_id=e.id 
                         WHERE pi.payroll_id=$pid");
    while ($r = $res->fetch_assoc()) {
        echo esc($r['emp_code']).",".
             esc($r['name']).",".
             $r['base_salary'].",".
             $r['days_present'].",".
             $r['allowance'].",".
             $r['deduction'].",".
             $r['net_salary']."\n";
    }
    exit;
}

echo "Invalid export type";
