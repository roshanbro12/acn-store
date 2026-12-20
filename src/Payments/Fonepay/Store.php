<?php
declare(strict_types=1);

namespace Acn\Payments\Fonepay;

use PDO;

/**
 * Database access for payment attempts and order payment status.
 * The `orders` columns used here (code, total, payment_status, paid_at,
 * payment_txn) are assumptions: adjust the SQL to match the live schema.
 */
final class Store
{
    public function __construct(private PDO $db)
    {
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    /** @return array{id:int,code:string,total:int,payment_status:string}|null */
    public function findOrderByCode(string $code): ?array
    {
        $s = $this->db->prepare('SELECT id, code, total, payment_status FROM orders WHERE code = ? LIMIT 1');
        $s->execute([$code]);
        $r = $s->fetch(PDO::FETCH_ASSOC);
        return $r ? ['id' => (int)$r['id'], 'code' => $r['code'], 'total' => (int)$r['total'], 'payment_status' => $r['payment_status']] : null;
    }

    public function orderCodeById(int $id): string
    {
        $s = $this->db->prepare('SELECT code FROM orders WHERE id = ?');
        $s->execute([$id]);
        return (string)$s->fetchColumn();
    }

    public function createAttempt(int $orderId, string $prn, int $amount): void
    {
        $s = $this->db->prepare(
            "INSERT INTO payment_attempts (order_id, prn, amount, status, created_at) VALUES (?, ?, ?, 'initiated', NOW())"
        );
        $s->execute([$orderId, $prn, $amount]);
    }

    /** @return array{id:int,order_id:int,prn:string,amount:int,status:string}|null */
    public function findAttempt(string $prn): ?array
    {
        $s = $this->db->prepare('SELECT id, order_id, prn, amount, status FROM payment_attempts WHERE prn = ? LIMIT 1');
        $s->execute([$prn]);
        $r = $s->fetch(PDO::FETCH_ASSOC);
        return $r ? ['id' => (int)$r['id'], 'order_id' => (int)$r['order_id'], 'prn' => $r['prn'], 'amount' => (int)$r['amount'], 'status' => $r['status']] : null;
    }

    public function markFailed(string $prn, string $reason): void
    {
        $s = $this->db->prepare("UPDATE payment_attempts SET status='failed', note=?, updated_at=NOW() WHERE prn=? AND status='initiated'");
        $s->execute([substr($reason, 0, 250), $prn]);
    }

    /**
     * Marks attempt + order paid exactly once. Returns false when the attempt
     * was already settled (duplicate callback), so nothing is applied twice.
     */
    public function settlePaid(string $prn, int $orderId, string $txnId): bool
    {
        $this->db->beginTransaction();
        try {
            $a = $this->db->prepare(
                "UPDATE payment_attempts SET status='paid', txn_id=?, updated_at=NOW() WHERE prn=? AND status='initiated'"
            );
            $a->execute([$txnId, $prn]);
            if ($a->rowCount() !== 1) {
                $this->db->rollBack();
                return false;
            }
            $o = $this->db->prepare(
                "UPDATE orders SET payment_status='paid', paid_at=NOW(), payment_txn=? WHERE id=? AND payment_status<>'paid'"
            );
            $o->execute([$txnId, $orderId]);
            $this->db->commit();
            return true;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function expireOldAttempts(int $ttlMinutes): int
    {
        $s = $this->db->prepare(
            "UPDATE payment_attempts SET status='expired', updated_at=NOW()
             WHERE status='initiated' AND created_at < (NOW() - INTERVAL ? MINUTE)"
        );
        $s->execute([$ttlMinutes]);
        return $s->rowCount();
    }
}
