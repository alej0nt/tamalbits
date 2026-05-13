<?php
// api/balance.php
require __DIR__ . '/db.php';
header('Access-Control-Allow-Origin: *');

$personId = $_GET['person_id'] ?? '';
if (!$personId) json_out(['error' => 'person_id requerido'], 400);

$res = bank_api("/api/account/$personId");
json_out($res['body'], $res['code']);
