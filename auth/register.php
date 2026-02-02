<?php
session_start();
$page_title = "Student Register";
include "../config/database.php";
include "../includes/header.php";

$name = "";
$email = "";
$password = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";

    if ($name === "" || $email === "" || $password === "") {
        $error = "Please fill all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "This email is already registered.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'student')");
            $stmt->execute([$name, $email, $hash]);

            header("Location: login.php?msg=registered");
            exit;
        }
    }
}
?>

<div class="center">
    <div class="card auth-card">
        <h2>Create Student Account</h2>
        <p class="muted">Register to access quizzes by subject.</p>

        <?php if ($error): ?>
            <div class="alert"><?php echo e($error); ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <label>Full Name</label>
            <input type="text" name="name" value="<?php echo e($name); ?>" required>

            <label>Email</label>
            <input type="email" name="email" value="<?php echo e($email); ?>" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button class="btn" type="submit">Register</button>
        </form>

        <p class="small-text">Already have an account? <a href="login.php">Login</a></p>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
