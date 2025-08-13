<?php
session_start();
require("../includes/db.php");

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

if ($password !== $confirm) {
    die("Passwords do not match.");
}

// Hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Check if user exists
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->rowCount() > 0) {
    die("Email already registered.");
}

// Insert user
$stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->execute([$name, $email, $hashed]);

$_SESSION['user_id'] = $pdo->lastInsertId();
$_SESSION['user_name'] = $name;

header("Location: ../dashboard.php");
exit;
