<?php

namespace App\Controllers;

use CodeIgniter\Database\BaseConnection;
use Config\Database;

class BaseFoodController extends BaseController
{
    protected BaseConnection $db;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        \CodeIgniter\HTTP\ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        $this->db = Database::connect();
    }

    public static function rupiah(int|float $amount): string
    {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }

    public static function statusMeta(string $status): array
    {
        return match ($status) {
            'pending_payment' => ['label' => 'Menunggu Bayar', 'class' => 'is-warn'],
            'confirmed'       => ['label' => 'Dikonfirmasi', 'class' => 'is-info'],
            'preparing'       => ['label' => 'Sedang Dimasak', 'class' => 'is-warn'],
            'ready'           => ['label' => 'Siap Diantar/Ambil', 'class' => 'is-ok'],
            'delivering'      => ['label' => 'Dalam Pengantaran', 'class' => 'is-info'],
            'completed'       => ['label' => 'Selesai', 'class' => 'is-ok'],
            'cancelled'       => ['label' => 'Dibatalkan', 'class' => 'is-danger'],
            default           => ['label' => ucfirst($status), 'class' => 'is-neutral'],
        };
    }

    public static function orderTypeLabel(string $type): string
    {
        return match ($type) {
            'delivery' => 'Pesan Antar (Delivery)',
            'pickup'   => 'Ambil di Restoran',
            'dine_in'  => 'Makan di Tempat (Dine-In)',
            default    => ucfirst($type),
        };
    }

    public static function portalUrl(string $role): string
    {
        return match ($role) {
            'admin'   => '/admin/dashboard',
            'kitchen' => '/kitchen/orders',
            'courier' => '/courier/deliveries',
            default   => '/menu',
        };
    }

    public static function menuImageUrl(?string $image): string
    {
        $clean = trim((string) $image);
        if ($clean === '') {
            return '/assets/menus/nasi-goreng.jpg';
        }
        if (str_starts_with($clean, '/')) {
            return $clean;
        }

        return '/media/menus/' . rawurlencode($clean);
    }

    public static function avatarUrl(?string $avatar): string
    {
        $clean = trim((string) $avatar);
        if ($clean === '') {
            return '';
        }
        if (str_starts_with($clean, '/')) {
            return $clean;
        }

        return '/media/avatars/' . rawurlencode($clean);
    }

    public static function spicyLabel(string $level): string
    {
        return match ($level) {
            'none'   => 'Tidak Pedas',
            'mild'   => 'Sedikit Pedas',
            'medium' => 'Pedas Sedang',
            'hot'    => 'Pedas Ekstra',
            default  => ucfirst($level),
        };
    }

    protected function cartCount(): int
    {
        if (! session()->get('logged_in')) {
            return 0;
        }

        $row = $this->db->table('cart_items')
            ->selectSum('quantity', 'qty')
            ->where('user_id', (int) session()->get('user_id'))
            ->get()
            ->getRowArray();

        return (int) ($row['qty'] ?? 0);
    }

    protected function baseViewData(string $title, array $extra = []): array
    {
        return array_merge([
            'title'       => $title,
            'cartCount'   => $this->cartCount(),
            'currentRole' => (string) session()->get('role'),
            'currentUser' => [
                'id'   => (int) session()->get('user_id'),
                'name' => (string) session()->get('name'),
                'role' => (string) session()->get('role'),
            ],
        ], $extra);
    }
}
