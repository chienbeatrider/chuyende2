<?php

require_once 'functions.php';
require_role(['Admin','HR']);
include 'header.php';
$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM employees WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$emp = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$emp){ echo "<p>Không tìm thấy</p>"; include 'footer.php'; exit; }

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

    $avatar = $emp['avatar'];
    if (!empty($_FILES['avatar']['name'])) {
        if (!is_dir('uploads')) mkdir('uploads',0777,true);
        $avatar = time() . "_" . basename($_FILES['avatar']['name']);
        move_uploaded_file($_FILES['avatar']['tmp_name'], 'uploads/'.$avatar);
    }

    $u = $conn->prepare("UPDATE employees SET emp_code=?,name=?,dob=?,gender=?,phone=?,email=?,address=?,joined_at=?,department_id=?,position=?,education=?,status=?,avatar=? WHERE id=?");
    $u->bind_param("ssssssssissssi",$emp_code,$name,$dob,$gender,$phone,$email,$address,$joined_at,$department_id,$position,$education,$status,$avatar,$id);
    $u->execute(); $u->close();

    header("Location: employees.php"); exit;
}
?>
<h2>Sửa nhân viên</h2>
<form method="post" enctype="multipart/form-data">
<fieldset><legend>Thông tin nhân viên</legend>
<table cellpadding="6" cellspacing="0" border="0">
<tr><td>Mã NV:</td><td><input name="emp_code" value="<?= esc($emp['emp_code']) ?>"></td></tr>
<tr><td>Tên:</td><td><input name="name" value="<?= esc($emp['name']) ?>"></td></tr>
<tr><td>Ngày sinh:</td><td><input type="date" name="dob" value="<?= esc($emp['dob']) ?>"></td></tr>
<tr><td>Giới tính:</td><td>
  <select name="gender">
    <option value="Nam" <?= $emp['gender']=='Nam'?'selected':'' ?>>Nam</option>
    <option value="Nữ" <?= $emp['gender']=='Nữ'?'selected':'' ?>>Nữ</option>
  </select>
</td></tr>
<tr><td>Phone:</td><td><input name="phone" value="<?= esc($emp['phone']) ?>"></td></tr>
<tr><td>Email:</td><td><input name="email" value="<?= esc($emp['email']) ?>"></td></tr>
<tr><td>Địa chỉ:</td><td><input name="address" value="<?= esc($emp['address']) ?>"></td></tr>
<tr><td>Ngày vào:</td><td><input type="date" name="joined_at" value="<?= esc($emp['joined_at']) ?>"></td></tr>
<tr><td>Phòng ban:</td>
    <td>
      <select name="department_id">
        <option value="">--Chọn--</option>
        <?php while($d=$departments->fetch_assoc()): ?>
          <option value="<?= $d['id'] ?>" <?= $emp['department_id']==$d['id']?'selected':'' ?>><?= esc($d['name']) ?></option>
        <?php endwhile; ?>
      </select>
    </td>
</tr>
<tr><td>Chức vụ:</td><td><input name="position" value="<?= esc($emp['position']) ?>"></td></tr>
<tr><td>Trình độ:</td><td><input name="education" value="<?= esc($emp['education']) ?>"></td></tr>
<tr><td>Trạng thái:</td><td>
  <select name="status"><option value="active" <?= $emp['status']=='active'?'selected':'' ?>>Đang làm</option><option value="left" <?= $emp['status']=='left'?'selected':'' ?>>Nghỉ việc</option></select>
</td></tr>
<tr><td>Avatar:</td><td><input type="file" name="avatar"> (Hiện: <?= $emp['avatar']? "<img src='uploads/".esc($emp['avatar'])."' width='80'>":"(chưa)" ?>)</td></tr>
<tr><td></td><td><button type="submit">Lưu</button> <a href="employees.php">Hủy</a></td></tr>
</table>
</fieldset>
</form>
<?php include 'footer.php'; ?>
