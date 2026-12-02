<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
$error = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create account | DarkAuth</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <main class="auth-shell">
    <section class="brand-panel">
      <div class="brand"><span class="brand-mark">D</span><span>dark<span class="accent">auth</span></span></div>
      <div class="brand-copy">
        <p class="eyebrow">A BETTER WAY TO SIGN IN</p>
        <h1>Make room for<br>something <span class="gradient-text">new.</span></h1>
        <p class="muted">Create your account in just a few steps. It only takes a moment to get started.</p>
      </div>
      <div class="brand-footer"><span class="status-dot"></span> Your account, protected</div>
    </section>
    <section class="form-panel">
      <div class="mobile-brand brand"><span class="brand-mark">D</span><span>dark<span class="accent">auth</span></span></div>
      <div class="form-wrap">
        <p class="eyebrow">GET STARTED</p>
        <h2>Create your account</h2>
        <p class="muted intro">Fill in your details below to join.</p>
        <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form action="register_process.php" method="POST" class="auth-form" id="registerForm" novalidate>
          <label for="name">Full name</label>
          <input id="name" name="name" type="text" placeholder="Your full name" autocomplete="name" required maxlength="100">
          <label for="email">Email address</label>
          <input id="email" name="email" type="email" placeholder="you@example.com" autocomplete="email" required maxlength="150">
          <label for="password">Password</label>
          <div class="password-wrap"><input id="password" name="password" type="password" placeholder="At least 8 characters" autocomplete="new-password" required><button class="toggle-password" type="button" data-target="password">Show</button></div>
          <div class="password-hint">Use at least 8 characters, including a letter and a number.</div>
          <label for="confirm_password">Confirm password</label>
          <div class="password-wrap"><input id="confirm_password" name="confirm_password" type="password" placeholder="Re-enter your password" autocomplete="new-password" required><button class="toggle-password" type="button" data-target="confirm_password">Show</button></div>
          <button class="primary-btn" type="submit">Create account <span>→</span></button>
        </form>
        <p class="switch-copy">Already have an account? <a href="index.php">Sign in</a></p>
        <p class="fine-print">Your information is used only for this laboratory demo.</p>
      </div>
    </section>
  </main>
  <script src="assets/js/script.js"></script>
</body>
</html>