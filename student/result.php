<?php
$required_role = "student";
include "../includes/auth_check.php";

$page_title = "Result";
include "../config/database.php";
include "../includes/header.php";

$user_id = (int)$_SESSION['user_id'];
$quiz_id = (int)($_GET['quiz_id'] ?? 0);

if ($quiz_id <= 0) {
    header("Location: dashboard.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT q.title, q.description, s.name AS subject_name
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

$stmt = $pdo->prepare("SELECT score, total_questions, percentage, pass_fail, attempted_at, answers_json FROM attempts WHERE user_id=? AND quiz_id=? LIMIT 1");
$stmt->execute([$user_id, $quiz_id]);
$attempt = $stmt->fetch();

if (!$attempt) {
    header("Location: take_quiz.php?id=".$quiz_id);
    exit;
}

$answers = [];
if (!empty($attempt['answers_json'])) {
    $decoded = json_decode($attempt['answers_json'], true);
    if (is_array($decoded)) $answers = $decoded;
}

$stmtQ = $pdo->prepare("SELECT id, question_text, correct_option_id FROM questions WHERE quiz_id=? ORDER BY id ASC");
$stmtQ->execute([$quiz_id]);
$questions = $stmtQ->fetchAll();
?>

<div class="center">
    <div class="card result-card">
        <h2>Quiz Result</h2>
        <p class="muted"><?php echo e($quiz['title']); ?> • <?php echo e($quiz['subject_name']); ?></p>

        <div class="score-box">
            <div class="score-num"><?php echo (int)$attempt['score']; ?>/<?php echo (int)$attempt['total_questions']; ?></div>
            <div class="score-percent"><?php echo (int)$attempt['percentage']; ?>%</div>
        </div>

        <?php if ($attempt['pass_fail'] === 'PASS'): ?>
            <div class="badge pass">PASS</div>
        <?php else: ?>
            <div class="badge fail">FAIL</div>
        <?php endif; ?>

        <p class="muted small-text">Attempted: <?php echo e(date("M d, Y h:i A", strtotime($attempt['attempted_at']))); ?></p>

        <div class="row-actions">
            <a class="btn" href="history.php">My History</a>
            <a class="btn btn-outline" href="browse_quiz.php">Browse More</a>
        </div>
    </div>
</div>

<div class="card">
    <h3>Answer Review</h3>
    <p class="muted">Green = correct answer. Yellow = your answer (if wrong).</p>

    <?php foreach ($questions as $i => $q): ?>
        <?php
        $stmtO = $pdo->prepare("SELECT id, option_text FROM options WHERE question_id=? ORDER BY id ASC");
        $stmtO->execute([(int)$q['id']]);
        $opts = $stmtO->fetchAll();

        $your = (int)($answers[(int)$q['id']] ?? 0);
        $correct = (int)$q['correct_option_id'];
        ?>
        <div class="card inner-card">
            <h4><?php echo ($i+1); ?>) <?php echo e($q['question_text']); ?></h4>

            <ul class="opt-list">
                <?php foreach ($opts as $idx => $o): ?>
                    <?php
                    $cls = "";
                    if ((int)$o['id'] === $correct) $cls = "correct";
                    else if ((int)$o['id'] === $your && $your !== $correct) $cls = "your-wrong";
                    ?>
                    <li class="<?php echo $cls; ?>">
                        <span class="opt-num"><?php echo ($idx+1); ?>.</span>
                        <?php echo e($o['option_text']); ?>
                        <?php if ((int)$o['id'] === $correct): ?> <span class="badge pass">Correct</span><?php endif; ?>
                        <?php if ((int)$o['id'] === $your && $your !== $correct): ?> <span class="badge fail">Your choice</span><?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endforeach; ?>
</div>

<?php include "../includes/footer.php"; ?>
