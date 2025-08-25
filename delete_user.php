<?php

require_once 'functions.php';
require_role(['Admin']);

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID không hợp lệ");
}

$id = (int)$_GET['id'];

// Không cho xóa chính mình
if ($id == $_SESSION['user']['id']) {
    die("Bạn không thể xóa chính tài khoản của mình!");
}

// Xóa user
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: users.php?msg=deleted");
    exit;
} else {
    echo "Lỗi khi xóa người dùng.";
}
?>
