<?php
declare(strict_types=1);

namespace Acn\Payments\Fonepay;

/** Owner alert when an order is paid and ready to deliver. Never blocks payment. */
final class Notifier
{
    public static function paid(string $orderCode, int $amount, string $txnId): void
    {
        $msg = "PAID order {$orderCode} - Rs {$amount} - txn {$txnId}. Ready to deliver.";
        $token = (string)getenv('TELEGRAM_BOT_TOKEN');
        $chat = (string)getenv('TELEGRAM_CHAT_ID');
        if ($token === '' || $chat === '') {
            error_log('[acn-pay] ' . $msg);
            return;
        }
        try {
            $ch = curl_init("https://api.telegram.org/bot{$token}/sendMessage");
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => ['chat_id' => $chat, 'text' => $msg],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 8,
            ]);
            curl_exec($ch);
            curl_close($ch);
        } catch (\Throwable $e) {
            error_log('[acn-pay] alert failed: ' . $e->getMessage());
        }
    }
}
