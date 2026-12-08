<?php
require 'config.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }  // deletes only via POST
csrf_check();
$st = db()->prepare('DELETE FROM expenses WHERE id = ?');
$st->execute([(int)($_POST['id'] ?? 0)]);
flash('ok', 'Expense deleted.');
header('Location: expenses.php');
