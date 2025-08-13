<?php
session_start();
require("../includes/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$title = $_POST['title'];
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("INSERT INTO questions (user_id, title) VALUES (?, ?)");
$stmt->execute([$user_id, $title]);

header("Location: ../dashboard.php");
exit;
