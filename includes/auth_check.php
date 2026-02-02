<?php
// check if user logged in + role

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// optional role requirement
if (isset($required_role)) {
    if (($_SESSION['role'] ?? '') !== $required_role) {
        header("Location: ../index.php");
        exit;
    }
}

// simple session protection
if (!isset($_SESSION['login_ip'])) {
    $_SESSION['login_ip'] = $_SERVER['REMOTE_ADDR'] ?? '';
}
if (($_SERVER['REMOTE_ADDR'] ?? '') !== $_SESSION['login_ip']) {
    session_destroy();
    header("Location: ../auth/login.php?msg=session");
    exit;
}
?>
