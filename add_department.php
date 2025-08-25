<?php

require_once 'functions.php';
require_role(['Admin','HR']);
include 'header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = trim($_POST['code'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $stmt = $conn->prepare("INSERT INTO departments (code,name,description) VALUES (?,?,?)");
    $stmt->bind_param("sss",$code,$name,$desc); $stmt->execute(); $stmt->close();
    header("Location: departments.php"); exit;
}
?>
<h2>Thêm phòng ban</h2>
<form method="post">
<fieldset><legend>Thông tin phòng ban</legend>
<table cellpadding="6" cellspacing="0" border="0">
    <tr><td>Mã PB:</td><td><input name="code"></td></tr>
    <tr><td>Tên:</td><td><input name="name" required></td></tr>
    <tr><td>Mô tả:</td><td><input name="description"></td></tr>
    <tr><td></td><td><button type="submit">Lưu</button> <a href="departments.php">Hủy</a></td></tr>
</table>
</fieldset>
</form>
<?php include 'footer.php'; ?>
