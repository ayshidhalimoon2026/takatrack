<?php
require 'config.php';
require_login();
$all  = db()->query('SELECT COALESCE(SUM(amount),0) s, COUNT(*) n, COALESCE(AVG(amount),0) a FROM expenses')->fetch();
$mon  = db()->query("SELECT COALESCE(SUM(amount),0) FROM expenses WHERE spent_on >= DATE_FORMAT(CURDATE(), '%Y-%m-01')")->fetchColumn();
$cats = db()->query('SELECT c.name, SUM(e.amount) s FROM expenses e JOIN categories c ON c.id=e.category_id
                     GROUP BY c.name ORDER BY s DESC')->fetchAll();
$months = array_reverse(db()->query("SELECT DATE_FORMAT(spent_on,'%b %Y') lbl, SUM(amount) s FROM expenses
                     GROUP BY DATE_FORMAT(spent_on,'%Y-%m'), lbl ORDER BY DATE_FORMAT(spent_on,'%Y-%m') DESC LIMIT 6")->fetchAll());
$recent = db()->query('SELECT e.*, c.name cat FROM expenses e JOIN categories c ON c.id=e.category_id
                       ORDER BY e.spent_on DESC, e.id DESC LIMIT 5')->fetchAll();
$maxM = max(array_merge([1], array_map('floatval', array_column($months, 's'))));
$title = 'Dashboard'; $page = 'dashboard';
include 'header.php';
?>
<section class="stats">
  <div class="stat"><span>Total spent</span><strong>৳ <?= number_format((float)$all['s'], 2) ?></strong></div>
  <div class="stat"><span>This month</span><strong>৳ <?= number_format((float)$mon, 2) ?></strong></div>
  <div class="stat"><span>Records</span><strong><?= (int)$all['n'] ?></strong></div>
  <div class="stat"><span>Average expense</span><strong>৳ <?= number_format((float)$all['a'], 2) ?></strong></div>
  <div class="stat"><span>Top category</span><strong><?= e($cats[0]['name'] ?? '—') ?></strong></div>
</section>

<?php if (!$all['n']): ?>
  <section class="panel"><p>No data yet. <a href="form.php">Add your first expense</a> to see charts here.</p></section>
<?php else: ?>
<div class="two">
  <section class="panel"><h2>Last 6 months</h2>
    <?php foreach ($months as $r): ?>
      <p class="cat"><?= e($r['lbl']) ?> — ৳ <?= number_format((float)$r['s'], 2) ?></p>
      <div class="bar" style="width:<?= round($r['s'] / $maxM * 100, 1) ?>%"></div>
    <?php endforeach; ?>
  </section>
  <section class="panel"><h2>By category</h2>
    <?php foreach ($cats as $c): $pc = $c['s'] / $all['s'] * 100; ?>
      <p class="cat"><?= e($c['name']) ?> — ৳ <?= number_format((float)$c['s'], 2) ?> (<?= round($pc) ?>%)</p>
      <div class="bar alt2" style="width:<?= round($pc, 1) ?>%"></div>
    <?php endforeach; ?>
  </section>
</div>
<section class="panel tw"><h2>Recent expenses</h2>
  <table><thead><tr><th>Date</th><th>Title</th><th>Category</th><th class="n">Amount</th></tr></thead><tbody>
  <?php foreach ($recent as $r): ?><tr><td><?= e($r['spent_on']) ?></td><td><?= e($r['title']) ?></td>
    <td><?= e($r['cat']) ?></td><td class="n"><?= number_format((float)$r['amount'], 2) ?></td></tr><?php endforeach; ?>
  </tbody></table><p><a href="expenses.php">See all expenses →</a></p>
</section>
<?php endif; ?>
<?php include 'footer.php'; ?>
