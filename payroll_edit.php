<?php
require_once 'functions.php';
require_role(['Admin','HR']);
include 'header.php';

// Lấy ID bảng lương
$payroll_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($payroll_id <= 0) {
    echo "Bảng lương không hợp lệ.";
    exit;
}

// Lấy thông tin bảng lương
$stmt = $conn->prepare("SELECT * FROM payrolls WHERE id = ?");
$stmt->bind_param("i", $payroll_id);
$stmt->execute();
$payroll = $stmt->get_result()->fetch_assoc();
if (!$payroll) {
    echo "Không tìm thấy bảng lương.";
    exit;
}

// Cập nhật dữ liệu
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['employee_id'] as $index => $employee_id) {
        $work_days = floatval($_POST['work_days'][$index]);
        $basic_salary = floatval($_POST['basic_salary'][$index]);
        $allowance = floatval($_POST['allowance'][$index]);
        $deduction = floatval($_POST['deduction'][$index]);
        $net_salary = ($basic_salary + $allowance) - $deduction;

        // Kiểm tra nếu đã tồn tại thì UPDATE, nếu chưa thì INSERT
        $check = $conn->prepare("SELECT id FROM payroll_details WHERE payroll_id = ? AND employee_id = ?");
        $check->bind_param("ii", $payroll_id, $employee_id);
        $check->execute();
        $res = $check->get_result();
        
        if ($res->num_rows > 0) {
            // Update
            $upd = $conn->prepare("UPDATE payroll_details 
                                   SET work_days=?, basic_salary=?, allowance=?, deduction=?, net_salary=? 
                                   WHERE payroll_id=? AND employee_id=?");
            $upd->bind_param("idddiii", $work_days, $basic_salary, $allowance, $deduction, $net_salary, $payroll_id, $employee_id);
            $upd->execute();
        } else {
            // Insert
            $ins = $conn->prepare("INSERT INTO payroll_details 
                                   (payroll_id, employee_id, work_days, basic_salary, allowance, deduction, net_salary) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?)");
            $ins->bind_param("iiidddi", $payroll_id, $employee_id, $work_days, $basic_salary, $allowance, $deduction, $net_salary);
            $ins->execute();
        }
    }
    echo "<p style='color:green'>Đã lưu dữ liệu thành công!</p>";
}

// Lấy danh sách nhân sự kèm dữ liệu lương
$sql = "SELECT e.id, e.name, e.position, 
               IFNULL(p.work_days, 0) AS work_days, 
               IFNULL(p.basic_salary, 0) AS basic_salary, 
               IFNULL(p.allowance, 0) AS allowance, 
               IFNULL(p.deduction, 0) AS deduction
        FROM employees e
        LEFT JOIN payroll_details p 
        ON e.id = p.employee_id AND p.payroll_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $payroll_id);
$stmt->execute();
$employees = $stmt->get_result();
?>

<h2>Chỉnh sửa bảng lương: Tháng <?php echo $payroll['month'] ?>/<?php echo $payroll['year']; ?></h2>

<form method="post">
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Nhân viên</th>
        <th>Chức vụ</th>
        <th>Ngày công</th>
        <th>Lương cơ bản</th>
        <th>Phụ cấp</th>
        <th>Khấu trừ</th>
    </tr>
    <?php while ($row = $employees->fetch_assoc()) { ?>
    <tr>
        <td>
            <?php echo htmlspecialchars($row['name']); ?>
            <input type="hidden" name="employee_id[]" value="<?php echo $row['id']; ?>">
        </td>
        <td><?php echo htmlspecialchars($row['position']); ?></td>
        <td><input type="number" name="work_days[]" value="<?php echo $row['work_days']; ?>" step="0.5"></td>
        <td><input type="number" name="basic_salary[]" value="<?php echo $row['basic_salary']; ?>" step="0.01"></td>
        <td><input type="number" name="allowance[]" value="<?php echo $row['allowance']; ?>" step="0.01"></td>
        <td><input type="number" name="deduction[]" value="<?php echo $row['deduction']; ?>" step="0.01"></td>
    </tr>
    <?php } ?>
</table>
<br>
<button type="submit">Lưu thay đổi</button>
</form>

<?php include 'footer.php'; ?>
