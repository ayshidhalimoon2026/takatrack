<?php
require 'config.php';
$title = 'About'; $page = 'about';
include 'header.php';
?>
<section class="panel"><h2>About this project</h2>
<p>A database-driven web application built for CSE 3120 (Web Programming), University of Liberal Arts Bangladesh. It helps users build good financial habits by recording and reviewing daily spending.</p></section>
<div class="two">
<section class="panel"><h2>Technology</h2><ul>
  <li>Frontend: HTML5, CSS3 (responsive grid, no framework)</li>
  <li>Backend: PHP 8 with PDO</li>
  <li>Database: MySQL / MariaDB (InnoDB, foreign keys)</li></ul></section>
<section class="panel"><h2>Security and ethics</h2><ul>
  <li>Prepared statements block SQL injection</li>
  <li>Output escaping blocks XSS; CSRF tokens protect every form</li>
  <li>Data minimisation: no bank or card details are stored</li>
  <li>CSV export neutralises spreadsheet formula injection</li></ul></section>
</div>
<section class="panel"><h2>Author</h2><p>Your Name · Student ID · Section 01 · Fall 2026</p></section>
<?php include 'footer.php'; ?>
