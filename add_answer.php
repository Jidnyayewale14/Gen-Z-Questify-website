<?php
session_start();
require("../includes/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$question_id = $_POST['question_id'];
$body = $_POST['body'];

$stmt = $pdo->prepare("INSERT INTO answers (user_id, question_id, body) VALUES (?, ?, ?)");
$stmt->execute([$user_id, $question_id, $body]);

header("Location: ../question.php?id=$question_id");
exit;
