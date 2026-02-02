<?php
session_start();
$page_title = "Home";
include "config/database.php";
include "includes/header.php";

$subjects = $pdo->query("SELECT id, name FROM subjects ORDER BY name ASC")->fetchAll();

$quizzes = $pdo->query("
    SELECT q.id, q.title, q.subject_id, s.name AS subject_name, q.created_at
    FROM quizzes q
    JOIN subjects s ON s.id = q.subject_id
    ORDER BY q.created_at DESC
    LIMIT 6
")->fetchAll();
?>

<div class="card hero">
    <h1>Online Quiz Management</h1>
    <p class="muted">A simple university-style portal to browse quizzes by subject and attempt once per quiz.</p>

    <div class="hero-actions">
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a class="btn" href="auth/register.php">Student Register</a>
            <a class="btn btn-outline" href="auth/login.php">Login</a>
        <?php else: ?>
            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <a class="btn" href="admin/dashboard.php">Go to Admin</a>
            <?php else: ?>
                <a class="btn" href="student/dashboard.php">Go to Student</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<h2 class="section-title">Subjects</h2>
<div class="grid">
    <?php foreach ($subjects as $s): ?>
        <div class="card quiz-card">
            <h3><?php echo e($s['name']); ?></h3>
            <p class="muted">Browse quizzes from this subject.</p>
            <a class="btn btn-sm" href="student/browse_quiz.php?subject_id=<?php echo (int)$s['id']; ?>">Browse</a>
        </div>
    <?php endforeach; ?>
</div>

<h2 class="section-title">Latest Quizzes</h2>
<?php if (count($quizzes) === 0): ?>
    <div class="card"><p>No quizzes yet.</p></div>
<?php else: ?>
    <div class="grid">
        <?php foreach ($quizzes as $q): ?>
            <div class="card quiz-card">
                <h3><?php echo e($q['title']); ?></h3>
                <p class="muted">Subject: <?php echo e($q['subject_name']); ?></p>
                <?php if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'student'): ?>
                    <a class="btn btn-sm" href="student/take_quiz.php?id=<?php echo (int)$q['id']; ?>">Take Quiz</a>
                <?php else: ?>
                    <a class="btn btn-sm btn-outline" href="auth/login.php">Login to attempt</a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include "includes/footer.php"; ?>
