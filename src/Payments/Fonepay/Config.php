<?php
declare(strict_types=1);

namespace Acn\Payments\Fonepay;

final class Config
{
    public function __construct(
        public readonly string $env,
        public readonly string $pid,
        public readonly string $secret,
        public readonly string $appUrl,
        public readonly int $attemptTtlMin = 30,
    ) {
        if (!in_array($env, ['dev', 'live'], true)) {
            throw new \InvalidArgumentException('FONEPAY_ENV must be dev or live');
        }
        if ($pid === '' || $secret === '') {
            throw new \InvalidArgumentException('FONEPAY_PID and FONEPAY_SECRET are required');
        }
    }

    public static function fromEnv(): self
    {
        $g = static fn(string $k, string $d = ''): string => (string)(getenv($k) !== false ? getenv($k) : $d);
        return new self(
            $g('FONEPAY_ENV', 'dev'),
            $g('FONEPAY_PID'),
            $g('FONEPAY_SECRET'),
            rtrim($g('APP_URL'), '/'),
            (int)$g('FONEPAY_ATTEMPT_TTL_MIN', '30'),
        );
    }

    public function paymentUrl(): string
    {
        return $this->env === 'live'
            ? 'https://clientapi.fonepay.com/api/merchantRequest'
            : 'https://dev-clientapi.fonepay.com/api/merchantRequest';
    }

    public function verifyUrl(): string
    {
        return $this->paymentUrl() . '/verificationMerchant';
    }

    public function returnUrl(): string
    {
        return $this->appUrl . '/pay/fonepay/return.php';
    }
}
