<?php
$required_role = "admin";
include "../includes/auth_check.php";

include "../config/database.php";

$quiz_id = (int)($_GET['quiz_id'] ?? 0);
if ($quiz_id <= 0) {
    header("Location: dashboard.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT q.id, q.title, s.name AS subject_name
    FROM quizzes q
    JOIN subjects s ON s.id = q.subject_id
    WHERE q.id = ?
");
$stmt->execute([$quiz_id]);
$quiz = $stmt->fetch();
if (!$quiz) {
    header("Location: dashboard.php");
    exit;
}

$page_title = "Add Questions";
include "../includes/header.php";

$error = "";
$msg = $_GET['msg'] ?? "";

if (isset($_GET['delete_q'])) {
    $qid = (int)$_GET['delete_q'];
    $pdo->prepare("DELETE FROM options WHERE question_id = ?")->execute([$qid]);
    $pdo->prepare("DELETE FROM questions WHERE id = ? AND quiz_id = ?")->execute([$qid, $quiz_id]);
    header("Location: add_questions.php?quiz_id=".$quiz_id."&msg=deleted");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_question'])) {
    $qtext = trim($_POST['question_text'] ?? "");
    $opt1 = trim($_POST['opt1'] ?? "");
    $opt2 = trim($_POST['opt2'] ?? "");
    $opt3 = trim($_POST['opt3'] ?? "");
    $opt4 = trim($_POST['opt4'] ?? "");
    $correct = (int)($_POST['correct'] ?? 0);

    if ($qtext==="" || $opt1==="" || $opt2==="" || $opt3==="" || $opt4==="") {
        $error = "Fill question and all 4 options.";
    } elseif ($correct < 1 || $correct > 4) {
        $error = "Select correct option (1-4).";
    } else {
        $stmt = $pdo->prepare("INSERT INTO questions (quiz_id, question_text) VALUES (?, ?)");
        $stmt->execute([$quiz_id, $qtext]);
        $question_id = (int)$pdo->lastInsertId();

        $stmtOpt = $pdo->prepare("INSERT INTO options (question_id, option_text) VALUES (?, ?)");
        $ids = [];
        foreach ([$opt1,$opt2,$opt3,$opt4] as $o) {
            $stmtOpt->execute([$question_id, $o]);
            $ids[] = (int)$pdo->lastInsertId();
        }

        $correct_option_id = $ids[$correct-1];
        $pdo->prepare("UPDATE questions SET correct_option_id = ? WHERE id = ?")->execute([$correct_option_id, $question_id]);

        header("Location: add_questions.php?quiz_id=".$quiz_id."&msg=added");
        exit;
    }
}

$stmt = $pdo->prepare("SELECT id, question_text, correct_option_id FROM questions WHERE quiz_id = ? ORDER BY id DESC");
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll();
?>

<div class="card">
    <h2>Add Questions</h2>
    <p class="muted">Quiz: <strong><?php echo e($quiz['title']); ?></strong> • Subject: <?php echo e($quiz['subject_name']); ?></p>

    <?php if ($msg==="added"): ?><div class="alert success">Question added.</div><?php endif; ?>
    <?php if ($msg==="deleted"): ?><div class="alert success">Question deleted.</div><?php endif; ?>
    <?php if ($error): ?><div class="alert"><?php echo e($error); ?></div><?php endif; ?>

    <div class="card inner-card">
        <h3>New Question</h3>
        <form method="post" action="">
            <label>Question</label>
            <textarea name="question_text" rows="3" required></textarea>

            <div class="row">
                <div class="col">
                    <label>Option 1</label>
                    <input type="text" name="opt1" required>
                </div>
                <div class="col">
                    <label>Option 2</label>
                    <input type="text" name="opt2" required>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <label>Option 3</label>
                    <input type="text" name="opt3" required>
                </div>
                <div class="col">
                    <label>Option 4</label>
                    <input type="text" name="opt4" required>
                </div>
            </div>

            <label>Correct Answer</label>
            <select name="correct" required>
                <option value="">-- Select --</option>
                <option value="1">Option 1</option>
                <option value="2">Option 2</option>
                <option value="3">Option 3</option>
                <option value="4">Option 4</option>
            </select>

            <button class="btn" type="submit" name="add_question" value="1">Add Question</button>
        </form>
    </div>

    <h3 class="section-title">Existing Questions</h3>

    <?php if (count($questions)===0): ?>
        <div class="card inner-card"><p>No questions yet.</p></div>
    <?php else: ?>
        <?php foreach ($questions as $q): ?>
            <?php
            $stmt2 = $pdo->prepare("SELECT id, option_text FROM options WHERE question_id = ? ORDER BY id ASC");
            $stmt2->execute([(int)$q['id']]);
            $opts = $stmt2->fetchAll();
            ?>
            <div class="card inner-card">
                <div class="q-head">
                    <h4><?php echo e($q['question_text']); ?></h4>
                    <a class="btn btn-sm danger" href="add_questions.php?quiz_id=<?php echo $quiz_id; ?>&delete_q=<?php echo (int)$q['id']; ?>"
                       onclick="return confirm('Delete this question?');">Delete</a>
                </div>

                <ul class="opt-list">
                    <?php foreach ($opts as $idx => $o): ?>
                        <?php $isCorrect = ((int)$o['id'] === (int)$q['correct_option_id']); ?>
                        <li class="<?php echo $isCorrect ? 'correct' : ''; ?>">
                            <span class="opt-num"><?php echo ($idx+1); ?>.</span>
                            <?php echo e($o['option_text']); ?>
                            <?php if ($isCorrect): ?><span class="badge hot">Correct</span><?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="row-actions">
        <a class="btn btn-outline" href="manage_quizzes.php">Back to Manage</a>
        <a class="btn btn-outline" href="dashboard.php">Dashboard</a>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
