<?php
// api/products.php
require __DIR__ . '/db.php';
header('Access-Control-Allow-Origin: *');

$rows = $pdo->query('SELECT * FROM product ORDER BY category, name')->fetchAll();
json_out($rows);
