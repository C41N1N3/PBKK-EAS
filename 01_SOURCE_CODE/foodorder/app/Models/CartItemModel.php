<?php

namespace App\Models;

use CodeIgniter\Model;

class CartItemModel extends Model
{
    protected $table = 'cart_items';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'menu_id', 'quantity', 'notes'];
    protected $useTimestamps = true;

    public function getUserCart(int $userId): array
    {
        return $this->db->table('cart_items ci')
            ->select('ci.*, m.name AS menu_name, m.slug, m.price, m.stock, m.image, m.status AS menu_status, mc.name AS category_name')
            ->join('menus m', 'm.id = ci.menu_id')
            ->join('menu_categories mc', 'mc.id = m.category_id')
            ->where('ci.user_id', $userId)
            ->where('m.deleted_at IS NULL')
            ->orderBy('ci.id', 'ASC')
            ->get()
            ->getResultArray();
    }
}
