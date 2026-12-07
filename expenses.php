<?php
require 'config.php';
[$where, $params] = filters($_GET);

$st = db()->prepare("SELECT e.*, c.name AS cat FROM expenses e
    JOIN categories c ON c.id = e.category_id WHERE $where
    ORDER BY e.spent_on DESC, e.id DESC");
$st->execute($params);
$rows = $st->fetchAll();

$st = db()->prepare("SELECT c.name, SUM(e.amount) AS s FROM expenses e
    JOIN categories c ON c.id = e.category_id WHERE $where
    GROUP BY c.name ORDER BY s DESC");
$st->execute($params);
$byCat = $st->fetchAll();

$total = array_sum(array_column($rows, 'amount'));
$cats  = categories();
$flash = $_SESSION['flash'] ?? []; unset($_SESSION['flash']);
$title = 'Expenses'; $page = 'expenses';
include 'header.php';
?>
<?php foreach ($flash as [$t, $m]): ?><div class="msg <?= e($t) ?>" role="alert"><?= e($m) ?></div><?php endforeach; ?>

<p><a class="btn" href="form.php">+ Add expense</a></p>

<section class="panel">
  <form method="get"><div class="grid">
    <div><label for="q">Search title</label><input id="q" name="q" value="<?= e($_GET['q'] ?? '') ?>"></div>
    <div><label for="category">Category</label>
      <select id="category" name="category"><option value="">All</option>
      <?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= ($_GET['category'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
      </select></div>
    <div><label for="start">From</label><input id="start" type="date" name="start" value="<?= e($_GET['start'] ?? '') ?>"></div>
    <div><label for="end">To</label><input id="end" type="date" name="end" value="<?= e($_GET['end'] ?? '') ?>"></div>
    <div class="end"><button>Filter</button></div>
    <div class="end"><a class="btn alt" href="export.php?<?= e(http_build_query($_GET)) ?>">Download CSV</a></div>
  </div></form>
</section>

<section class="panel">
  <div>Total spending (<?= count($rows) ?> records)</div>
  <div class="total">৳ <?= number_format((float)$total, 2) ?></div>
  <?php foreach ($byCat as $c): ?>
    <p class="cat"><?= e($c['name']) ?> — ৳ <?= number_format((float)$c['s'], 2) ?></p>
    <div class="bar" style="width:<?= round($c['s'] / $total * 100, 1) ?>%"></div>
  <?php endforeach; ?>
</section>

<section class="panel tw">
<?php if ($rows): ?>
  <table>
    <thead><tr><th>Date</th><th>Title</th><th>Category</th><th class="n">Amount</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e($r['spent_on']) ?></td>
        <td><?= e($r['title']) ?><br><small><?= e($r['note']) ?></small></td>
        <td><?= e($r['cat']) ?></td>
        <td class="n"><?= number_format((float)$r['amount'], 2) ?></td>
        <td><div class="row">
          <a class="btn alt" href="form.php?id=<?= $r['id'] ?>">Edit</a>
          <form method="post" action="delete.php" onsubmit="return confirm('Delete this expense?')">
            <input type="hidden" name="t" value="<?= csrf_token() ?>">
            <input type="hidden" name="id" value="<?= $r['id'] ?>">
            <button class="del">Delete</button>
          </form></div></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
<?php else: ?><p>No expenses match. Add one to get started.</p><?php endif; ?>
</section>
<?php include 'footer.php'; ?>
