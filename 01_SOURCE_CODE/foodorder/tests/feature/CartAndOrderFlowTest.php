<?php

namespace Tests\Feature;

require_once __DIR__ . '/FoodFeatureTestCase.php';

use App\Services\OrderService;

/**
 * @internal
 */
final class CartAndOrderFlowTest extends FoodFeatureTestCase
{
    public function testCustomerCartCheckoutQrisReceiptAndReviewWorkflow(): void
    {
        $cust = $this->sessionFor('customer@foodorder.test');
        $menu = $this->db->table('menus')->where('slug', 'rendang-daging-minang')->get()->getRowArray();
        $this->assertIsArray($menu);
        $initialStock = (int) $menu['stock'];

        // Guard against ordering above stock
        $tooMany = $this->withSession($cust)->post('/cart/add', $this->withCsrf([
            'menu_id'  => (string) $menu['id'],
            'quantity' => '200',
        ]));
        $tooMany->assertRedirect();

        // Add valid quantity to cart
        $add = $this->withSession($cust)->post('/cart/add', $this->withCsrf([
            'menu_id'  => (string) $menu['id'],
            'quantity' => '2',
            'notes'    => 'Tambah kuah rendang',
        ]));
        $add->assertRedirectTo('/cart');

        $cartItem = $this->db->table('cart_items')->where('menu_id', (int) $menu['id'])->get()->getRowArray();
        $this->assertIsArray($cartItem);

        // Update cart quantity to 3
        $upd = $this->withSession($cust)->post('/cart/update/' . (int) $cartItem['id'], $this->withCsrf([
            'quantity' => '3',
            'notes'    => 'Sambal ijo dipisah',
        ]));
        $upd->assertRedirectTo('/cart');
        $this->seeInDatabase('cart_items', ['id' => (int) $cartItem['id'], 'quantity' => 3]);

        // Checkout with delivery
        $checkout = $this->withSession($cust)->post('/checkout', $this->withCsrf([
            'order_type'       => 'delivery',
            'delivery_address' => 'Jl. Gebang Lor No. 22, Sukolilo, Surabaya',
            'table_number'     => '',
            'delivery_notes'   => 'Antar ke gerbang depan',
            'payment_method'   => 'qris',
        ]));
        $checkout->assertRedirect();

        $order = $this->db->table('orders')->where('delivery_notes', 'Antar ke gerbang depan')->get()->getRowArray();
        $this->assertIsArray($order);
        $this->assertSame('pending_payment', $order['status']);
        $this->seeInDatabase('menus', ['id' => (int) $menu['id'], 'stock' => $initialStock - 3]);

        // QRIS PNG endpoint
        $qrRes = $this->withSession($cust)->get('/orders/' . $order['order_code'] . '/qris');
        $qrRes->assertStatus(200);
        $this->assertStringStartsWith("\x89PNG", (string) $qrRes->response()->getBody());

        // Settle payment via E-Wallet
        $pay = $this->withSession($cust)->post('/orders/' . $order['order_code'] . '/pay', $this->withCsrf([
            'payment_method' => 'e_wallet',
            'channel_name'   => 'GoPay',
            'account_number' => '081534567890',
        ]));
        $pay->assertRedirectTo('/orders/' . $order['order_code']);
        $this->seeInDatabase('orders', ['id' => (int) $order['id'], 'status' => 'confirmed']);
        $this->seeInDatabase('payments', ['order_id' => (int) $order['id'], 'status' => 'paid', 'channel_name' => 'GoPay']);

        // PDF Receipt endpoint
        $pdfRes = $this->withSession($cust)->get('/orders/' . $order['order_code'] . '/receipt-pdf');
        $pdfRes->assertStatus(200);
        $this->assertStringStartsWith('%PDF-', (string) $pdfRes->response()->getBody());

        // Mark completed and submit 1 review
        $this->db->table('orders')->where('id', (int) $order['id'])->update(['status' => 'completed']);
        $rev = $this->withSession($cust)->post('/orders/' . $order['order_code'] . '/review', $this->withCsrf([
            'menu_id' => (string) $menu['id'],
            'rating'  => '5',
            'comment' => 'Daging sangat empuk dan bumbunya meresap.',
        ]));
        $rev->assertRedirectTo('/orders/' . $order['order_code']);
        $this->seeInDatabase('menu_reviews', ['order_id' => (int) $order['id'], 'menu_id' => (int) $menu['id'], 'rating' => 5]);
    }

    public function testCancelAndTtlExpirationRestoreMenuStock(): void
    {
        $cust = $this->sessionFor('customer@foodorder.test');
        $sate = $this->db->table('menus')->where('slug', 'sate-ayam-madura')->get()->getRowArray();
        $this->assertIsArray($sate);
        $origStock = (int) $sate['stock'];

        $this->withSession($cust)->post('/cart/add', $this->withCsrf([
            'menu_id'  => (string) $sate['id'],
            'quantity' => '2',
        ]))->assertRedirectTo('/cart');

        $this->withSession($cust)->post('/checkout', $this->withCsrf([
            'order_type'       => 'pickup',
            'delivery_address' => '',
            'table_number'     => '',
            'delivery_notes'   => 'Tes batal manual',
            'payment_method'   => 'bank_va',
        ]))->assertRedirect();

        $ordCancel = $this->db->table('orders')->where('delivery_notes', 'Tes batal manual')->get()->getRowArray();
        $this->seeInDatabase('menus', ['id' => (int) $sate['id'], 'stock' => $origStock - 2]);

        $this->withSession($cust)->post('/orders/' . $ordCancel['order_code'] . '/cancel', $this->withCsrf())
            ->assertRedirectTo('/orders/' . $ordCancel['order_code']);
        $this->seeInDatabase('orders', ['id' => (int) $ordCancel['id'], 'status' => 'cancelled']);
        $this->seeInDatabase('menus', ['id' => (int) $sate['id'], 'stock' => $origStock]);

        // Second order forced overdue for TTL sweep
        $this->withSession($cust)->post('/cart/add', $this->withCsrf([
            'menu_id'  => (string) $sate['id'],
            'quantity' => '3',
        ]))->assertRedirectTo('/cart');

        $this->withSession($cust)->post('/checkout', $this->withCsrf([
            'order_type'       => 'dine_in',
            'delivery_address' => '',
            'table_number'     => 'M-02',
            'delivery_notes'   => 'Tes TTL expired',
            'payment_method'   => 'cod',
        ]))->assertRedirect();

        $ordTtl = $this->db->table('orders')->where('delivery_notes', 'Tes TTL expired')->get()->getRowArray();
        $this->db->table('orders')->where('id', (int) $ordTtl['id'])->update([
            'expires_at' => date('Y-m-d H:i:s', time() - 120),
        ]);

        $expiredCount = (new OrderService($this->db))->expireOverdueOrders();
        $this->assertSame(1, $expiredCount);
        $this->seeInDatabase('orders', ['id' => (int) $ordTtl['id'], 'status' => 'cancelled']);
        $this->seeInDatabase('menus', ['id' => (int) $sate['id'], 'stock' => $origStock]);
    }
}
