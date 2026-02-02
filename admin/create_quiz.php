<?php
$required_role = "admin";
include "../includes/auth_check.php";

$page_title = "Create Quiz";
include "../config/database.php";
include "../includes/header.php";

$title = "";
$subject_id = 0;
$desc = "";
$error = "";

$subjects = $pdo->query("SELECT id, name FROM subjects ORDER BY name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? "");
    $subject_id = (int)($_POST['subject_id'] ?? 0);
    $desc = trim($_POST['description'] ?? "");

    if ($title === "" || $subject_id <= 0) {
        $error = "Please select a subject and enter title.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO quizzes (subject_id, title, description) VALUES (?, ?, ?)");
        $stmt->execute([$subject_id, $title, $desc]);

        $new_id = (int)$pdo->lastInsertId();
        header("Location: add_questions.php?quiz_id=" . $new_id);
        exit;
    }
}
?>

<div class="center">
    <div class="card form-card">
        <h2>Create Quiz</h2>
        <p class="muted">Create quiz under a subject, then add questions.</p>

        <?php if ($error): ?>
            <div class="alert"><?php echo e($error); ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <label>Subject</label>
            <select name="subject_id" required>
                <option value="">-- Select Subject --</option>
                <?php foreach ($subjects as $s): ?>
                    <option value="<?php echo (int)$s['id']; ?>" <?php echo ($subject_id==(int)$s['id'])?'selected':''; ?>>
                        <?php echo e($s['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Quiz Title</label>
            <input type="text" name="title" value="<?php echo e($title); ?>" required>

            <label>Description (optional)</label>
            <textarea name="description" rows="3"><?php echo e($desc); ?></textarea>

            <button class="btn" type="submit">Create & Add Questions</button>
            <a class="btn btn-outline" href="dashboard.php">Back</a>
        </form>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
