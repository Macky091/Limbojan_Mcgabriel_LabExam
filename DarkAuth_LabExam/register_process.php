<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if ($name === '' || $email === '' || $password === '' || $confirm === '') {
    $_SESSION['flash_error'] = 'All fields are required.';
    header('Location: register.php');
    exit;
}
if (mb_strlen($name) > 100 || !preg_match("/^[\p{L}\p{M} .'-]+$/u", $name)) {
    $_SESSION['flash_error'] = 'Please enter a valid name (letters, spaces, apostrophes, dots, or hyphens).';
    header('Location: register.php');
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
    $_SESSION['flash_error'] = 'Please enter a valid email address.';
    header('Location: register.php');
    exit;
}
if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
    $_SESSION['flash_error'] = 'Password must be at least 8 characters and include at least one letter and one number.';
    header('Location: register.php');
    exit;
}
if ($password !== $confirm) {
    $_SESSION['flash_error'] = 'Your password confirmation does not match.';
    header('Location: register.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    $_SESSION['flash_error'] = 'An account with that email already exists.';
    header('Location: register.php');
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)');
$stmt->execute([$name, $email, $hash]);

$_SESSION['flash_success'] = 'Registration successful! You can now sign in.';
header('Location: index.php');
exit;
