<?php

namespace App\Services;

use App\Models\CartItemModel;
use App\Models\OrderModel;
use CodeIgniter\Database\BaseConnection;
use Config\Database;

/**
 * Manages FoodOrder cart operations, atomic checkout, TTL expiration, cancellations, and role-based fulfillment transitions.
 */
final class OrderService
{
    public const SERVICE_FEE  = 2500;
    public const DELIVERY_FEE = 10000;
    public const ORDER_TTL_SECONDS = 900; // 15 minutes

    private BaseConnection $db;
    private OrderModel $orders;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db     = $db ?? Database::connect();
        $this->orders = new OrderModel($this->db);
    }

    /**
     * @return array{ok: bool, error: ?string}
     */
    public function addToCart(int $userId, int $menuId, int $qty = 1, string $notes = ''): array
    {
        if ($qty < 1 || $qty > 20) {
            return ['ok' => false, 'error' => 'Jumlah porsi harus antara 1 sampai 20.'];
        }

        $menu = $this->db->table('menus')
            ->where('id', $menuId)
            ->where('deleted_at IS NULL')
            ->get()
            ->getRowArray();

        if (! is_array($menu) || $menu['status'] !== 'available') {
            return ['ok' => false, 'error' => 'Menu sedang tidak tersedia.'];
        }

        $existing = $this->db->table('cart_items')
            ->where('user_id', $userId)
            ->where('menu_id', $menuId)
            ->get()
            ->getRowArray();

        $newQty = $qty + (is_array($existing) ? (int) $existing['quantity'] : 0);
        if ($newQty > (int) $menu['stock']) {
            return ['ok' => false, 'error' => "Stok {$menu['name']} tersisa {$menu['stock']} porsi."];
        }

        $now = date('Y-m-d H:i:s');
        if (is_array($existing)) {
            $mergedNotes = trim($notes) !== '' ? trim($notes) : ($existing['notes'] ?? null);
            $this->db->table('cart_items')
                ->where('id', (int) $existing['id'])
                ->update(['quantity' => $newQty, 'notes' => $mergedNotes, 'updated_at' => $now]);
        } else {
            $this->db->table('cart_items')->insert([
                'user_id'    => $userId,
                'menu_id'    => $menuId,
                'quantity'   => $qty,
                'notes'      => trim($notes) !== '' ? trim($notes) : null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        return ['ok' => true, 'error' => null];
    }

    /**
     * @return array{ok: bool, error: ?string}
     */
    public function updateCartItem(int $userId, int $cartItemId, int $qty, string $notes = ''): array
    {
        $row = $this->db->table('cart_items')
            ->where('id', $cartItemId)
            ->where('user_id', $userId)
            ->get()
            ->getRowArray();

        if (! is_array($row)) {
            return ['ok' => false, 'error' => 'Item keranjang tidak ditemukan.'];
        }

        if ($qty <= 0) {
            $this->db->table('cart_items')->where('id', $cartItemId)->delete();

            return ['ok' => true, 'error' => null];
        }

        $menu = $this->db->table('menus')->where('id', (int) $row['menu_id'])->get()->getRowArray();
        if (! is_array($menu) || $qty > (int) $menu['stock']) {
            $s = (int) ($menu['stock'] ?? 0);

            return ['ok' => false, 'error' => "Jumlah melebihi sisa stok ({$s} porsi)."];
        }

        $this->db->table('cart_items')
            ->where('id', $cartItemId)
            ->update([
                'quantity'   => $qty,
                'notes'      => trim($notes) !== '' ? trim($notes) : null,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        return ['ok' => true, 'error' => null];
    }

    /**
     * Atomically reserves stock and creates order + items + payment record from the customer's cart.
     *
     * @return array{ok: bool, order: ?array<string, mixed>, error: ?string}
     */
    public function checkoutFromCart(
        int $userId,
        string $orderType,
        string $deliveryAddress,
        string $tableNumber,
        string $deliveryNotes,
        string $paymentMethod
    ): array {
        $this->expireOverdueOrders();

        if (! in_array($orderType, ['delivery', 'pickup', 'dine_in'], true)) {
            return ['ok' => false, 'order' => null, 'error' => 'Tipe layanan tidak valid.'];
        }
        if ($orderType === 'delivery' && mb_strlen(trim($deliveryAddress)) < 8) {
            return ['ok' => false, 'order' => null, 'error' => 'Alamat pengantaran wajib diisi minimal 8 karakter.'];
        }
        if ($orderType === 'dine_in' && trim($tableNumber) === '') {
            return ['ok' => false, 'order' => null, 'error' => 'Nomor meja wajib diisi untuk layanan Makan di Tempat.'];
        }
        if (! in_array($paymentMethod, PaymentService::VALID_METHODS, true)) {
            $paymentMethod = 'qris';
        }

        $cart = (new CartItemModel($this->db))->getUserCart($userId);
        if ($cart === []) {
            return ['ok' => false, 'order' => null, 'error' => 'Keranjang belanja masih kosong.'];
        }

        $now = date('Y-m-d H:i:s');
        $this->db->transBegin();

        $subtotal = 0;
        $orderLines = [];
        foreach ($cart as $ci) {
            $menuId = (int) $ci['menu_id'];
            $qty    = (int) $ci['quantity'];
            $locked = $this->db->query(
                'SELECT * FROM menus WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
                [$menuId]
            )->getRowArray();

            if (! is_array($locked) || $locked['status'] !== 'available') {
                $this->db->transRollback();

                return ['ok' => false, 'order' => null, 'error' => "Menu {$ci['menu_name']} sedang tidak tersedia."];
            }

            if ((int) $locked['stock'] < $qty) {
                $this->db->transRollback();

                return ['ok' => false, 'order' => null, 'error' => "Stok {$locked['name']} hanya tersisa {$locked['stock']}."];
            }

            $this->db->query(
                'UPDATE menus SET stock = stock - ?, updated_at = ? WHERE id = ?',
                [$qty, $now, $menuId]
            );

            $lineSub   = (int) $locked['price'] * $qty;
            $subtotal += $lineSub;

            $orderLines[] = [
                'menu_id'             => $menuId,
                'menu_name_snapshot'  => $locked['name'],
                'unit_price_snapshot' => (int) $locked['price'],
                'quantity'            => $qty,
                'subtotal'            => $lineSub,
                'notes'               => $ci['notes'],
            ];
        }

        $deliveryFee = $orderType === 'delivery' ? self::DELIVERY_FEE : 0;
        $serviceFee  = self::SERVICE_FEE;
        $totalAmount = $subtotal + $deliveryFee + $serviceFee;
        $orderCode   = 'ORD-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $expiresAt   = date('Y-m-d H:i:s', time() + self::ORDER_TTL_SECONDS);

        $this->db->table('orders')->insert([
            'order_code'       => $orderCode,
            'user_id'          => $userId,
            'order_type'       => $orderType,
            'table_number'     => $orderType === 'dine_in' ? trim($tableNumber) : null,
            'delivery_address' => $orderType === 'delivery' ? trim($deliveryAddress) : 'Dapur Pusat FoodOrder (Ambil / Dine-in)',
            'delivery_notes'   => trim($deliveryNotes) !== '' ? trim($deliveryNotes) : null,
            'subtotal'         => $subtotal,
            'delivery_fee'     => $deliveryFee,
            'service_fee'      => $serviceFee,
            'discount'         => 0,
            'total_amount'     => $totalAmount,
            'status'           => 'pending_payment',
            'expires_at'       => $expiresAt,
            'created_at'       => $now,
            'updated_at'       => $now,
        ]);
        $orderId = (int) $this->db->insertID();

        foreach ($orderLines as &$line) {
            $line['order_id'] = $orderId;
        }
        unset($line);
        $this->db->table('order_items')->insertBatch($orderLines);

        $payRef = 'PAY-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $this->db->table('payments')->insert([
            'order_id'          => $orderId,
            'payment_reference' => $payRef,
            'payment_method'    => $paymentMethod,
            'amount'            => $totalAmount,
            'status'            => 'pending',
            'created_at'        => $now,
            'updated_at'        => $now,
        ]);

        $this->db->table('order_status_logs')->insert([
            'order_id'      => $orderId,
            'actor_user_id' => $userId,
            'from_status'   => null,
            'to_status'     => 'pending_payment',
            'note'          => "Pesanan {$orderCode} dibuat via checkout",
            'created_at'    => $now,
        ]);

        $this->db->table('cart_items')->where('user_id', $userId)->delete();

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();

            return ['ok' => false, 'order' => null, 'error' => 'Gagal menyimpan pesanan.'];
        }

        $this->db->transCommit();

        return ['ok' => true, 'order' => $this->orders->findDetailedByCode($orderCode), 'error' => null];
    }

    /**
     * @return array{ok: bool, error: ?string}
     */
    public function cancelOrder(string $orderCode, int $actorUserId, bool $bypassOwnership = false): array
    {
        $now = date('Y-m-d H:i:s');
        $this->db->transBegin();

        $order = $this->db->query(
            'SELECT * FROM orders WHERE order_code = ? FOR UPDATE',
            [$orderCode]
        )->getRowArray();

        if (! is_array($order) || (! $bypassOwnership && (int) $order['user_id'] !== $actorUserId)) {
            $this->db->transRollback();

            return ['ok' => false, 'error' => 'Pesanan tidak ditemukan.'];
        }

        if (! in_array($order['status'], ['pending_payment', 'confirmed'], true)) {
            $this->db->transRollback();

            return ['ok' => false, 'error' => 'Pesanan yang sedang dimasak atau dikirim tidak dapat dibatalkan.'];
        }

        $items = $this->db->table('order_items')->where('order_id', (int) $order['id'])->get()->getResultArray();
        foreach ($items as $item) {
            $this->db->query(
                'UPDATE menus SET stock = stock + ?, updated_at = ? WHERE id = ?',
                [(int) $item['quantity'], $now, (int) $item['menu_id']]
            );
        }

        $prev = $order['status'];
        $this->db->table('orders')->where('id', (int) $order['id'])->update(['status' => 'cancelled', 'updated_at' => $now]);
        $this->db->table('payments')->where('order_id', (int) $order['id'])->where('status', 'pending')->update(['status' => 'failed', 'updated_at' => $now]);
        if ($prev === 'confirmed') {
            $this->db->table('payments')->where('order_id', (int) $order['id'])->where('status', 'paid')->update(['status' => 'refunded', 'updated_at' => $now]);
        }

        $this->db->table('order_status_logs')->insert([
            'order_id'      => (int) $order['id'],
            'actor_user_id' => $actorUserId,
            'from_status'   => $prev,
            'to_status'     => 'cancelled',
            'note'          => 'Pesanan dibatalkan dan stok menu dikembalikan',
            'created_at'    => $now,
        ]);

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();

            return ['ok' => false, 'error' => 'Pembatalan gagal.'];
        }

        $this->db->transCommit();

        return ['ok' => true, 'error' => null];
    }

    /**
     * Enforces Kitchen / Courier / Admin workflow transitions atomically.
     *
     * @return array{ok: bool, error: ?string}
     */
    public function transitionStatus(int $orderId, string $targetStatus, int $actorUserId, string $actorRole, string $note = ''): array
    {
        $validNext = [
            'confirmed'  => ['preparing', 'ready', 'cancelled'],
            'preparing'  => ['ready', 'cancelled'],
            'ready'      => ['delivering', 'completed'],
            'delivering' => ['completed'],
        ];

        $now = date('Y-m-d H:i:s');
        $this->db->transBegin();

        $order = $this->db->query('SELECT * FROM orders WHERE id = ? FOR UPDATE', [$orderId])->getRowArray();
        if (! is_array($order)) {
            $this->db->transRollback();

            return ['ok' => false, 'error' => 'Pesanan tidak ditemukan.'];
        }

        $from = (string) $order['status'];
        if (! in_array($targetStatus, $validNext[$from] ?? [], true)) {
            $this->db->transRollback();

            return ['ok' => false, 'error' => "Transisi status dari {$from} ke {$targetStatus} tidak diizinkan."];
        }

        if ($actorRole === 'kitchen' && ! in_array($targetStatus, ['preparing', 'ready'], true)) {
            $this->db->transRollback();

            return ['ok' => false, 'error' => 'Staf dapur hanya dapat mengubah status menjadi Diproses atau Siap.'];
        }
        if ($actorRole === 'courier' && ! in_array($targetStatus, ['delivering', 'completed'], true)) {
            $this->db->transRollback();

            return ['ok' => false, 'error' => 'Kurir hanya dapat mengubah status menjadi Dikirim atau Selesai.'];
        }

        if ($targetStatus === 'cancelled') {
            $this->db->transRollback();

            return $this->cancelOrder((string) $order['order_code'], $actorUserId, true);
        }

        $this->db->table('orders')->where('id', $orderId)->update(['status' => $targetStatus, 'updated_at' => $now]);
        $this->db->table('order_status_logs')->insert([
            'order_id'      => $orderId,
            'actor_user_id' => $actorUserId,
            'from_status'   => $from,
            'to_status'     => $targetStatus,
            'note'          => trim($note) !== '' ? trim($note) : "Status diperbarui menjadi {$targetStatus}",
            'created_at'    => $now,
        ]);

        if ($this->db->transStatus() === false) {
            $this->db->transRollback();

            return ['ok' => false, 'error' => 'Gagal memperbarui status pesanan.'];
        }

        $this->db->transCommit();

        return ['ok' => true, 'error' => null];
    }

    public function expireOverdueOrders(): int
    {
        $now     = date('Y-m-d H:i:s');
        $overdue = $this->db->table('orders')
            ->select('id')
            ->where('status', 'pending_payment')
            ->where('expires_at <', $now)
            ->get()
            ->getResultArray();

        $count = 0;
        foreach ($overdue as $row) {
            $id = (int) $row['id'];
            $this->db->transBegin();
            $locked = $this->db->query('SELECT * FROM orders WHERE id = ? FOR UPDATE', [$id])->getRowArray();
            if (! is_array($locked) || $locked['status'] !== 'pending_payment') {
                $this->db->transRollback();
                continue;
            }

            $items = $this->db->table('order_items')->where('order_id', $id)->get()->getResultArray();
            foreach ($items as $it) {
                $this->db->query(
                    'UPDATE menus SET stock = stock + ?, updated_at = ? WHERE id = ?',
                    [(int) $it['quantity'], $now, (int) $it['menu_id']]
                );
            }

            $this->db->table('orders')->where('id', $id)->update(['status' => 'cancelled', 'updated_at' => $now]);
            $this->db->table('payments')->where('order_id', $id)->where('status', 'pending')->update(['status' => 'expired', 'updated_at' => $now]);
            $this->db->table('order_status_logs')->insert([
                'order_id'      => $id,
                'actor_user_id' => null,
                'from_status'   => 'pending_payment',
                'to_status'     => 'cancelled',
                'note'          => 'Otomatis dibatalkan karena batas bayar 15 menit habis',
                'created_at'    => $now,
            ]);

            if ($this->db->transStatus() === false) {
                $this->db->transRollback();
                continue;
            }
            $this->db->transCommit();
            $count++;
        }

        return $count;
    }
}
