<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
$error = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_error']);
$success = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign in | DarkAuth</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <main class="auth-shell">
    <section class="brand-panel">
      <div class="brand"><span class="brand-mark">D</span><span>dark<span class="accent">auth</span></span></div>
      <div class="brand-copy">
        <p class="eyebrow">YOUR SPACE. YOUR ACCOUNT.</p>
        <h1>Welcome back<br>to your <span class="gradient-text">space.</span></h1>
        <p class="muted">A simple, secure place to manage your account and keep everything in one place.</p>
      </div>
      <div class="brand-footer"><span class="status-dot"></span> Secure access, made simple</div>
    </section>
    <section class="form-panel">
      <div class="mobile-brand brand"><span class="brand-mark">D</span><span>dark<span class="accent">auth</span></span></div>
      <div class="form-wrap">
        <p class="eyebrow">WELCOME BACK</p>
        <h2>Sign in to your account</h2>
        <p class="muted intro">Enter your details to continue.</p>
        <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
        <form action="login.php" method="POST" class="auth-form" novalidate>
          <label for="email">Email address</label>
          <input id="email" name="email" type="email" placeholder="you@example.com" autocomplete="email" required>
          <label for="password">Password</label>
          <div class="password-wrap"><input id="password" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required><button class="toggle-password" type="button" data-target="password">Show</button></div>
          <button class="primary-btn" type="submit">Sign in <span>→</span></button>
        </form>
        <p class="switch-copy">Don't have an account? <a href="register.php">Create one</a></p>
        <p class="fine-print">By continuing, you agree to use this demo system responsibly.</p>
      </div>
    </section>
  </main>
  <script src="assets/js/script.js"></script>
</body>
</html>