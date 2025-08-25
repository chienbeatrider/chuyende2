<?php

require_once 'functions.php';
require_login();
include 'header.php';
$res = $conn->query("SELECT n.*, u.username FROM notifications n LEFT JOIN users u ON n.created_by=u.id ORDER BY n.created_at DESC");
?>
<h2>Thông báo</h2>
<?php if (has_role(['Admin','HR'])): ?><p><a href="add_notification.php">+ Tạo thông báo</a></p><?php endif; ?>
<table border="1" cellpadding="6" cellspacing="0" width="100%">
<tr><th>Tiêu đề</th><th>Nội dung</th><th>Người tạo</th><th>Ngày</th></tr>
<?php while($r=$res->fetch_assoc()): ?>
<tr>
  <td><?= esc($r['title']) ?></td>
  <td><?= nl2br(esc($r['content'])) ?></td>
  <td><?= esc($r['username']) ?></td>
  <td><?= esc($r['created_at']) ?></td>
</tr>
<?php endwhile; ?>
</table>
<?php include 'footer.php'; ?>
