<?php
$required_role = "student";
include "../includes/auth_check.php";

$page_title = "Student Dashboard";
include "../config/database.php";
include "../includes/header.php";

$subjects = $pdo->query("SELECT id, name FROM subjects ORDER BY name ASC")->fetchAll();
?>

<div class="card">
    <h2>Student Dashboard</h2>
    <p class="muted">Browse quizzes by subject and attempt one time only.</p>

    <div class="row-actions">
        <a class="btn btn-outline" href="history.php">My Quiz History</a>
        <a class="btn" href="browse_quiz.php">Browse All Quizzes</a>
    </div>
</div>

<h2 class="section-title">Subjects</h2>
<div class="grid">
    <?php foreach ($subjects as $s): ?>
        <div class="card quiz-card">
            <h3><?php echo e($s['name']); ?></h3>
            <p class="muted">Browse quizzes available for this subject.</p>
            <a class="btn btn-sm" href="browse_quiz.php?subject_id=<?php echo (int)$s['id']; ?>">Browse Quizzes</a>
        </div>
    <?php endforeach; ?>
</div>

<?php include "../includes/footer.php"; ?>
