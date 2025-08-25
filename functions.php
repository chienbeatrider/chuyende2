<?php

if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'db.php';

function esc($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

function is_logged(){ return !empty($_SESSION['user']) && is_array($_SESSION['user']); }

function require_login(){
    if (!is_logged()){
        header("Location: login.php");
        exit;
    }
}

function has_role($roles){
    if (!is_logged()) return false;
    $roles = (array)$roles;
    return in_array($_SESSION['user']['role'], $roles, true);
}

function require_role($roles){
    require_login();
    if (!has_role($roles)){
        echo "<p>Bạn không có quyền truy cập!</p>";
        exit;
    }
}

function log_action($user_id, $action, $details = ''){
    global $conn;
    $stmt = $conn->prepare("INSERT INTO logs (user_id, action, details) VALUES (?, ?, ?)");
    if ($stmt){
        $stmt->bind_param("iss", $user_id, $action, $details);
        $stmt->execute();
        $stmt->close();
    }
}
