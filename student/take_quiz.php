<?php
$required_role = "student";
include "../includes/auth_check.php";

include "../config/database.php";

$user_id = (int)$_SESSION['user_id'];
$quiz_id = (int)($_GET['id'] ?? 0);

if ($quiz_id <= 0) {
    header("Location: dashboard.php");
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM attempts WHERE user_id=? AND quiz_id=? LIMIT 1");
$stmt->execute([$user_id, $quiz_id]);
if ($stmt->fetch()) {
    header("Location: result.php?quiz_id=".$quiz_id);
    exit;
}

$stmt = $pdo->prepare("
    SELECT q.id, q.title, q.description, s.name AS subject_name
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

$page_title = "Take Quiz";
include "../includes/header.php";

$stmt = $pdo->prepare("SELECT id, question_text, correct_option_id FROM questions WHERE quiz_id=? ORDER BY id ASC");
$stmt->execute([$quiz_id]);
$questions = $stmt->fetchAll();

if (count($questions) === 0) {
    echo '<div class="card"><p>No questions added yet.</p><a class="btn btn-outline" href="dashboard.php">Back</a></div>';
    include "../includes/footer.php";
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_quiz'])) {
    $score = 0;
    $total = count($questions);
    $answers = [];

    foreach ($questions as $q) {
        $qid = (int)$q['id'];
        $selected = (int)($_POST['q_'.$qid] ?? 0);
        $answers[$qid] = $selected;

        if ($selected > 0 && $selected === (int)$q['correct_option_id']) {
            $score++;
        }
    }

    $percentage = $total > 0 ? round(($score/$total) * 100) : 0;
    $pass_fail = ($percentage >= 50) ? "PASS" : "FAIL";

    $stmt = $pdo->prepare("INSERT INTO attempts (user_id, quiz_id, score, total_questions, percentage, pass_fail, answers_json) VALUES (?, ?, ?, ?, ?, ?, ?)");
    try {
        $stmt->execute([$user_id, $quiz_id, $score, $total, $percentage, $pass_fail, json_encode($answers)]);
        header("Location: result.php?quiz_id=".$quiz_id);
        exit;
    } catch (PDOException $ex) {
        $error = "You already attempted this quiz.";
    }
}
?>

<div class="card">
    <h2><?php echo e($quiz['title']); ?></h2>
    <p class="muted">Subject: <?php echo e($quiz['subject_name']); ?></p>
    <p class="muted"><?php echo e($quiz['description']); ?></p>

    <?php if ($error): ?><div class="alert"><?php echo e($error); ?></div><?php endif; ?>

    <form method="post" action="">
        <?php foreach ($questions as $index => $q): ?>
            <?php
            $stmt2 = $pdo->prepare("SELECT id, option_text FROM options WHERE question_id=? ORDER BY id ASC");
            $stmt2->execute([(int)$q['id']]);
            $opts = $stmt2->fetchAll();
            ?>
            <div class="card inner-card">
                <h4><?php echo ($index+1); ?>) <?php echo e($q['question_text']); ?></h4>

                <?php foreach ($opts as $i => $o): ?>
                    <label class="radio">
                        <input type="radio"
                               name="q_<?php echo (int)$q['id']; ?>"
                               value="<?php echo (int)$o['id']; ?>"
                               <?php echo ($i===0) ? "required" : ""; ?>>
                        <span><?php echo e($o['option_text']); ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <div class="row-actions">
            <button class="btn" type="submit" name="submit_quiz" value="1">Submit</button>
            <a class="btn btn-outline" href="browse_quiz.php">Cancel</a>
        </div>
    </form>
</div>

<?php include "../includes/footer.php"; ?>
