<?php

namespace App\Controllers;

use App\Models\CartItemModel;
use App\Services\OrderService;

class CartController extends BaseFoodController
{
    public function index(): string
    {
        $userId = (int) session()->get('user_id');
        $items  = (new CartItemModel($this->db))->getUserCart($userId);

        $subtotal = 0;
        foreach ($items as &$it) {
            $it['line_total'] = (int) $it['price'] * (int) $it['quantity'];
            $subtotal += $it['line_total'];
        }
        unset($it);

        return view('customer/cart', $this->baseViewData('Keranjang Belanja - FOODORDER', [
            'items'      => $items,
            'subtotal'   => $subtotal,
            'serviceFee' => $items !== [] ? OrderService::SERVICE_FEE : 0,
        ]));
    }

    public function add()
    {
        $userId = (int) session()->get('user_id');
        $menuId = (int) $this->request->getPost('menu_id');
        $qty    = (int) ($this->request->getPost('quantity') ?? 1);
        $notes  = (string) ($this->request->getPost('notes') ?? '');

        $res = (new OrderService($this->db))->addToCart($userId, $menuId, $qty, $notes);
        if (! $res['ok']) {
            return redirect()->back()->with('error', $res['error']);
        }

        return redirect()->to('/cart')->with('success', 'Menu ditambahkan ke keranjang.');
    }

    public function update(int $id)
    {
        $userId = (int) session()->get('user_id');
        $qty    = (int) $this->request->getPost('quantity');
        $notes  = (string) ($this->request->getPost('notes') ?? '');

        $res = (new OrderService($this->db))->updateCartItem($userId, $id, $qty, $notes);
        if (! $res['ok']) {
            return redirect()->to('/cart')->with('error', $res['error']);
        }

        return redirect()->to('/cart')->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function remove(int $id)
    {
        $userId = (int) session()->get('user_id');
        $this->db->table('cart_items')->where('id', $id)->where('user_id', $userId)->delete();

        return redirect()->to('/cart')->with('success', 'Item dihapus dari keranjang.');
    }
}
