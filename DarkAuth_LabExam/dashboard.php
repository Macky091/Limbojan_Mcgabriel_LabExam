<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
$name = htmlspecialchars($_SESSION['user_name'] ?? 'User', ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($_SESSION['user_email'] ?? '', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | DarkAuth</title><link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-page">
  <nav class="topbar"><a class="brand" href="dashboard.php"><span class="brand-mark">D</span><span>dark<span class="accent">auth</span></span></a><a class="logout-link" href="logout.php">Log out <span>↗</span></a></nav>
  <main class="dashboard-wrap">
    <div class="dashboard-card">
      <div class="welcome-icon">✓</div>
      <p class="eyebrow">YOU'RE SIGNED IN</p>
      <h1>Welcome, <span class="gradient-text"><?= $name ?></span>!</h1>
      <p class="muted">Your login was successful. This is your DarkAuth dashboard.</p>
      <div class="profile-row"><span class="profile-label">ACCOUNT EMAIL</span><strong><?= $email ?></strong></div>
      <a class="primary-btn dashboard-btn" href="logout.php">Log out <span>→</span></a>
    </div>
  </main>
</body>
</html>