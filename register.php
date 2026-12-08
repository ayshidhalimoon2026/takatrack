<?php
require 'config.php';
ensure_auth_schema();

if (current_user()) {
    header('Location: index.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');

    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) $errors[] = 'Name must be between 2 and 100 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 191) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if (!hash_equals($password, $confirm)) $errors[] = 'Password confirmation does not match.';

    if (!$errors) {
        $st = db()->prepare('SELECT 1 FROM users WHERE email = ?');
        $st->execute([$email]);
        if ($st->fetchColumn()) {
            $errors[] = 'An account already exists with this email.';
        } else {
            $st = db()->prepare('INSERT INTO users(name, email, password) VALUES(?, ?, ?)');
            $st->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $id = (int)db()->lastInsertId();
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => $id, 'name' => $name, 'email' => $email];
            header('Location: index.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Create account | TakaTrack</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
  <main class="auth-wrap">
    <a class="auth-brand" href="index.php">৳ TakaTrack</a>
    <section class="auth-card">
      <div class="auth-heading">
        <p class="eyebrow">Get started</p>
        <h1>Create your account</h1>
        <p>Start tracking every taka, one expense at a time.</p>
      </div>
      <?php foreach ($errors as $error): ?>
        <div class="msg err" role="alert"><?= e($error) ?></div>
      <?php endforeach; ?>
      <form method="post" class="auth-form">
        <input type="hidden" name="t" value="<?= csrf_token() ?>">
        <div>
          <label for="name">Full name</label>
          <input id="name" name="name" autocomplete="name" maxlength="100" required value="<?= e($_POST['name'] ?? '') ?>">
        </div>
        <div>
          <label for="email">Email address</label>
          <input id="email" name="email" type="email" autocomplete="email" maxlength="191" required value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div>
          <label for="password">Password</label>
          <input id="password" name="password" type="password" autocomplete="new-password" minlength="6" required>
        </div>
        <div>
          <label for="confirm_password">Confirm password</label>
          <input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" minlength="6" required>
        </div>
        <button type="submit">Create account</button>
      </form>
      <p class="auth-switch">Already have an account? <a href="login.php">Log in</a></p>
    </section>
  </main>
</body>
</html>
