<?php
declare(strict_types=1);

namespace Acn\Payments\Fonepay;

/**
 * Fonepay web-payment helper: builds the signed redirect URL and verifies results.
 * Field orders follow Fonepay's web integration spec; confirm in the dev sandbox.
 */
final class Client
{
    public function __construct(private Config $cfg) {}

    public static function amount(int $npr): string
    {
        return number_format($npr, 2, '.', '');
    }

    public function sign(string $message): string
    {
        return hash_hmac('sha512', $message, $this->cfg->secret);
    }

    /** @return array<string,string> */
    public function requestParams(string $prn, int $amountNpr, string $remarks1, string $remarks2 = 'N/A'): array
    {
        $dt = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kathmandu')))->format('m/d/Y');
        $p = [
            'PID' => $this->cfg->pid,
            'MD'  => 'P',
            'PRN' => $prn,
            'AMT' => self::amount($amountNpr),
            'CRN' => 'NPR',
            'DT'  => $dt,
            'R1'  => $remarks1,
            'R2'  => $remarks2,
            'RU'  => $this->cfg->returnUrl(),
        ];
        $p['DV'] = $this->sign(implode(',', [
            $p['PID'], $p['MD'], $p['PRN'], $p['AMT'], $p['CRN'], $p['DT'], $p['R1'], $p['R2'], $p['RU'],
        ]));
        return $p;
    }

    public function redirectUrl(array $params): string
    {
        return $this->cfg->paymentUrl() . '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
    }

    /** DV for the server-to-server verification call. */
    public function verifyDv(string $amt, string $prn, string $bid, string $uid): string
    {
        return $this->sign(implode(',', [$this->cfg->pid, $amt, $prn, $bid, $uid]));
    }

    /**
     * Ask Fonepay directly whether the payment really succeeded.
     * Returns true only when the response clearly says success.
     */
    public function verifyWithFonepay(string $amt, string $prn, string $bid, string $uid): bool
    {
        $query = http_build_query([
            'PRN' => $prn,
            'PID' => $this->cfg->pid,
            'BID' => $bid,
            'AMT' => $amt,
            'UID' => $uid,
            'DV'  => $this->verifyDv($amt, $prn, $bid, $uid),
        ]);
        $ch = curl_init($this->cfg->verifyUrl() . '?' . $query);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);
        $body = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($body === false || $code !== 200) {
            return false;
        }
        return self::parseVerification((string)$body);
    }

    public static function parseVerification(string $body): bool
    {
        $xml = @simplexml_load_string($body);
        if ($xml === false) {
            return false;
        }
        return strtolower(trim((string)($xml->success ?? ''))) === 'true';
    }
}
