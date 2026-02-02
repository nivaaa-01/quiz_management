<?php
$required_role = "student";
include "../includes/auth_check.php";

$page_title = "Browse Quizzes";
include "../config/database.php";
include "../includes/header.php";

$user_id = (int)$_SESSION['user_id'];
$subject_id = (int)($_GET['subject_id'] ?? 0);

$subjects = $pdo->query("SELECT id, name FROM subjects ORDER BY name ASC")->fetchAll();

$sql = "
    SELECT q.id, q.title, q.description, q.subject_id, s.name AS subject_name, q.created_at
    FROM quizzes q
    JOIN subjects s ON s.id = q.subject_id
";
$params = [];
if ($subject_id > 0) {
    $sql .= " WHERE q.subject_id = ?";
    $params[] = $subject_id;
}
$sql .= " ORDER BY q.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$quizzes = $stmt->fetchAll();

$stmt2 = $pdo->prepare("SELECT quiz_id, score, total_questions FROM attempts WHERE user_id = ?");
$stmt2->execute([$user_id]);
$attempts = [];
for ($i=0; $i<count($stmt2->fetchAll()); $i++) 
$stmt2->execute([$user_id]);
foreach ($stmt2->fetchAll() as $a) {
    $attempts[(int)$a['quiz_id']] = $a;
}
?>

<div class="card">
    <h2>Browse Quizzes</h2>
    <p class="muted">Select a subject and attempt quizzes.</p>

    <form method="get" action="" class="filter-row">
        <label>Subject:</label>
        <select name="subject_id" onchange="this.form.submit()">
            <option value="0">All Subjects</option>
            <?php foreach ($subjects as $s): ?>
                <option value="<?php echo (int)$s['id']; ?>" <?php echo ($subject_id==(int)$s['id'])?'selected':''; ?>>
                    <?php echo e($s['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <noscript><button class="btn btn-sm" type="submit">Apply</button></noscript>
    </form>
</div>

<?php if (count($quizzes)===0): ?>
    <div class="card"><p>No quizzes found.</p></div>
<?php else: ?>
    <div class="grid">
        <?php foreach ($quizzes as $q): ?>
            <?php $a = $attempts[(int)$q['id']] ?? null; ?>
            <div class="card quiz-card">
                <h3><?php echo e($q['title']); ?></h3>
                <p class="muted">Subject: <?php echo e($q['subject_name']); ?></p>
                <p class="muted"><?php echo e($q['description']); ?></p>

                <?php if ($a): ?>
                    <div class="alert success small">
                        Attempted • Score: <strong><?php echo (int)$a['score']; ?>/<?php echo (int)$a['total_questions']; ?></strong>
                    </div>
                    <a class="btn btn-sm btn-outline" href="result.php?quiz_id=<?php echo (int)$q['id']; ?>">View Result</a>
                <?php else: ?>
                    <a class="btn btn-sm" href="take_quiz.php?id=<?php echo (int)$q['id']; ?>">Take Quiz</a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="row-actions">
    <a class="btn btn-outline" href="dashboard.php">Back</a>
</div>

<?php include "../includes/footer.php"; ?>
