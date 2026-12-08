<?php
// One page handles both Create (no id) and Update (?id=)
require 'config.php';
require_login();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$row = ['title'=>'','amount'=>'','category_id'=>'','spent_on'=>date('Y-m-d'),'note'=>''];

if ($id) {
    $st = db()->prepare('SELECT * FROM expenses WHERE id = ?');
    $st->execute([$id]);
    $row = $st->fetch() ?: (http_response_code(404) + exit('Expense not found.'));
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    [$d, $errors] = validate($_POST);
    $row = array_merge($row, $d);
    if (!$errors) {
        if ($id) {
            $st = db()->prepare('UPDATE expenses SET title=?, amount=?, category_id=?, spent_on=?, note=? WHERE id=?');
            $st->execute([$d['title'],$d['amount'],$d['category_id'],$d['spent_on'],$d['note'],$id]);
            flash('ok', 'Expense updated.');
        } else {
            $st = db()->prepare('INSERT INTO expenses(title,amount,category_id,spent_on,note) VALUES(?,?,?,?,?)');
            $st->execute([$d['title'],$d['amount'],$d['category_id'],$d['spent_on'],$d['note']]);
            flash('ok', 'Expense added.');
        }
        header('Location: expenses.php'); exit;
    }
}
$title = $id ? 'Edit expense' : 'Add expense'; $page = 'add';
include 'header.php';
?>
<?php foreach ($errors as $m): ?><div class="msg err" role="alert"><?= e($m) ?></div><?php endforeach; ?>
<section class="panel">
<form method="post">
  <input type="hidden" name="t" value="<?= csrf_token() ?>">
  <input type="hidden" name="id" value="<?= $id ?>">
  <div class="grid">
    <div><label for="title">Title</label><input id="title" name="title" maxlength="100" required value="<?= e($row['title']) ?>"></div>
    <div><label for="amount">Amount (BDT)</label><input id="amount" name="amount" type="number" step="0.01" min="0.01" required value="<?= e((string)$row['amount']) ?>"></div>
    <div><label for="cat">Category</label>
      <select id="cat" name="category_id" required>
        <?php foreach (categories() as $c): ?><option value="<?= $c['id'] ?>" <?= $row['category_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
      </select></div>
    <div><label for="d">Date</label><input id="d" name="spent_on" type="date" max="<?= date('Y-m-d') ?>" required value="<?= e($row['spent_on']) ?>"></div>
    <div><label for="note">Note</label><input id="note" name="note" maxlength="300" value="<?= e($row['note']) ?>"></div>
    <div class="end"><button><?= $id ? 'Save changes' : 'Add expense' ?></button></div>
  </div>
</form>
<p><a href="expenses.php">Back to list</a></p>
</section>
<?php include 'footer.php'; ?>
