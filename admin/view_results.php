<?php
$required_role = "admin";
include "../includes/auth_check.php";

$page_title = "View Results";
include "../config/database.php";
include "../includes/header.php";

$quiz_id = (int)($_GET['quiz_id'] ?? 0);

$quizList = $pdo->query("SELECT id, title FROM quizzes ORDER BY created_at DESC")->fetchAll();

$sql = "
    SELECT a.id, a.score, a.total_questions, a.percentage, a.pass_fail, a.attempted_at,
           u.name AS student_name, u.email,
           q.title AS quiz_title,
           s.name AS subject_name
    FROM attempts a
    JOIN users u ON u.id = a.user_id
    JOIN quizzes q ON q.id = a.quiz_id
    JOIN subjects s ON s.id = q.subject_id
";
$params = [];
if ($quiz_id > 0) {
    $sql .= " WHERE a.quiz_id = ?";
    $params[] = $quiz_id;
}
$sql .= " ORDER BY a.attempted_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>

<div class="card">
    <h2>Student Results</h2>
    <p class="muted">Filter by quiz and see scores.</p>

    <form method="get" action="" class="filter-row">
        <label>Quiz:</label>
        <select name="quiz_id" onchange="this.form.submit()">
            <option value="0">All Quizzes</option>
            <?php foreach ($quizList as $q): ?>
                <option value="<?php echo (int)$q['id']; ?>" <?php echo ($quiz_id==(int)$q['id'])?'selected':''; ?>>
                    <?php echo e($q['title']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <noscript><button class="btn btn-sm" type="submit">Apply</button></noscript>
    </form>

    <?php if (count($rows)===0): ?>
        <div class="card inner-card"><p>No attempts yet.</p></div>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Subject</th>
                    <th>Quiz</th>
                    <th>Score</th>
                    <th>%</th>
                    <th>Result</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><?php echo e($r['student_name']); ?><br><span class="muted"><?php echo e($r['email']); ?></span></td>
                        <td><?php echo e($r['subject_name']); ?></td>
                        <td><?php echo e($r['quiz_title']); ?></td>
                        <td><span class="badge hot"><?php echo (int)$r['score']; ?>/<?php echo (int)$r['total_questions']; ?></span></td>
                        <td><?php echo (int)$r['percentage']; ?>%</td>
                        <td>
                            <?php if ($r['pass_fail'] === 'PASS'): ?>
                                <span class="badge pass">PASS</span>
                            <?php else: ?>
                                <span class="badge fail">FAIL</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e(date("M d, Y h:i A", strtotime($r['attempted_at']))); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="row-actions">
        <a class="btn btn-outline" href="dashboard.php">Back</a>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
