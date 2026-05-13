<?php
// api/tamalbits.php
require __DIR__ . '/db.php';
header('Access-Control-Allow-Origin: *');

$personId = $_GET['person_id'] ?? '';
if (!$personId) json_out(['error' => 'person_id requerido'], 400);

$stmt = $pdo->prepare('SELECT COALESCE(SUM(tamalbits_earned), 0) AS total FROM expense WHERE person_id = ?');
$stmt->execute([$personId]);
json_out($stmt->fetch());
