<?php

namespace App\Commands;

use App\Services\OrderService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class ExpireOrders extends BaseCommand
{
    protected $group       = 'FoodOrder';
    protected $name        = 'orders:expire';
    protected $description = 'Membatalkan pesanan pending_payment kedaluwarsa (> 15 menit) dan mengembalikan stok menu secara atomik.';

    public function run(array $params): void
    {
        $count = (new OrderService())->expireOverdueOrders();
        CLI::write("Pesanan kedaluwarsa diproses: {$count}", 'green');
    }
}
