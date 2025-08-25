<?php

require_once 'functions.php';
if (is_logged()) { header("Location: index.php"); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($username === '' || $password === '') $error = 'Vui lòng nhập cả tên và mật khẩu.';
    else {
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows === 1){
            $u = $res->fetch_assoc();
            
            if ($password === $u['password']) {
                $_SESSION['user'] = [
                    'id' => (int)$u['id'],
                    'username' => $u['username'],
                    'role' => $u['role']
                ];
                header("Location: index.php"); exit;
            } else $error = 'Sai mật khẩu.';
        } else $error = 'Không tìm thấy tài khoản.';
        $stmt->close();
    }
}
include 'header.php';
?>
<h2>Đăng nhập</h2>
<?php if ($error) echo "<p style='color:red'>" . esc($error) . "</p>"; ?>
<form method="post">
    <table cellpadding="6" cellspacing="0" border="0">
        <tr><td>Tên đăng nhập:</td><td><input type="text" name="username" value="<?= esc($_POST['username'] ?? '') ?>"></td></tr>
        <tr><td>Mật khẩu:</td><td><input type="password" name="password"></td></tr>
        <tr><td></td><td><button type="submit">Đăng nhập</button></td></tr>
    </table>
</form>
<?php include 'footer.php'; ?>
