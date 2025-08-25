<?php

require_once 'functions.php';
require_role(['Admin','HR']);
include 'header.php';
$id = intval($_GET['id'] ?? 0);
$dept = $conn->query("SELECT * FROM departments WHERE id=$id")->fetch_assoc();
if (!$dept){ echo "<p>Không tìm thấy</p>"; include 'footer.php'; exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['code'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $stmt = $conn->prepare("UPDATE departments SET code=?,name=?,description=? WHERE id=?");
    $stmt->bind_param("sssi",$code,$name,$desc,$id); $stmt->execute(); $stmt->close();
    log_action($_SESSION['user']['id'],'edit_department',"Edited $name");
    header("Location: departments.php"); exit;
}
?>
<h2>Sửa phòng ban</h2>
<form method="post">
<fieldset><legend>Thông tin phòng ban</legend>
<table cellpadding="6" cellspacing="0" border="0">
    <tr><td>Mã PB:</td><td><input name="code" value="<?= esc($dept['code']) ?>"></td></tr>
    <tr><td>Tên:</td><td><input name="name" value="<?= esc($dept['name']) ?>"></td></tr>
    <tr><td>Mô tả:</td><td><input name="description" value="<?= esc($dept['description']) ?>"></td></tr>
    <tr><td></td><td><button type="submit">Lưu</button> <a href="departments.php">Hủy</a></td></tr>
</table>
</fieldset>
</form>
<?php include 'footer.php'; ?>
