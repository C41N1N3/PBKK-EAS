<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'order_code', 'user_id', 'order_type', 'table_number', 'delivery_address',
        'delivery_notes', 'subtotal', 'delivery_fee', 'service_fee', 'discount',
        'total_amount', 'status', 'expires_at',
    ];
    protected $useTimestamps = true;

    public function findDetailedByCode(string $orderCode): ?array
    {
        $order = $this->db->table('orders o')
            ->select('o.*, u.name AS customer_name, u.email AS customer_email, u.phone AS customer_phone, p.payment_reference, p.payment_method, p.channel_name, p.account_number, p.status AS payment_status, p.paid_at')
            ->join('users u', 'u.id = o.user_id')
            ->join('payments p', 'p.order_id = o.id', 'left')
            ->where('o.order_code', $orderCode)
            ->get()
            ->getRowArray();

        if (! is_array($order)) {
            return null;
        }

        $order['items'] = $this->db->table('order_items oi')
            ->select('oi.*, m.slug AS menu_slug, m.image AS menu_image')
            ->join('menus m', 'm.id = oi.menu_id', 'left')
            ->where('oi.order_id', (int) $order['id'])
            ->get()
            ->getResultArray();

        $order['logs'] = $this->db->table('order_status_logs l')
            ->select('l.*, u.name AS actor_name')
            ->join('users u', 'u.id = l.actor_user_id', 'left')
            ->where('l.order_id', (int) $order['id'])
            ->orderBy('l.created_at', 'ASC')
            ->get()
            ->getResultArray();

        return $order;
    }
}
