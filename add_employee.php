<?php

require_once 'functions.php';
require_role(['Admin','HR']);
include 'header.php';

$departments = $conn->query("SELECT id,name FROM departments");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emp_code = trim($_POST['emp_code'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $dob = $_POST['dob'] ?? null;
    $gender = $_POST['gender'] ?? 'Nam';
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $joined_at = $_POST['joined_at'] ?? null;
    $department_id = intval($_POST['department_id'] ?? 0) ?: null;
    $position = trim($_POST['position'] ?? '');
    $education = trim($_POST['education'] ?? '');
    $status = $_POST['status'] ?? 'active';

    $avatar = null;
    if (!empty($_FILES['avatar']['name'])) {
        if (!is_dir('uploads')) mkdir('uploads',0777,true);
        $avatar = time() . "_" . basename($_FILES['avatar']['name']);
        move_uploaded_file($_FILES['avatar']['tmp_name'], 'uploads/'.$avatar);
    }

    $stmt = $conn->prepare("INSERT INTO employees (emp_code,name,dob,gender,phone,email,address,joined_at,department_id,position,education,status,avatar) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssssssssissss", $emp_code,$name,$dob,$gender,$phone,$email,$address,$joined_at,$department_id,$position,$education,$status,$avatar);
    $stmt->execute();
    $stmt->close();

    header("Location: employees.php");
    exit;
}
?>
<h2>Thêm nhân viên</h2>
<form method="post" enctype="multipart/form-data">
<fieldset><legend>Thông tin nhân viên</legend>
<table cellpadding="6" cellspacing="0" border="0">
<tr><td>Mã NV:</td><td><input name="emp_code" required></td></tr>
<tr><td>Tên:</td><td><input name="name" required></td></tr>
<tr><td>Ngày sinh:</td><td><input type="date" name="dob"></td></tr>
<tr><td>Giới tính:</td><td>
  <select name="gender"><option value="Nam">Nam</option><option value="Nữ">Nữ</option></select>
</td></tr>
<tr><td>Phone:</td><td><input name="phone"></td></tr>
<tr><td>Email:</td><td><input name="email" type="email"></td></tr>
<tr><td>Địa chỉ:</td><td><input name="address"></td></tr>
<tr><td>Ngày vào:</td><td><input type="date" name="joined_at"></td></tr>
<tr><td>Phòng ban:</td>
    <td>
      <select name="department_id">
        <option value="">--Chọn--</option>
        <?php while($d = $departments->fetch_assoc()): ?>
          <option value="<?= $d['id'] ?>"><?= esc($d['name']) ?></option>
        <?php endwhile; ?>
      </select>
    </td>
</tr>
<tr><td>Chức vụ:</td><td><input name="position"></td></tr>
<tr><td>Trình độ:</td><td><input name="education"></td></tr>
<tr><td>Trạng thái:</td><td>
  <select name="status"><option value="active">Đang làm</option><option value="left">Nghỉ việc</option></select>
</td></tr>
<tr><td>Avatar:</td><td><input type="file" name="avatar"></td></tr>
<tr><td></td><td><button type="submit">Lưu</button> <a href="employees.php">Hủy</a></td></tr>
</table>
</fieldset>
</form>
<?php include 'footer.php'; ?>
