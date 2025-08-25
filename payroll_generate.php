<?php
require_once 'functions.php';
require_role(['Admin','HR']);
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $month = intval($_POST['month']);
    $year = intval($_POST['year']);
    $note = trim($_POST['note']);

    // Tạo bảng lương
    $stmt = $conn->prepare("INSERT INTO payrolls (month, year, note, created_at) VALUES (?,?,?,NOW())");
    $stmt->bind_param("iis", $month, $year, $note);
    $stmt->execute();
    $payroll_id = $stmt->insert_id;
    $stmt->close();

    // Tính số ngày làm việc chuẩn trong tháng (trừ T7 và CN)
    $startDate = new DateTime("$year-$month-01");
    $endDate = new DateTime("$year-$month-" . $startDate->format('t'));
    $workingDays = 0;
    for ($d = clone $startDate; $d <= $endDate; $d->modify('+1 day')) {
        if ($d->format('N') < 6) { // 1=Monday, ..., 5=Friday
            $workingDays++;
        }
    }

    // Lấy danh sách nhân viên đang làm việc
    $emps = $conn->query("SELECT id, emp_code, name, base_salary FROM employees WHERE status='active'");

    while ($e = $emps->fetch_assoc()) {
        $eid = $e['id'];
        $start = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT) . "-01";
        $end = date("Y-m-t", strtotime($start));

        // Số ngày có mặt (status = 'Đi làm')
        $daysPresent = $conn->query("
            SELECT COUNT(*) AS c 
            FROM attendance 
            WHERE employee_id = $eid 
            AND date BETWEEN '$start' AND '$end' 
            AND status = 'Đi làm'
        ")->fetch_assoc()['c'];

        // Tính lương theo ngày công chuẩn
        $base = floatval($e['base_salary']);
        $salary = round($base * ($daysPresent / $workingDays), 2);
        $allowance = 0;
        $deduction = 0;
        $net = $salary + $allowance - $deduction;

        // Lưu chi tiết lương
        $i = $conn->prepare("INSERT INTO payroll_items (payroll_id, employee_id, base_salary, days_present, allowance, deduction, net_salary) VALUES (?,?,?,?,?,?,?)");
        $i->bind_param("iiiddid", $payroll_id, $eid, $base, $daysPresent, $allowance, $deduction, $net);
        $i->execute();
        $i->close();
    }

    log_action($_SESSION['user']['id'], 'generate_payroll', "payroll_id=$payroll_id month=$month year=$year");

    header("Location: payroll.php");
    exit;
}

echo "<h2>Tao bang luong</h2>";
echo "<form method='post'><table cellpadding='6' cellspacing='0' border='0'>";
echo "<tr><td>Thang:</td><td><input name='month' type='number' min='1' max='12' value='" . date('n') . "' required></td></tr>";
echo "<tr><td>Nam:</td><td><input name='year' type='number' value='" . date('Y') . "' required></td></tr>";
echo "<tr><td>Luong:</td><td><input name='note'></td></tr>";
echo "<tr><td></td><td><button type='submit'>Tao</button></td></tr></table></form>";
include 'footer.php';
?>
