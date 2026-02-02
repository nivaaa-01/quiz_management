<?php
session_start();
$page_title = "Login";
include "../config/database.php";
include "../includes/header.php";

$email = "";
$error = "";
$msg = $_GET['msg'] ?? "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";

    if ($email === "" || $password === "") {
        $error = "Please enter email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user) {
            $error = "Account not found.";
        } elseif (!password_verify($password, $user['password_hash'])) {
            $error = "Wrong password.";
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['login_ip'] = $_SERVER['REMOTE_ADDR'] ?? '';

            if ($user['role'] === 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../student/dashboard.php");
            }
            exit;
        }
    }
}
?>

<div class="center">
    <div class="card auth-card">
        <h2>Login</h2>
        <p class="muted">University Portal Login</p>

        <?php if ($msg === "registered"): ?>
            <div class="alert success">Registered successfully. Please login.</div>
        <?php elseif ($msg === "session"): ?>
            <div class="alert">Session ended. Login again.</div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert"><?php echo e($error); ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo e($email); ?>" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button class="btn" type="submit">Login</button>
        </form>

        <p class="small-text">New student? <a href="register.php">Register</a></p>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
