<?php

namespace App\Controllers;

use App\Models\CartItemModel;
use App\Models\OrderModel;
use App\Models\UserModel;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\PdfService;
use CodeIgniter\Exceptions\PageNotFoundException;

class CheckoutController extends BaseFoodController
{
    public function index()
    {
        $userId = (int) session()->get('user_id');
        $items  = (new CartItemModel($this->db))->getUserCart($userId);
        if ($items === []) {
            return redirect()->to('/menu')->with('error', 'Keranjang kosong. Pilih menu terlebih dahulu.');
        }

        $subtotal = 0;
        foreach ($items as &$it) {
            $it['line_total'] = (int) $it['price'] * (int) $it['quantity'];
            $subtotal += $it['line_total'];
        }
        unset($it);

        $user = (new UserModel($this->db))->find($userId) ?? [];

        return view('customer/checkout', $this->baseViewData('Checkout Pesanan - FOODORDER', [
            'items'       => $items,
            'subtotal'    => $subtotal,
            'deliveryFee' => OrderService::DELIVERY_FEE,
            'serviceFee'  => OrderService::SERVICE_FEE,
            'user'        => $user,
        ]));
    }

    public function store()
    {
        $userId  = (int) session()->get('user_id');
        $type    = (string) $this->request->getPost('order_type');
        $addr    = (string) $this->request->getPost('delivery_address');
        $table   = (string) $this->request->getPost('table_number');
        $notes   = (string) $this->request->getPost('delivery_notes');
        $method  = (string) ($this->request->getPost('payment_method') ?? 'qris');

        $res = (new OrderService($this->db))->checkoutFromCart($userId, $type, $addr, $table, $notes, $method);
        if (! $res['ok'] || ! is_array($res['order'])) {
            return redirect()->to('/checkout')->withInput()->with('error', $res['error'] ?? 'Checkout gagal.');
        }

        return redirect()->to('/orders/' . $res['order']['order_code'])
            ->with('success', 'Pesanan dibuat. Selesaikan pembayaran dalam 15 menit.');
    }

    public function orders(): string
    {
        (new OrderService($this->db))->expireOverdueOrders();

        $userId = (int) session()->get('user_id');
        $orders = $this->db->table('orders o')
            ->select('o.*, p.payment_method, p.channel_name, p.status AS payment_status')
            ->join('payments p', 'p.order_id = o.id', 'left')
            ->where('o.user_id', $userId)
            ->orderBy('o.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('customer/orders', $this->baseViewData('Pesanan Saya - FOODORDER', [
            'orders' => $orders,
        ]));
    }

    public function showOrder(string $code): string
    {
        (new OrderService($this->db))->expireOverdueOrders();

        $userId = (int) session()->get('user_id');
        $order  = (new OrderModel($this->db))->findDetailedByCode($code);
        if (! is_array($order) || ((int) $order['user_id'] !== $userId && session()->get('role') !== 'admin')) {
            throw PageNotFoundException::forPageNotFound();
        }

        $paySvc = new PaymentService($this->db);
        $vaBank = [
            'BCA'     => $paySvc->makeVirtualAccount($code, (int) $order['user_id'], 'BCA'),
            'BNI'     => $paySvc->makeVirtualAccount($code, (int) $order['user_id'], 'BNI'),
            'BRI'     => $paySvc->makeVirtualAccount($code, (int) $order['user_id'], 'BRI'),
            'Mandiri' => $paySvc->makeVirtualAccount($code, (int) $order['user_id'], 'Mandiri'),
        ];

        $reviewedMenuIds = array_column(
            $this->db->table('menu_reviews')->select('menu_id')->where('order_id', (int) $order['id'])->where('user_id', $userId)->get()->getResultArray(),
            'menu_id'
        );

        return view('customer/order_detail', $this->baseViewData("Pesanan {$code} - FOODORDER", [
            'order'           => $order,
            'vaBank'          => $vaBank,
            'reviewedMenuIds' => array_map('intval', $reviewedMenuIds),
        ]));
    }

    public function pay(string $code)
    {
        $userId  = (int) session()->get('user_id');
        $method  = (string) $this->request->getPost('payment_method');
        $channel = (string) ($this->request->getPost('channel_name') ?? '');
        $accNum  = (string) ($this->request->getPost('account_number') ?? '');

        $res = (new PaymentService($this->db))->confirmDemoPayment($code, $userId, $method, $channel, $accNum);
        if (! $res['ok']) {
            return redirect()->to('/orders/' . $code)->with('error', $res['error']);
        }

        return redirect()->to('/orders/' . $code)->with('success', 'Pembayaran berhasil dikonfirmasi. Pesanan diteruskan ke dapur.');
    }

    public function qrisQr(string $code)
    {
        $userId = (int) session()->get('user_id');
        $order  = (new OrderModel($this->db))->findDetailedByCode($code);
        if (! is_array($order) || ((int) $order['user_id'] !== $userId && session()->get('role') !== 'admin')) {
            throw PageNotFoundException::forPageNotFound();
        }

        $png = (new PaymentService($this->db))->qrisPng($code, (int) $order['total_amount']);

        return $this->response
            ->setHeader('Content-Type', 'image/png')
            ->setHeader('Cache-Control', 'private, no-store')
            ->setBody($png);
    }

    public function receiptPdf(string $code)
    {
        $userId = (int) session()->get('user_id');
        $order  = (new OrderModel($this->db))->findDetailedByCode($code);
        if (! is_array($order) || ((int) $order['user_id'] !== $userId && session()->get('role') !== 'admin')) {
            throw PageNotFoundException::forPageNotFound();
        }

        $pdf = (new PdfService())->renderViewToPdf('pdf/receipt', ['order' => $order]);

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', "inline; filename=\"Struk-FoodOrder-{$code}.pdf\"")
            ->setBody($pdf);
    }

    public function cancel(string $code)
    {
        $res = (new OrderService($this->db))->cancelOrder($code, (int) session()->get('user_id'));
        if (! $res['ok']) {
            return redirect()->to('/orders/' . $code)->with('error', $res['error']);
        }

        return redirect()->to('/orders/' . $code)->with('success', 'Pesanan dibatalkan dan stok dikembalikan.');
    }

    public function submitReview(string $code)
    {
        $userId = (int) session()->get('user_id');
        $order  = (new OrderModel($this->db))->findDetailedByCode($code);
        if (! is_array($order) || (int) $order['user_id'] !== $userId || $order['status'] !== 'completed') {
            return redirect()->to('/orders/' . $code)->with('error', 'Ulasan hanya dapat dikirim setelah pesanan selesai.');
        }

        $menuId  = (int) $this->request->getPost('menu_id');
        $rating  = max(1, min(5, (int) $this->request->getPost('rating')));
        $comment = trim((string) $this->request->getPost('comment'));

        $ownsMenu = false;
        foreach ($order['items'] as $it) {
            if ((int) $it['menu_id'] === $menuId) {
                $ownsMenu = true;
                break;
            }
        }
        if (! $ownsMenu || $comment === '') {
            return redirect()->to('/orders/' . $code)->with('error', 'Pilih menu pesanan dan tuliskan ulasan Anda.');
        }

        $exists = $this->db->table('menu_reviews')
            ->where('order_id', (int) $order['id'])
            ->where('menu_id', $menuId)
            ->where('user_id', $userId)
            ->countAllResults();

        if ($exists > 0) {
            return redirect()->to('/orders/' . $code)->with('error', 'Anda sudah memberikan ulasan untuk menu ini.');
        }

        $this->db->table('menu_reviews')->insert([
            'order_id'   => (int) $order['id'],
            'menu_id'    => $menuId,
            'user_id'    => $userId,
            'rating'     => $rating,
            'comment'    => $comment,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/orders/' . $code)->with('success', 'Terima kasih atas ulasan Anda.');
    }
}
