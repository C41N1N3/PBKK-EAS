<?php

namespace App\Controllers;

use App\Services\OrderService;

class KitchenController extends BaseFoodController
{
    public function orders(): string
    {
        $queue = $this->db->table('orders o')
            ->select('o.*, u.name AS customer_name, u.phone AS customer_phone')
            ->join('users u', 'u.id = o.user_id')
            ->whereIn('o.status', ['confirmed', 'preparing', 'ready'])
            ->orderBy("FIELD(o.status, 'confirmed', 'preparing', 'ready')", '', false)
            ->orderBy('o.created_at', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($queue as &$ord) {
            $ord['items'] = $this->db->table('order_items')
                ->where('order_id', (int) $ord['id'])
                ->get()
                ->getResultArray();
        }
        unset($ord);

        $menus = $this->db->table('menus m')
            ->select('m.id, m.name, m.stock, m.status, mc.name AS category_name')
            ->join('menu_categories mc', 'mc.id = m.category_id')
            ->where('m.deleted_at IS NULL')
            ->orderBy('m.name', 'ASC')
            ->get()
            ->getResultArray();

        return view('kitchen/orders', $this->baseViewData('Antrean Dapur - FOODORDER', [
            'orders' => $queue,
            'menus'  => $menus,
        ]));
    }

    public function updateStatus(int $orderId)
    {
        $target = (string) $this->request->getPost('status');
        $res    = (new OrderService($this->db))->transitionStatus(
            $orderId,
            $target,
            (int) session()->get('user_id'),
            (string) session()->get('role'),
            (string) ($this->request->getPost('note') ?? '')
        );

        if (! $res['ok']) {
            return redirect()->to('/kitchen/orders')->with('error', $res['error']);
        }

        return redirect()->to('/kitchen/orders')->with('success', 'Status masakan berhasil diperbarui.');
    }

    public function toggleMenu(int $menuId)
    {
        $menu = $this->db->table('menus')->where('id', $menuId)->where('deleted_at IS NULL')->get()->getRowArray();
        if (! is_array($menu)) {
            return redirect()->to('/kitchen/orders')->with('error', 'Menu tidak ditemukan.');
        }

        $next = $menu['status'] === 'available' ? 'unavailable' : 'available';
        $this->db->table('menus')->where('id', $menuId)->update(['status' => $next, 'updated_at' => date('Y-m-d H:i:s')]);

        return redirect()->to('/kitchen/orders')->with('success', "Status {$menu['name']} diubah ke {$next}.");
    }
}
