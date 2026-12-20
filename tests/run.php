<?php
declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

use Acn\Payments\Fonepay\{Client, Config};

$fail = 0;
function check(string $name, bool $ok): void
{
    global $fail;
    echo ($ok ? 'PASS ' : 'FAIL ') . $name . "\n";
    if (!$ok) { $fail++; }
}

$cfg = new Config('dev', 'TESTPID', 'secret123', 'https://shop.example');
$c = new Client($cfg);

check('amount formats with 2 decimals', Client::amount(800) === '800.00');

$p = $c->requestParams('A1T0011aabb', 800, 'ACN X1');
$expected = hash_hmac('sha512', implode(',', [
    'TESTPID', 'P', 'A1T0011aabb', '800.00', 'NPR', $p['DT'], 'ACN X1', 'N/A', 'https://shop.example/pay/fonepay/return.php',
]), 'secret123');
check('request DV matches PID,MD,PRN,AMT,CRN,DT,R1,R2,RU order', $p['DV'] === $expected);
check('return URL under 150 chars', strlen($p['RU']) <= 150);
check('PRN within 25 chars', strlen($p['PRN']) <= 25);
check('DT is m/d/Y', (bool)preg_match('#^\d{2}/\d{2}/\d{4}$#', $p['DT']));

$url = $c->redirectUrl($p);
check('redirect uses dev host', str_starts_with($url, 'https://dev-clientapi.fonepay.com/api/merchantRequest?'));

$vdv = hash_hmac('sha512', 'TESTPID,800.00,A1T0011aabb,BANK,UID9', 'secret123');
check('verify DV order PID,AMT,PRN,BID,UID', $c->verifyDv('800.00', 'A1T0011aabb', 'BANK', 'UID9') === $vdv);

check('parse success true', Client::parseVerification('<response><success>true</success></response>') === true);
check('parse success false', Client::parseVerification('<response><success>false</success></response>') === false);
check('parse garbage', Client::parseVerification('not xml') === false);

$live = new Client(new Config('live', 'P', 'S', 'https://x.example'));
check('live url differs', str_starts_with($live->redirectUrl(['a' => 'b']), 'https://clientapi.fonepay.com/'));

exit($fail === 0 ? 0 : 1);
