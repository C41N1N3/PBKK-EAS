<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderItemModel extends Model
{
    protected $table = 'order_items';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'order_id', 'menu_id', 'menu_name_snapshot', 'unit_price_snapshot',
        'quantity', 'subtotal', 'notes',
    ];
}
