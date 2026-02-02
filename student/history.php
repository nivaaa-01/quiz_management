<?php
$required_role = "student";
include "../includes/auth_check.php";

$page_title = "Quiz History";
include "../config/database.php";
include "../includes/header.php";

$user_id = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT a.quiz_id, a.score, a.total_questions, a.percentage, a.pass_fail, a.attempted_at,
           q.title AS quiz_title, s.name AS subject_name
    FROM attempts a
    JOIN quizzes q ON q.id = a.quiz_id
    JOIN subjects s ON s.id = q.subject_id
    WHERE a.user_id = ?
    ORDER BY a.attempted_at DESC
");
$stmt->execute([$user_id]);
$rows = $stmt->fetchAll();
?>

<div class="card">
    <h2>My Quiz History</h2>
    <p class="muted">All your attempts are listed here.</p>

    <?php if (count($rows)===0): ?>
        <div class="card inner-card"><p>No attempts yet.</p></div>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Quiz</th>
                    <th>Score</th>
                    <th>%</th>
                    <th>Result</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><?php echo e($r['subject_name']); ?></td>
                        <td><?php echo e($r['quiz_title']); ?></td>
                        <td><span class="badge hot"><?php echo (int)$r['score']; ?>/<?php echo (int)$r['total_questions']; ?></span></td>
                        <td><?php echo (int)$r['percentage']; ?>%</td>
                        <td>
                            <?php if ($r['pass_fail']==='PASS'): ?>
                                <span class="badge pass">PASS</span>
                            <?php else: ?>
                                <span class="badge fail">FAIL</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e(date("M d, Y h:i A", strtotime($r['attempted_at']))); ?></td>
                        <td><a class="btn btn-sm btn-outline" href="result.php?quiz_id=<?php echo (int)$r['quiz_id']; ?>">View</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <div class="row-actions">
        <a class="btn btn-outline" href="dashboard.php">Back</a>
        <a class="btn" href="browse_quiz.php">Browse Quizzes</a>
    </div>
</div>

<?php include "../includes/footer.php"; ?>
