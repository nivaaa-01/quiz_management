<?php
$required_role = "admin";
include "../includes/auth_check.php";

$page_title = "Manage Quizzes";
include "../config/database.php";
include "../includes/header.php";

$msg = $_GET['msg'] ?? "";
$error = "";

if (isset($_GET['delete'])) {
    $qid = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM attempts WHERE quiz_id = ?")->execute([$qid]);
    $pdo->prepare("DELETE FROM quizzes WHERE id = ?")->execute([$qid]);
    header("Location: manage_quizzes.php?msg=deleted");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_quiz'])) {
    $qid = (int)($_POST['quiz_id'] ?? 0);
    $title = trim($_POST['title'] ?? "");
    $subject_id = (int)($_POST['subject_id'] ?? 0);
    $desc = trim($_POST['description'] ?? "");

    if ($qid<=0 || $title==="" || $subject_id<=0) {
        $error = "Please fill quiz title and subject.";
    } else {
        $stmt = $pdo->prepare("UPDATE quizzes SET subject_id=?, title=?, description=? WHERE id=?");
        $stmt->execute([$subject_id, $title, $desc, $qid]);
        header("Location: manage_quizzes.php?msg=updated");
        exit;
    }
}

$subjects = $pdo->query("SELECT id, name FROM subjects ORDER BY name ASC")->fetchAll();

$quizzes = $pdo->query("
    SELECT q.id, q.title, q.description, q.subject_id, q.created_at, s.name AS subject_name
    FROM quizzes q
    JOIN subjects s ON s.id = q.subject_id
    ORDER BY q.created_at DESC
")->fetchAll();
?>

<div class="card">
    <h2>Manage Quizzes</h2>
    <p class="muted">Edit quiz details or delete quiz.</p>

    <?php if ($msg==="deleted"): ?><div class="alert success">Quiz deleted.</div><?php endif; ?>
    <?php if ($msg==="updated"): ?><div class="alert success">Quiz updated.</div><?php endif; ?>
    <?php if ($error): ?><div class="alert"><?php echo e($error); ?></div><?php endif; ?>

    <?php if (count($quizzes)===0): ?>
        <p>No quizzes yet.</p>
        <a class="btn" href="create_quiz.php">Create Quiz</a>
    <?php else: ?>
        <?php foreach ($quizzes as $q): ?>
            <div class="card inner-card">
                <form method="post" action="">
                    <input type="hidden" name="quiz_id" value="<?php echo (int)$q['id']; ?>">

                    <div class="row">
                        <div class="col">
                            <label>Quiz Title</label>
                            <input type="text" name="title" value="<?php echo e($q['title']); ?>" required>
                        </div>
                        <div class="col">
                            <label>Subject</label>
                            <select name="subject_id" required>
                                <?php foreach ($subjects as $s): ?>
                                    <option value="<?php echo (int)$s['id']; ?>" <?php echo ((int)$q['subject_id']===(int)$s['id'])?'selected':''; ?>>
                                        <?php echo e($s['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <label>Description</label>
                    <textarea name="description" rows="3"><?php echo e($q['description']); ?></textarea>

                    <div class="row-actions">
                        <button class="btn btn-sm" type="submit" name="update_quiz" value="1">Save</button>
                        <a class="btn btn-sm btn-outline" href="add_questions.php?quiz_id=<?php echo (int)$q['id']; ?>">Questions</a>
                        <a class="btn btn-sm danger" href="manage_quizzes.php?delete=<?php echo (int)$q['id']; ?>"
                           onclick="return confirm('Delete this quiz? Attempts also removed.');">Delete</a>
                    </div>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="row-actions">
        <a class="btn btn-outline" href="dashboard.php">Back</a>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
