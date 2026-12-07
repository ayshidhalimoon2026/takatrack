<?php
// Database connection + shared helpers (PDO with prepared statements)
declare(strict_types=1);
session_start();
date_default_timezone_set('Asia/Dhaka');

const DB_HOST = 'localhost';
const DB_NAME = 'takatrack';
const DB_USER = 'root';
const DB_PASS = '';          // change to your MySQL password

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
    }
    return $pdo;
}

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); } // XSS defence

function csrf_token(): string {
    return $_SESSION['t'] ??= bin2hex(random_bytes(16));
}
function csrf_check(): void {
    if (!hash_equals($_SESSION['t'] ?? '', $_POST['t'] ?? '')) {
        http_response_code(400); exit('Invalid form token.');
    }
}
function flash(string $type, string $msg): void { $_SESSION['flash'][] = [$type, $msg]; }

function categories(): array {
    return db()->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
}

/** Server-side validation. Returns [cleanData, errors]. */
function validate(array $in): array {
    $err = []; $d = [];
    $d['title'] = trim($in['title'] ?? '');
    if ($d['title'] === '' || mb_strlen($d['title']) > 100) $err[] = 'Title is required (max 100 characters).';

    $amt = $in['amount'] ?? '';
    if (!is_numeric($amt) || (float)$amt <= 0 || (float)$amt > 99999999.99) $err[] = 'Amount must be a positive number.';
    $d['amount'] = round((float)$amt, 2);

    $dt = DateTime::createFromFormat('!Y-m-d', $in['spent_on'] ?? '');
    if (!$dt || $dt->format('Y-m-d') !== $in['spent_on']) $err[] = 'Enter a valid date.';
    elseif ($dt > new DateTime('today')) $err[] = 'Date cannot be in the future.';
    $d['spent_on'] = $in['spent_on'] ?? '';

    $d['category_id'] = (int)($in['category_id'] ?? 0);
    $st = db()->prepare('SELECT 1 FROM categories WHERE id = ?');
    $st->execute([$d['category_id']]);
    if (!$st->fetchColumn()) $err[] = 'Choose a valid category.';

    $d['note'] = mb_substr(trim($in['note'] ?? ''), 0, 300);
    return [$d, $err];
}

/** Build WHERE clause from GET filters (shared by list and CSV export). */
function filters(array $g): array {
    $w = ['1=1']; $p = [];
    if (!empty($g['category'])) { $w[] = 'e.category_id = ?'; $p[] = (int)$g['category']; }
    if (!empty($g['start']))    { $w[] = 'e.spent_on >= ?';   $p[] = $g['start']; }
    if (!empty($g['end']))      { $w[] = 'e.spent_on <= ?';   $p[] = $g['end']; }
    if (!empty($g['q']))        { $w[] = 'e.title LIKE ?';    $p[] = '%' . $g['q'] . '%'; }
    return [implode(' AND ', $w), $p];
}
