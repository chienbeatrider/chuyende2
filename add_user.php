<?php

require_once 'functions.php';
require_role(['Admin']);
include 'header.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'] ?? 'User';
    $stmt = $conn->prepare("INSERT INTO users (username,password,role) VALUES (?,?,?)");
    $stmt->bind_param("sss",$username,$password,$role);
    $stmt->execute();
    $stmt->close();
    header("Location: users.php"); exit;
}
?>
<h2>Thêm user</h2>
<form method="post">
<table cellpadding="6" cellspacing="0" border="0">
<tr><td>Username:</td><td><input name="username" required></td></tr>
<tr><td>Password:</td><td><input name="password" required></td></tr>
<tr><td>Role:</td><td>
    <select name="role"><option>Admin</option><option>HR</option><option>User</option></select>
</td></tr>
<tr><td></td><td><button type="submit">Thêm</button> <a href="users.php">Hủy</a></td></tr>
</table>
</form>
<?php include 'footer.php'; ?>
