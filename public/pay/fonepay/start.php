<?php
declare(strict_types=1);

require dirname(__DIR__, 3) . '/src/bootstrap.php';

use Acn\Payments\Fonepay\{Client, Config, Store};

// POST order_code=ACN123 -> redirect buyer to Fonepay.
// The amount always comes from the database, never from the browser.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

$code = trim((string)($_POST['order_code'] ?? ''));
if ($code === '' || strlen($code) > 20) {
    http_response_code(400);
    exit('Invalid order');
}

$store = new Store(acn_pdo());
$order = $store->findOrderByCode($code);
if ($order === null || $order['payment_status'] === 'paid' || $order['total'] <= 0) {
    http_response_code(404);
    exit('Order not payable');
}

$client = new Client(Config::fromEnv());
$prn = substr('A' . $order['id'] . 'T' . bin2hex(random_bytes(4)), 0, 25);
$store->createAttempt($order['id'], $prn, $order['total']);

$params = $client->requestParams($prn, $order['total'], 'ACN ' . $order['code']);
header('Location: ' . $client->redirectUrl($params), true, 302);
