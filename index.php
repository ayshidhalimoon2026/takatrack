<?php
require 'config.php';
require_login();
$m = db()->query("SELECT COALESCE(SUM(amount),0) s, COUNT(*) n FROM expenses
                  WHERE spent_on >= DATE_FORMAT(CURDATE(), '%Y-%m-01')")->fetch();
$title = 'Home'; $page = 'home'; $hideTitle = true;
include 'header.php';
?>
<section class="hero">
  <p class="eyebrow">Personal finance, made simple</p>
  <h1>Know where your money goes, every day.</h1>
  <p class="lead">Record daily expenses, sort them into categories, and see your spending at a glance.</p>
  <div class="cta">
    <a class="btn" href="form.php">+ Add an expense</a>
    <a class="btn alt" href="dashboard.php">View dashboard</a>
  </div>
</section>

<section class="stats">
  <div class="stat"><span>Spent this month</span><strong>৳ <?= number_format((float)$m['s'], 2) ?></strong></div>
  <div class="stat"><span>Records this month</span><strong><?= (int)$m['n'] ?></strong></div>
</section>

<section class="cards">
  <article class="panel"><h3>Record</h3><p>Add expenses with a title, amount, category, date and note. Every input is validated on the server.</p></article>
  <article class="panel"><h3>Organise</h3><p>Filter by category, date range or keyword. Edit or delete any record, and export to CSV.</p></article>
  <article class="panel"><h3>Understand</h3><p>The dashboard shows monthly trends, your top category and recent activity.</p></article>
</section>
<?php include 'footer.php'; ?>
