<?php

require_once 'functions.php';
require_role(['Admin','HR']);
$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("DELETE FROM departments WHERE id=?");
$stmt->bind_param("i",$id); $stmt->execute(); $stmt->close();
log_action($_SESSION['user']['id'],'delete_department',"Deleted id=$id");
header("Location: departments.php"); exit;
