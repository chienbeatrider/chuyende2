<?php

require_once 'functions.php';
require_role(['Admin']);
include 'header.php';

$id = intval($_GET['id'] ?? 0);
$res = $conn->query("SELECT * FROM users WHERE id = $id");
if ($res->num_rows === 0) {
    echo "<p>Không tìm thấy user.</p>";
    include 'footer.php';
    exit();
}
$user = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $role = $_POST['role'] ?? '';
    $password = trim($_POST['password'] ?? '');

    if ($username && $role) {
        if ($password) {
            // Cập nhật cả mật khẩu
            $stmt = $conn->prepare("UPDATE users SET username=?, password=?, role=? WHERE id=?");
            $stmt->bind_param("sssi", $username, $password, $role, $id);
        } else {
            // Không đổi mật khẩu
            $stmt = $conn->prepare("UPDATE users SET username=?, role=? WHERE id=?");
            $stmt->bind_param("ssi", $username, $role, $id);
        }
        $stmt->execute();
        echo "<p style='color:green'>Cập nhật thành công!</p>";
        echo "<p><a href='users.php'>← Quay lại danh sách</a></p>";
        include 'footer.php';
        exit();
    } else {
        echo "<p style='color:red'>Vui lòng nhập đầy đủ thông tin.</p>";
    }
}
?>

<h2>Sửa user</h2>
<form method="post">
    <label>Tên đăng nhập: <input type="text" name="username" value="<?=esc($user['username'])?>"></label><br><br>
    <label>Vai trò:
        <select name="role">
            <option value="Admin" <?= $user['role']=='Admin' ? 'selected' : '' ?>>Admin</option>
            <option value="HR" <?= $user['role']=='HR' ? 'selected' : '' ?>>HR</option>
            <option value="Viewer" <?= $user['role']=='Viewer' ? 'selected' : '' ?>>Viewer</option>
        </select>
    </label><br><br>
    <label>Mật khẩu mới (để trống nếu không đổi): <input type="text" name="password"></label><br><br>
    <button type="submit">Lưu</button>
</form>

<?php include 'footer.php'; ?>
