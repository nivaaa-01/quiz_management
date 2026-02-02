<?php
$required_role = "admin";
include "../includes/auth_check.php";

$page_title = "Admin Dashboard";
include "../config/database.php";
include "../includes/header.php";

$total_subjects = (int)$pdo->query("SELECT COUNT(*) FROM subjects")->fetchColumn();
$total_quizzes  = (int)$pdo->query("SELECT COUNT(*) FROM quizzes")->fetchColumn();
$total_attempts = (int)$pdo->query("SELECT COUNT(*) FROM attempts")->fetchColumn();

$latest = $pdo->query("
    SELECT q.id, q.title, s.name AS subject_name, q.created_at
    FROM quizzes q
    JOIN subjects s ON s.id = q.subject_id
    ORDER BY q.created_at DESC
    LIMIT 6
")->fetchAll();
?>

<div class="card">
    <h2>Admin Dashboard</h2>
    <p class="muted">Manage subjects, quizzes and results.</p>

    <div class="stats">
        <div class="stat-box">
            <div class="stat-num"><?php echo $total_subjects; ?></div>
            <div class="stat-label">Subjects</div>
        </div>
        <div class="stat-box">
            <div class="stat-num"><?php echo $total_quizzes; ?></div>
            <div class="stat-label">Quizzes</div>
        </div>
        <div class="stat-box">
            <div class="stat-num"><?php echo $total_attempts; ?></div>
            <div class="stat-label">Attempts</div>
        </div>
    </div>

    <div class="row-actions">
        <a class="btn" href="create_subject.php">+ Create Subject</a>
        <a class="btn" href="create_quiz.php">+ Create Quiz</a>
        <a class="btn btn-outline" href="manage_quizzes.php">Manage Quizzes</a>
        <a class="btn btn-outline" href="view_results.php">View Results</a>
    </div>
</div>

<h2 class="section-title">Latest Quizzes</h2>
<?php if (count($latest) === 0): ?>
    <div class="card"><p>No quizzes found.</p></div>
<?php else: ?>
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Quiz</th>
                    <th>Subject</th>
                    <th>Created</th>
                    <th>Questions</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($latest as $q): ?>
                    <?php $countQ = (int)$pdo->query("SELECT COUNT(*) FROM questions WHERE quiz_id=".(int)$q['id'])->fetchColumn(); ?>
                    <tr>
                        <td><?php echo e($q['title']); ?></td>
                        <td><?php echo e($q['subject_name']); ?></td>
                        <td><?php echo e(date("M d, Y", strtotime($q['created_at']))); ?></td>
                        <td><?php echo $countQ; ?></td>
                        <td><a class="btn btn-sm" href="add_questions.php?quiz_id=<?php echo (int)$q['id']; ?>">Add Questions</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php include "../includes/footer.php"; ?>
