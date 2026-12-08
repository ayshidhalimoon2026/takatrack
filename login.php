<?php
require 'config.php';
ensure_auth_schema();

if (current_user()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$flash = $_SESSION['flash'] ?? [];
unset($_SESSION['flash']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    $st = db()->prepare('SELECT id, name, email, password FROM users WHERE email = ?');
    $st->execute([$email]);
    $user = $st->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        $errors[] = 'Invalid email or password.';
    } else {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int)$user['id'], 'name' => $user['name'], 'email' => $user['email']];
        $redirect = $_SESSION['redirect_after_login'] ?? 'index.php';
        unset($_SESSION['redirect_after_login']);
        header('Location: ' . $redirect);
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login | TakaTrack</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
  <main class="auth-wrap">
    <a class="auth-brand" href="index.php">৳ TakaTrack</a>
    <section class="auth-card">
      <div class="auth-heading">
        <p class="eyebrow">Welcome back</p>
        <h1>Log in to your account</h1>
        <p>Manage your expenses and financial dashboard.</p>
      </div>
      <?php foreach ($errors as $error): ?>
        <div class="msg err" role="alert"><?= e($error) ?></div>
      <?php endforeach; ?>
      <?php foreach ($flash as [$type, $message]): ?>
        <div class="msg <?= e($type) ?>" role="status"><?= e($message) ?></div>
      <?php endforeach; ?>
      <form method="post" class="auth-form">
        <input type="hidden" name="t" value="<?= csrf_token() ?>">
        <div>
          <label for="email">Email address</label>
          <input id="email" name="email" type="email" autocomplete="email" required value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div>
          <label for="password">Password</label>
          <div class="password-field">
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <button class="password-toggle" type="button" aria-controls="password" aria-pressed="false">Show</button>
          </div>
        </div>
        <button type="submit">Login</button>
      </form>
      <p class="auth-switch">New here? <a href="register.php">Create an account</a></p>
      <p class="demo-note"><strong>Login:</strong> ayshi.dhali.cse@ulab.edu.bd / Moon</p>
    </section>
  </main>
  <script>
    const passwordInput = document.getElementById('password');
    const passwordToggle = document.querySelector('.password-toggle');
    passwordToggle.addEventListener('click', () => {
      const visible = passwordInput.type === 'password';
      passwordInput.type = visible ? 'text' : 'password';
      passwordToggle.textContent = visible ? 'Hide' : 'Show';
      passwordToggle.setAttribute('aria-pressed', String(visible));
      passwordToggle.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
    });
  </script>
</body>
</html>
