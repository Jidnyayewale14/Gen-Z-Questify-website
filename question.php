<?php
require("includes/db.php");
require("includes/auth.php");

$question_id = $_GET['id'];
// Get question
$stmt = $pdo->prepare("SELECT q.*, u.name FROM questions q JOIN users u ON q.user_id = u.id WHERE q.id = ?");
$stmt->execute([$question_id]);
$question = $stmt->fetch();

// Get answers
$ans_stmt = $pdo->prepare("SELECT a.*, u.name FROM answers a JOIN users u ON a.user_id = u.id WHERE a.question_id = ? ORDER BY a.created_at DESC");
$ans_stmt->execute([$question_id]);
$answers = $ans_stmt->fetchAll();

include("includes/header.php");
?>
<div class="container mt-5">
    <h3><?= htmlspecialchars($question['title']) ?></h3>
    <p class="text-muted">Asked by <?= htmlspecialchars($question['name']) ?> on <?= date('d M Y', strtotime($question['created_at'])) ?></p>
    <p><?= nl2br(htmlspecialchars($question['title'])) ?></p>

    <hr>
    <h5>Answers</h5>
    <?php foreach ($answers as $a): ?>
        <div class="border p-3 mb-3">
            <p><?= nl2br(htmlspecialchars($a['body'])) ?></p>
            <small class="text-muted">By <?= htmlspecialchars($a['name']) ?> on <?= date('d M Y H:i', strtotime($a['created_at'])) ?></small>
        </div>
    <?php endforeach; ?>

    <hr>
    <h5>Your Answer</h5>
    <form method="POST" action="actions/add_answer.php">
        <input type="hidden" name="question_id" value="<?= $question_id ?>">
        <div class="mb-3">
            <textarea name="body" rows="4" class="form-control" required></textarea>
        </div>
        <button class="btn btn-success" type="submit">Submit Answer</button>
    </form>
</div>
<?php include("includes/footer.php"); ?>
