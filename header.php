<?php
$page = $page ?? '';
$nav = ['home' => ['Home', 'index.php'], 'dashboard' => ['Dashboard', 'dashboard.php'],
        'expenses' => ['Expenses', 'expenses.php'], 'add' => ['Add expense', 'form.php'],
        'about' => ['About', 'about.php']];
?><!doctype html>
<html lang="en"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title ?? 'Home') ?> | TakaTrack</title>
<link rel="stylesheet" href="style.css">
</head><body>
<header class="site"><div class="wrap navbar">
  <a class="brand" href="index.php">৳ TakaTrack</a>
  <nav aria-label="Main"><?php foreach ($nav as $k => [$label, $href]): ?>
    <a href="<?= $href ?>" <?= $page === $k ? 'class="on" aria-current="page"' : '' ?>><?= $label ?></a>
  <?php endforeach; ?>
  <?php if (current_user()): ?>
    <a class="nav-auth logout" href="logout.php">Logout</a>
  <?php else: ?>
    <a class="nav-auth" href="login.php">Login</a>
  <?php endif; ?>
  </nav>
</div></header>
<main class="wrap">
<?php if (empty($hideTitle)): ?><h1><?= e($title ?? '') ?></h1><?php endif; ?>
