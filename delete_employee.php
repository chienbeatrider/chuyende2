<?php

require_once 'functions.php';
require_role(['Admin','HR']);
$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("DELETE FROM employees WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute(); $stmt->close();
header("Location: employees.php");
exit;
