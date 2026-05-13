<?php
// api/expenses.php
require __DIR__ . '/db.php';
header('Access-Control-Allow-Origin: *');

$personId = $_GET['person_id'] ?? '';
if (!$personId) json_out(['error' => 'person_id requerido'], 400);

$stmt = $pdo->prepare(
    'SELECT e.*, p.name AS product_name
     FROM expense e
     JOIN product p ON p.id = e.product_id
     WHERE e.person_id = ?
     ORDER BY e.created_at DESC'
);
$stmt->execute([$personId]);
json_out($stmt->fetchAll());
