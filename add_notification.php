<?php

require_once 'functions.php';
require_role(['Admin','HR']);
include 'header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $stmt = $conn->prepare("INSERT INTO notifications (title,content,created_by) VALUES (?,?,?)");
    $stmt->bind_param("ssi",$title,$content,$_SESSION['user']['id']);
    $stmt->execute(); $stmt->close();
    log_action($_SESSION['user']['id'],'add_notification',"Added $title");
    header("Location: notifications.php"); exit;
}
?>
<h2>Thêm thông báo</h2>
<form method="post">
<fieldset><legend>Thông báo mới</legend>
<table cellpadding="6" cellspacing="0" border="0">
<tr><td>Tiêu đề:</td><td><input name="title" required></td></tr>
<tr><td>Nội dung:</td><td><textarea name="content" rows="6" cols="60"></textarea></td></tr>
<tr><td></td><td><button type="submit">Lưu</button> <a href="notifications.php">Hủy</a></td></tr>
</table>
</fieldset>
</form>
<?php include 'footer.php'; ?>
