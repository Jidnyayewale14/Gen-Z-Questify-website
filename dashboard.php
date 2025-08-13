<?php
require("includes/auth.php");
require("includes/db.php");

// Get User Info
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Fetch question and answer count
$stmt1 = $pdo->prepare("SELECT COUNT(*) FROM questions WHERE user_id = ?");
$stmt1->execute([$user_id]);
$question_count = $stmt1->fetchColumn();

$stmt2 = $pdo->prepare("SELECT COUNT(*) FROM answers WHERE user_id = ?");
$stmt2->execute([$user_id]);
$answer_count = $stmt2->fetchColumn();

// Fetch user questions
$q_stmt = $pdo->prepare("SELECT * FROM questions WHERE user_id = ? ORDER BY created_at DESC");
$q_stmt->execute([$user_id]);
$my_questions = $q_stmt->fetchAll();

// Fetch user answers (with question titles)
$a_stmt = $pdo->prepare("
    SELECT a.*, q.title FROM answers a
    JOIN questions q ON a.question_id = q.id
    WHERE a.user_id = ? ORDER BY a.created_at DESC
");
$a_stmt->execute([$user_id]);
$my_answers = $a_stmt->fetchAll();
?>

<?php include("includes/header.php"); ?>

<div class="container mt-4">
    <h3>Welcome, <?= htmlspecialchars($user_name) ?></h3>

    <!-- Stats Cards -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Questions Asked</h5>
                    <p class="card-text fs-3"><?= $question_count ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Answers Given</h5>
                    <p class="card-text fs-3"><?= $answer_count ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Your Questions -->
    <div class="mb-5">
        <h4>Your Questions</h4>
        <ul class="list-group">
            <?php foreach ($my_questions as $q): ?>
                <li class="list-group-item">
                    <a href="question.php?id=<?= $q['id'] ?>" class="text-decoration-none">
                        <?= htmlspecialchars($q['title']) ?>
                    </a>
                    <small class="text-muted float-end"><?= date('d M Y', strtotime($q['created_at'])) ?></small>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Your Answers -->
    <div class="mb-5">
        <h4>Your Answers</h4>
        <ul class="list-group">
            <?php foreach ($my_answers as $a): ?>
                <li class="list-group-item">
                    On: <a href="question.php?id=<?= $a['question_id'] ?>">
                        <?= htmlspecialchars($a['title']) ?>
                    </a>
                    <br>
                    <span class="text-muted"><?= htmlspecialchars(substr($a['body'], 0, 100)) ?>...</span>
                    <small class="text-muted float-end"><?= date('d M Y', strtotime($a['created_at'])) ?></small>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<?php include("includes/footer.php"); ?>
