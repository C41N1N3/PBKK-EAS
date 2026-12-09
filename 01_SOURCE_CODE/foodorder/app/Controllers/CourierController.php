<?php

namespace App\Controllers;

use App\Services\OrderService;

class CourierController extends BaseFoodController
{
    public function deliveries(): string
    {
        $deliveries = $this->db->table('orders o')
            ->select('o.*, u.name AS customer_name, u.phone AS customer_phone, p.payment_method, p.status AS payment_status')
            ->join('users u', 'u.id = o.user_id')
            ->join('payments p', 'p.order_id = o.id', 'left')
            ->whereIn('o.status', ['ready', 'delivering', 'completed'])
            ->orderBy("FIELD(o.status, 'ready', 'delivering', 'completed')", '', false)
            ->orderBy('o.updated_at', 'DESC')
            ->limit(25)
            ->get()
            ->getResultArray();

        foreach ($deliveries as &$d) {
            $d['items'] = $this->db->table('order_items')->where('order_id', (int) $d['id'])->get()->getResultArray();
        }
        unset($d);

        return view('courier/deliveries', $this->baseViewData('Konsol Kurir & Pengantaran - FOODORDER', [
            'deliveries' => $deliveries,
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
            return redirect()->to('/courier/deliveries')->with('error', $res['error']);
        }

        return redirect()->to('/courier/deliveries')->with('success', 'Status pengantaran berhasil diperbarui.');
    }
}
