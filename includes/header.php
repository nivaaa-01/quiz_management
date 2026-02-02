<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

$BASE = (function () {
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    $needle = '/quiz_management/';
    $pos = strpos($script, $needle);
    if ($pos !== false) {
        return substr($script, 0, $pos) . $needle; // keeps /~username/ part if present
    }
    // fallback: best effort
    return rtrim(dirname($script), '/') . '/';
})(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($page_title) ? e($page_title) : 'Quiz Management'; ?></title>
    <link rel="stylesheet" href="<?php echo $BASE; ?>css/style.css">
    <script>window.APP_BASE = {"base": <?php echo json_encode($BASE); ?>};</script>
</head>
<body>

<div class="topbar">
    <div class="container topbar-inner">

        <div class="brand">
            <a href="<?php echo $BASE; ?>index.php">🎀 Quiz Management</a>
        </div>

        <div class="nav">
            <?php if (isset($_SESSION['user_id'])): ?>
                <span class="nav-user">Hi, <?php echo e($_SESSION['name']); ?></span>

                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="<?php echo $BASE; ?>admin/dashboard.php">Admin</a>
                <?php else: ?>
                    <a href="<?php echo $BASE; ?>student/dashboard.php">Student</a>
                <?php endif; ?>

                <a class="btn-link" href="<?php echo $BASE; ?>auth/logout.php">Logout</a>
            <?php else: ?>
                <a href="<?php echo $BASE; ?>auth/login.php">Login</a>
                <a href="<?php echo $BASE; ?>auth/register.php">Register</a>
            <?php endif; ?>
        </div>

    </div>
</div>

<div class="container">
