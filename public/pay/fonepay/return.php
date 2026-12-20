<?php
declare(strict_types=1);

require dirname(__DIR__, 3) . '/src/bootstrap.php';

use Acn\Payments\Fonepay\{Client, Config, Notifier, Store};

// Fonepay sends the buyer back here. The browser is never trusted:
// we match the attempt, check amount, then confirm directly with Fonepay.
function page(string $title, string $msg, int $status = 200): never
{
    http_response_code($status);
    echo '<!doctype html><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">'
       . '<title>' . htmlspecialchars($title) . '</title>'
       . '<body style="font-family:sans-serif;max-width:480px;margin:10vh auto;padding:0 16px">'
       . '<h2>' . htmlspecialchars($title) . '</h2><p>' . htmlspecialchars($msg) . '</p>'
       . '<p>Questions? WhatsApp 9803289471.</p></body>';
    exit;
}

$p = static fn(string $k): string => trim((string)($_GET[$k] ?? ''));
$prn = $p('PRN');
$cfg = Config::fromEnv();
$store = new Store(acn_pdo());
$client = new Client($cfg);

$attempt = $prn !== '' ? $store->findAttempt($prn) : null;
if ($attempt === null) {
    page('Payment not found', 'We could not match this payment.', 404);
}
if ($attempt['status'] === 'paid') {
    page('Payment received', 'Your payment is already confirmed. We will deliver shortly.');
}
if ($attempt['status'] !== 'initiated') {
    page('Payment expired', 'This payment session is closed. Please place the order again or contact us.', 410);
}

$ok = $p('PID') === $cfg->pid
    && strtolower($p('PS')) === 'true'
    && strtolower($p('RC')) === 'successful';

$expectedAmt = Client::amount($attempt['amount']);
if ($ok && abs((float)$p('P_AMT') - (float)$expectedAmt) > 0.001) {
    $ok = false; // amount mismatch: never accept
}

if (!$ok) {
    $store->markFailed($prn, 'callback rejected: PS=' . $p('PS') . ' RC=' . $p('RC'));
    page('Payment not completed', 'The payment was not completed. You have not been charged for this order, or it will be reviewed by us.');
}

$uid = $p('UID');
$bid = $p('BID') !== '' ? $p('BID') : $p('BC');
if ($uid === '' || !$client->verifyWithFonepay($expectedAmt, $prn, $bid, $uid)) {
    // Do not mark paid; owner can reconcile manually with the Fonepay panel.
    error_log("[acn-pay] verification failed PRN={$prn} UID={$uid}");
    page('Payment under review', 'We are confirming your payment with Fonepay. If money was deducted, WhatsApp us your order code.', 202);
}

$orderCode = $store->orderCodeById($attempt['order_id']);

if ($store->settlePaid($prn, $attempt['order_id'], $uid)) {
    Notifier::paid($orderCode, $attempt['amount'], $uid);
}
page('Payment received', 'Thank you! Order ' . $orderCode . ' is paid. We will deliver your top-up shortly.');
