<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'order_id', 'payment_reference', 'payment_method', 'channel_name',
        'account_number', 'amount', 'status', 'paid_at',
    ];
    protected $useTimestamps = true;
}
