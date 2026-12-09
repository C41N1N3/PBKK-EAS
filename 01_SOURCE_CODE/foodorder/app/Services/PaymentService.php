<?php

namespace App\Services;

use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use CodeIgniter\Database\BaseConnection;
use Config\Database;

/**
 * Handles demo payment settlement, QRIS PNG generation, and refunds.
 */
final class PaymentService
{
    public const VALID_METHODS = ['qris', 'bank_va', 'e_wallet', 'cod'];
    public const VALID_BANKS   = ['BCA', 'BNI', 'BRI', 'Mandiri'];
    public const VALID_WALLETS = ['GoPay', 'OVO', 'DANA', 'ShopeePay'];

    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? Database::connect();
    }

    public function qrisPng(string $orderCode, int $amount): string
    {
        $options = new QROptions([
            'outputInterface'  => QRGdImagePNG::class,
            'eccLevel'         => 'M',
            'scale'            => 7,
            'outputBase64'     => false,
            'imageTransparent' => false,
        ]);

        $payload = sprintf('ID.CO.FOODORDER.QRIS|ORDER=%s|AMOUNT=%d|CURR=IDR', $orderCode, $amount);

        return (string) (new QRCode($options))->render($payload);
    }

    public function makeVirtualAccount(string $orderCode, int $userId, string $bank): string
    {
        $prefixes = ['BCA' => '3908', 'BNI' => '9881', 'BRI' => '8881', 'Mandiri' => '8950'];
        $prefix   = $prefixes[$bank] ?? '8800';
        $hash     = substr(hash('sha256', $orderCode . '|' . $userId . '|' . $bank), 0, 10);
        $digits   = '';
        foreach (str_split($hash) as $ch) {
            $digits .= ctype_digit($ch) ? $ch : (string) (ord($ch) % 10);
        }

        return $prefix . str_pad($digits, 10, '0');
    }

    /**
     * @return array{ok: bool, error: ?string}
     */
    public function confirmDemoPayment(
        string $orderCode,
        int $actorUserId,
        string $method,
        string $channelName,
        string $accountNumber = ''
    ): array {
        if (! in_array($method, self::VALID_METHODS, true)) {
            return ['ok' => false, 'error' => 'Metode pembayaran tidak dikenali.'];
        }

        $now = date('Y-m-d H:i:s');
        $this->db->transBegin();

        $order = $this->db->query(
            'SELECT * FROM orders WHERE order_code = ? FOR UPDATE',
            [$orderCode]
        )->getRowArray();

        if (! is_array($order) || (int) $order['user_id'] !== $actorUserId) {
            $this->db->transRollback();

            return ['ok' => false, 'error' => 'Pesanan tidak ditemukan.'];
        }

        if ($order['status'] !== 'pending_payment') {
            $this->db->transRollback();

            return ['ok' => false, 'error' => 'Pesanan sudah berstatus ' . $order['status'] . '.'];
        }

        if (strtotime((string) $order['expires_at']) < time()) {
            $this->db->transRollback();
            (new OrderService($this->db))->expireOverdueOrders();

            return ['ok' => false, 'error' => 'Batas pembayaran 15 menit telah habis. Stok telah dikembalikan.'];
        }

        $channel = trim($channelName);
        if ($method === 'qris') {
            $channel       = 'QRIS FoodOrder';
            $accountNumber = 'QRIS';
        } elseif ($method === 'bank_va') {
            $channel       = in_array($channel, self::VALID_BANKS, true) ? $channel : 'BCA';
            $accountNumber = $this->makeVirtualAccount($orderCode, $actorUserId, $channel);
        } elseif ($method === 'e_wallet') {
            $channel = in_array($channel, self::VALID_WALLETS, true) ? $channel : 'GoPay';
            $clean   = preg_replace('/\D/', '', $accountNumber) ?? '';
            if (! preg_match('/^08[0-9]{8,12}$/', $clean)) {
                $this->db->transRollback();

                return ['ok' => false, 'error' => 'Masukkan nomor E-Wallet valid (diawali 08, 10-14 digit).'];
            }
            $accountNumber = $clean;
        } else {
            $channel       = 'Bayar di Tempat (COD)';
            $accountNumber = 'CASH';
        }

        $this->db->table('payments')
            ->where('order_id', (int) $order['id'])
            ->update([
                'payment_method' => $method,
                'channel_name'   => $channel,
                'account_number' => $accountNumber,
                'status'         => 'paid',
                'paid_at'        => $now,
                'updated_at'     => $now,
            ]);

        $this->db->table('orders')
            ->where('id', (int) $order['id'])
            ->update(['status' => 'confirmed', 'updated_at' => $now]);

        $this->db->table('order_status_logs')->insert([
            'order_id'      => (int) $order['id'],
            'actor_user_id' => $actorUserId,
            'from_status'   => 'pending_payment',
            'to_status'     => 'confirmed',
            'note'          => "Pembayaran {$channel} terverifikasi",
            'created_at'    => $now,
        ]);

        $this->db->table('activity_logs')->insert([
            'user_id'     => $actorUserId,
            'action'      => 'Pembayaran berhasil',
            'object_type' => 'order',
            'object_id'   => (int) $order['id'],
            'metadata'    => json_encode(['order_code' => $orderCode, 'channel' => $channel]),
            'created_at'  => $now,
        ]);

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();

            return ['ok' => false, 'error' => 'Gagal memproses pembayaran.'];
        }

        $this->db->transCommit();

        return ['ok' => true, 'error' => null];
    }
}
