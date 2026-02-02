<?php
$required_role = "admin";
include "../includes/auth_check.php";

$page_title = "Create Subject";
include "../config/database.php";
include "../includes/header.php";

$name = "";
$error = "";
$msg = $_GET['msg'] ?? "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? "");

    if ($name === "") {
        $error = "Subject name is required.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM subjects WHERE name = ? LIMIT 1");
        $stmt->execute([$name]);
        if ($stmt->fetch()) {
            $error = "Subject already exists.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO subjects (name) VALUES (?)");
            $stmt->execute([$name]);
            header("Location: create_subject.php?msg=added");
            exit;
        }
    }
}

$subjects = $pdo->query("SELECT id, name, created_at FROM subjects ORDER BY created_at DESC")->fetchAll();
?>

<div class="card">
    <h2>Create Subject</h2>
    <p class="muted">Add new subject areas like Fullstack, Networking, etc.</p>

    <?php if ($msg === "added"): ?>
        <div class="alert success">Subject added.</div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert"><?php echo e($error); ?></div>
    <?php endif; ?>

    <form method="post" action="" class="form-row">
        <div class="row">
            <div class="col">
                <label>Subject Name</label>
                <input type="text" name="name" value="<?php echo e($name); ?>" placeholder="e.g. Data Structures" required>
            </div>
            <div class="col small-col">
                <label>&nbsp;</label>
                <button class="btn" type="submit">Add</button>
            </div>
        </div>
    </form>
</div>

<div class="card">
    <h3>All Subjects</h3>
    <table class="table">
        <thead><tr><th>Name</th><th>Created</th></tr></thead>
        <tbody>
            <?php foreach ($subjects as $s): ?>
                <tr>
                    <td><?php echo e($s['name']); ?></td>
                    <td><?php echo e(date("M d, Y", strtotime($s['created_at']))); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="row-actions">
        <a class="btn btn-outline" href="dashboard.php">Back</a>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
