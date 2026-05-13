<?php
// api/expense.php
require __DIR__ . '/db.php';
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_out(['error' => 'Método no permitido'], 405);

$data      = json_decode(file_get_contents('php://input'), true);
$personId  = trim($data['person_id']  ?? '');
$productId = (int)($data['product_id'] ?? 0);
$desc      = trim($data['description'] ?? '');

if (!$personId || !$productId) json_out(['error' => 'Campos requeridos: person_id, product_id'], 400);

// 1. Obtener producto
$stmt = $pdo->prepare('SELECT * FROM product WHERE id = ?');
$stmt->execute([$productId]);
$product = $stmt->fetch();
if (!$product) json_out(['error' => 'Producto no encontrado'], 404);

$amount = (float)$product['price'];

// 2. Verificar saldo en la API
$balRes = bank_api("/api/account/$personId");
error_log("Respuesta banco GET: " . json_encode($balRes));

if ($balRes['code'] !== 200) json_out(['error' => 'No se pudo consultar el saldo', 'detail' => $balRes['body']], 502);

$balance = (float)(
    $balRes['body']['balance']        ??
    $balRes['body']['saldo']          ??
    $balRes['body']['currentBalance'] ??
    $balRes['body']['amount']         ??
    0
);

// Muestra qué campo llegó si el saldo es 0, para diagnosticar
if ($balance === 0.0) {
    json_out([
        'error'         => 'No se pudo leer el saldo (campo desconocido o saldo real es 0)',
        'bank_response' => $balRes['body'],
    ], 422);
}

if ($balance < $amount) json_out(['error' => 'Saldo insuficiente', 'balance' => $balance], 422);

// 3. Descontar en la API
$deductRes = bank_api(
    "/api/account/$personId/deduct",
    'POST',
    ['amount' => $amount, 'reason' => $product['name']]
);
error_log("Respuesta banco POST deduct: " . json_encode($deductRes));

if ($deductRes['code'] !== 200) json_out(['error' => 'Error al descontar saldo en API', 'detail' => $deductRes['body']], 502);

// 4. Calcular Tamalbits (solo si es orejas de pollo)
$tamalbits = $product['is_chicken_ears'] ? (int)floor($amount / 10) : 0;

// 5. Guardar en DB
$ins = $pdo->prepare(
    'INSERT INTO expense (person_id, product_id, amount, category, description, tamalbits_earned)
     VALUES (?, ?, ?, ?, ?, ?)'
);
$ins->execute([$personId, $productId, $amount, $product['category'], $desc, $tamalbits]);

json_out([
    'success'          => true,
    'amount'           => $amount,
    'tamalbits_earned' => $tamalbits,
    'new_balance'      => $deductRes['body'],
]);