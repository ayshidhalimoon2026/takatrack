<?php
require 'config.php';
require_login();
[$where, $params] = filters($_GET);
$st = db()->prepare("SELECT e.spent_on, e.title, c.name, e.amount, e.note FROM expenses e
    JOIN categories c ON c.id = e.category_id WHERE $where ORDER BY e.spent_on");
$st->execute($params);
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="expenses.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, ['Date', 'Title', 'Category', 'Amount', 'Note']);
while ($r = $st->fetch(PDO::FETCH_NUM)) {
    $r[1] = preg_match('/^[=+\-@]/', $r[1]) ? "'" . $r[1] : $r[1];  // block CSV formula injection
    fputcsv($out, $r);
}
