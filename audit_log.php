<?php

require_once 'functions.php';
require_role(['Admin']);
include 'header.php';

$res = $conn->query("SELECT a.*, u.username FROM logs a LEFT JOIN users u ON a.user_id=u.id ORDER BY a.id DESC LIMIT 500");
echo "<h2>Lịch sử hoạt động</h2>";
echo "<table border=1 cellpadding=6 cellspacing=0><tr><th>ID</th><th>Thời gian</th><th>User</th><th>Action</th><th>Detail</th></tr>";
while($r=$res->fetch_assoc()){
    echo "<tr><td>".esc($r['id'])."</td><td>".esc($r['created_at'] ?? $r['created_at'])."</td><td>".esc($r['username'])."</td><td>".esc($r['action'])."</td><td>".esc($r['details'] ?? $r['details'])."</td></tr>";
}
echo "</table>";
include 'footer.php';
