<?php
declare(strict_types=1);

// Run every 10 minutes: php cron/expire_attempts.php
require dirname(__DIR__) . '/src/bootstrap.php';

use Acn\Payments\Fonepay\{Config, Store};

$n = (new Store(acn_pdo()))->expireOldAttempts(Config::fromEnv()->attemptTtlMin);
echo "expired {$n} attempts\n";
