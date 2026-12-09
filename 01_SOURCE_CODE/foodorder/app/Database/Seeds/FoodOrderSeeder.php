<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Idempotently populates FOODORDER roles, demo accounts, menu categories, 12 menus, and sample orders.
 */
final class FoodOrderSeeder extends Seeder
{
    public function run(): void
    {
        $now = date('Y-m-d H:i:s');

        $roles = [
            ['name' => 'admin', 'description' => 'Administrator pengelola menu, pengguna, dan laporan'],
            ['name' => 'kitchen', 'description' => 'Staf dapur pengelola antrean masakan dan stok'],
            ['name' => 'courier', 'description' => 'Kurir pengantaran pesanan ke pelanggan'],
            ['name' => 'customer', 'description' => 'Pelanggan pemesan makanan'],
        ];

        $roleIds = [];
        foreach ($roles as $r) {
            $row = $this->db->table('roles')->where('name', $r['name'])->get()->getRowArray();
            if (is_array($row)) {
                $roleIds[$r['name']] = (int) $row['id'];
            } else {
                $this->db->table('roles')->insert($r);
                $roleIds[$r['name']] = (int) $this->db->insertID();
            }
        }

        $demoUsers = [
            [
                'role'     => 'admin',
                'name'     => 'Alya Pratama',
                'email'    => 'admin@foodorder.test',
                'password' => 'AdminFood2026!',
                'phone'    => '081131001001',
                'address'  => 'Dapur Pusat FoodOrder, Jl. Teknik Kimia, Surabaya',
            ],
            [
                'role'     => 'kitchen',
                'name'     => 'Budi Chef',
                'email'    => 'kitchen@foodorder.test',
                'password' => 'Kitchen2026!',
                'phone'    => '081232002002',
                'address'  => 'Dapur Pusat FoodOrder Surabaya',
            ],
            [
                'role'     => 'courier',
                'name'     => 'Raka Kurir',
                'email'    => 'courier@foodorder.test',
                'password' => 'Courier2026!',
                'phone'    => '081333003003',
                'address'  => 'Pos Kurir Keputih, Surabaya',
            ],
            [
                'role'     => 'customer',
                'name'     => 'Sari Pelanggan',
                'email'    => 'customer@foodorder.test',
                'password' => 'Customer2026!',
                'phone'    => '081534567890',
                'address'  => 'Jl. Kejawan Putih Tambak No. 18, Sukolilo, Surabaya',
            ],
        ];

        $userIds = [];
        foreach ($demoUsers as $u) {
            $existing = $this->db->table('users')->where('email', $u['email'])->get()->getRowArray();
            if (is_array($existing)) {
                $userIds[$u['role']] = (int) $existing['id'];
            } else {
                $this->db->table('users')->insert([
                    'role_id'       => $roleIds[$u['role']],
                    'name'          => $u['name'],
                    'email'         => $u['email'],
                    'password_hash' => password_hash($u['password'], PASSWORD_BCRYPT, ['cost' => 12]),
                    'phone'         => $u['phone'],
                    'address'       => $u['address'],
                    'status'        => 1,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
                $userIds[$u['role']] = (int) $this->db->insertID();
            }
        }

        $categories = [
            ['slug' => 'makanan-utama', 'name' => 'Makanan Utama', 'description' => 'Hidangan nasi dan lauk pauk khas Nusantara.'],
            ['slug' => 'sate-bakaran', 'name' => 'Sate & Bakaran', 'description' => 'Olahan panggang bumbu kecap, kacang, dan rempah bakar.'],
            ['slug' => 'soto-kuah', 'name' => 'Soto & Kuah', 'description' => 'Hidangan berkuah hangat kaya kaldu dan rempah segar.'],
            ['slug' => 'mie-nusantara', 'name' => 'Mie & Nusantara', 'description' => 'Sajian mie goreng tradisional dan jajanan gurih populer.'],
            ['slug' => 'minuman-segar', 'name' => 'Minuman Segar', 'description' => 'Kopi gula aren, teh buah dingin, dan jus segar harian.'],
            ['slug' => 'pencuci-mulut', 'name' => 'Pencuci Mulut', 'description' => 'Hidangan penutup manis bercita rasa tradisional modern.'],
        ];

        $catIds = [];
        foreach ($categories as $c) {
            $row = $this->db->table('menu_categories')->where('slug', $c['slug'])->get()->getRowArray();
            if (is_array($row)) {
                $catIds[$c['slug']] = (int) $row['id'];
            } else {
                $this->db->table('menu_categories')->insert($c + ['status' => 1, 'created_at' => $now, 'updated_at' => $now]);
                $catIds[$c['slug']] = (int) $this->db->insertID();
            }
        }

        $menus = [
            [
                'cat'   => 'makanan-utama',
                'name'  => 'Nasi Goreng Kampung Spesial',
                'slug'  => 'nasi-goreng-kampung-spesial',
                'desc'  => 'Nasi goreng rempah terasi udang disajikan bersama telur mata sapi, suwiran ayam kampung, acar timun, dan emping melinjo.',
                'price' => 34000,
                'stock' => 45,
                'img'   => '/assets/menus/nasi-goreng.jpg',
                'prep'  => 15,
                'spicy' => 'medium',
                'feat'  => 1,
            ],
            [
                'cat'   => 'makanan-utama',
                'name'  => 'Rendang Daging Minang',
                'slug'  => 'rendang-daging-minang',
                'desc'  => 'Potongan daging sapi pilihan dimasak perlahan bersama santan kental dan lengkuas, disajikan dengan nasi hangat dan daun singkong.',
                'price' => 54000,
                'stock' => 32,
                'img'   => '/assets/menus/rendang-padang.jpg',
                'prep'  => 18,
                'spicy' => 'medium',
                'feat'  => 1,
            ],
            [
                'cat'   => 'sate-bakaran',
                'name'  => 'Sate Ayam Madura Lengkap',
                'slug'  => 'sate-ayam-madura-lengkap',
                'desc'  => 'Sepuluh tusuk sate dada ayam panggang arang berlumur bumbu kacang sangrai lembut, bawang merah iris, dan lontong.',
                'price' => 38000,
                'stock' => 40,
                'img'   => '/assets/menus/sate-ayam.jpg',
                'prep'  => 16,
                'spicy' => 'mild',
                'feat'  => 1,
            ],
            [
                'cat'   => 'soto-kuah',
                'name'  => 'Soto Betawi Daging Santan',
                'slug'  => 'soto-betawi-daging-santan',
                'desc'  => 'Kuah santan susu gurih berpadu daging sandung lamur empuk, tomat segar, kentang goreng dadu, dan sambal rawit terpisah.',
                'price' => 42000,
                'stock' => 30,
                'img'   => '/assets/menus/soto-betawi.jpg',
                'prep'  => 14,
                'spicy' => 'mild',
                'feat'  => 0,
            ],
            [
                'cat'   => 'sate-bakaran',
                'name'  => 'Ayam Bakar Taliwang',
                'slug'  => 'ayam-bakar-taliwang',
                'desc'  => 'Ayam pejantan bakar bumbu terasi lombok pedas manis disajikan lengkap dengan plecing kangkung dan nasi pulen.',
                'price' => 46000,
                'stock' => 28,
                'img'   => '/assets/menus/ayam-bakar.jpg',
                'prep'  => 20,
                'spicy' => 'hot',
                'feat'  => 1,
            ],
            [
                'cat'   => 'makanan-utama',
                'name'  => 'Gado-Gado Siram Jakarta',
                'slug'  => 'gado-gado-siram-jakarta',
                'desc'  => 'Sayuran rebus segar, tahu tempe goreng, telur rebus, dan kerupuk udang dengan siraman saus kacang mete.',
                'price' => 29000,
                'stock' => 38,
                'img'   => '/assets/menus/gado-gado.jpg',
                'prep'  => 10,
                'spicy' => 'mild',
                'feat'  => 0,
            ],
            [
                'cat'   => 'mie-nusantara',
                'name'  => 'Mie Goreng Jawa Tek-Tek',
                'slug'  => 'mie-goreng-jawa-tek-tek',
                'desc'  => 'Mie kuning kenyal ditumis dengan kecap manis, kol renyah, bakso iris, udang, dan taburan bawang goreng.',
                'price' => 32000,
                'stock' => 42,
                'img'   => '/assets/menus/mie-goreng.jpg',
                'prep'  => 14,
                'spicy' => 'medium',
                'feat'  => 0,
            ],
            [
                'cat'   => 'soto-kuah',
                'name'  => 'Bakso Urat Komplit Malang',
                'slug'  => 'bakso-urat-komplit-malang',
                'desc'  => 'Kaldu sapi bening gurih berisi bakso urat jumbo, tahu isi daging, siomay kukus, pangsit goreng, dan mie bihun.',
                'price' => 35000,
                'stock' => 50,
                'img'   => '/assets/menus/bakso-urat.jpg',
                'prep'  => 12,
                'spicy' => 'none',
                'feat'  => 0,
            ],
            [
                'cat'   => 'minuman-segar',
                'name'  => 'Es Teh Leci Mint',
                'slug'  => 'es-teh-leci-mint',
                'desc'  => 'Seduhan teh melati pilihan disajikan dingin bersama buah leci utuh dan daun mint segar.',
                'price' => 19000,
                'stock' => 60,
                'img'   => '/assets/menus/es-teh-leci.jpg',
                'prep'  => 5,
                'spicy' => 'none',
                'feat'  => 0,
            ],
            [
                'cat'   => 'minuman-segar',
                'name'  => 'Es Kopi Susu Gula Aren',
                'slug'  => 'es-kopi-susu-gula-aren',
                'desc'  => 'Double ristretto arabika Nusantara dipadukan susu segar dingin dan sirup gula aren organik.',
                'price' => 24000,
                'stock' => 55,
                'img'   => '/assets/menus/es-kopi-gula-aren.jpg',
                'prep'  => 6,
                'spicy' => 'none',
                'feat'  => 1,
            ],
            [
                'cat'   => 'minuman-segar',
                'name'  => 'Jus Alpukat Cokelat Malt',
                'slug'  => 'jus-alpukat-cokelat-malt',
                'desc'  => 'Jus alpukat mentega kental tanpa pemanis buatan dengan sentuhan saus cokelat malt.',
                'price' => 26000,
                'stock' => 44,
                'img'   => '/assets/menus/jus-alpukat.jpg',
                'prep'  => 7,
                'spicy' => 'none',
                'feat'  => 0,
            ],
            [
                'cat'   => 'pencuci-mulut',
                'name'  => 'Klepon Cake Pandan Lumer',
                'slug'  => 'klepon-cake-pandan-lumer',
                'desc'  => 'Sponge pandan lembut berlapis krim gula merah dan parutan kelapa muda panggang harum.',
                'price' => 28000,
                'stock' => 30,
                'img'   => '/assets/menus/klepon-cake.jpg',
                'prep'  => 8,
                'spicy' => 'none',
                'feat'  => 1,
            ],
        ];

        $menuBySlug = [];
        foreach ($menus as $m) {
            $row = $this->db->table('menus')->where('slug', $m['slug'])->get()->getRowArray();
            if (is_array($row)) {
                $menuBySlug[$m['slug']] = $row;
            } else {
                $this->db->table('menus')->insert([
                    'category_id'  => $catIds[$m['cat']],
                    'name'         => $m['name'],
                    'slug'         => $m['slug'],
                    'description'  => $m['desc'],
                    'price'        => $m['price'],
                    'stock'        => $m['stock'],
                    'image'        => $m['img'],
                    'prep_minutes' => $m['prep'],
                    'spicy_level'  => $m['spicy'],
                    'is_featured'  => $m['feat'],
                    'status'       => 'available',
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);
                $menuBySlug[$m['slug']] = $this->db->table('menus')->where('slug', $m['slug'])->get()->getRowArray();
            }
        }

        // Historical completed order for verified analytics, receipt, and authentic customer review
        $sample1 = 'ORD-20261208-1001';
        if (! $this->db->table('orders')->where('order_code', $sample1)->countAllResults()) {
            $m1 = $menuBySlug['rendang-daging-minang'];
            $m2 = $menuBySlug['es-kopi-susu-gula-aren'];
            $sub = (int) $m1['price'] + ((int) $m2['price'] * 2);
            $this->db->table('orders')->insert([
                'order_code'       => $sample1,
                'user_id'          => $userIds['customer'],
                'order_type'       => 'delivery',
                'delivery_address' => 'Jl. Kejawan Putih Tambak No. 18, Sukolilo, Surabaya',
                'delivery_notes'   => 'Taruh di pos satpam apabila gerbang tertutup',
                'subtotal'         => $sub,
                'delivery_fee'     => 10000,
                'service_fee'      => 2500,
                'discount'         => 0,
                'total_amount'     => $sub + 12500,
                'status'           => 'completed',
                'expires_at'       => date('Y-m-d H:i:s', strtotime('-20 hours')),
                'created_at'       => date('Y-m-d H:i:s', strtotime('-21 hours')),
                'updated_at'       => date('Y-m-d H:i:s', strtotime('-20 hours')),
            ]);
            $o1Id = (int) $this->db->insertID();
            $this->db->table('order_items')->insertBatch([
                [
                    'order_id'            => $o1Id,
                    'menu_id'             => (int) $m1['id'],
                    'menu_name_snapshot'  => $m1['name'],
                    'unit_price_snapshot' => (int) $m1['price'],
                    'quantity'            => 1,
                    'subtotal'            => (int) $m1['price'],
                    'notes'               => 'Sambal dipisah',
                ],
                [
                    'order_id'            => $o1Id,
                    'menu_id'             => (int) $m2['id'],
                    'menu_name_snapshot'  => $m2['name'],
                    'unit_price_snapshot' => (int) $m2['price'],
                    'quantity'            => 2,
                    'subtotal'            => (int) $m2['price'] * 2,
                    'notes'               => 'Es normal',
                ],
            ]);
            $this->db->table('payments')->insert([
                'order_id'          => $o1Id,
                'payment_reference' => 'PAY-20261208-1001',
                'payment_method'    => 'qris',
                'channel_name'      => 'QRIS FoodOrder',
                'account_number'    => 'QRIS',
                'amount'            => $sub + 12500,
                'status'            => 'paid',
                'paid_at'           => date('Y-m-d H:i:s', strtotime('-20 hours -45 minutes')),
                'created_at'        => date('Y-m-d H:i:s', strtotime('-21 hours')),
                'updated_at'        => date('Y-m-d H:i:s', strtotime('-20 hours')),
            ]);
            $this->db->table('order_status_logs')->insertBatch([
                ['order_id' => $o1Id, 'actor_user_id' => $userIds['customer'], 'from_status' => null, 'to_status' => 'pending_payment', 'note' => 'Pesanan dibuat', 'created_at' => date('Y-m-d H:i:s', strtotime('-21 hours'))],
                ['order_id' => $o1Id, 'actor_user_id' => $userIds['customer'], 'from_status' => 'pending_payment', 'to_status' => 'confirmed', 'note' => 'Pembayaran QRIS terverifikasi', 'created_at' => date('Y-m-d H:i:s', strtotime('-20 hours -45 minutes'))],
                ['order_id' => $o1Id, 'actor_user_id' => $userIds['kitchen'], 'from_status' => 'confirmed', 'to_status' => 'ready', 'note' => 'Pesanan selesai dimasak dan dikemas', 'created_at' => date('Y-m-d H:i:s', strtotime('-20 hours -25 minutes'))],
                ['order_id' => $o1Id, 'actor_user_id' => $userIds['courier'], 'from_status' => 'ready', 'to_status' => 'completed', 'note' => 'Diterima oleh pelanggan', 'created_at' => date('Y-m-d H:i:s', strtotime('-20 hours'))],
            ]);
            $this->db->table('menu_reviews')->insert([
                'order_id'   => $o1Id,
                'menu_id'    => (int) $m1['id'],
                'user_id'    => $userIds['customer'],
                'rating'     => 5,
                'comment'    => 'Daging rendang sangat empuk, bumbunya pekat meresap, dan porsinya pas hangat.',
                'created_at' => date('Y-m-d H:i:s', strtotime('-19 hours')),
            ]);
        }

        // Active paid order queued in Kitchen so Kitchen & Admin views have live records
        $sample2 = 'ORD-20261209-1002';
        if (! $this->db->table('orders')->where('order_code', $sample2)->countAllResults()) {
            $m3 = $menuBySlug['sate-ayam-madura-lengkap'];
            $sub2 = (int) $m3['price'] * 2;
            $this->db->table('orders')->insert([
                'order_code'       => $sample2,
                'user_id'          => $userIds['customer'],
                'order_type'       => 'delivery',
                'delivery_address' => 'Gedung Teknik Informatika ITS, Sukolilo, Surabaya',
                'delivery_notes'   => 'Bumbu kacang ekstra bawang merah',
                'subtotal'         => $sub2,
                'delivery_fee'     => 10000,
                'service_fee'      => 2500,
                'discount'         => 0,
                'total_amount'     => $sub2 + 12500,
                'status'           => 'confirmed',
                'expires_at'       => date('Y-m-d H:i:s', strtotime('+1 hour')),
                'created_at'       => date('Y-m-d H:i:s', strtotime('-8 minutes')),
                'updated_at'       => date('Y-m-d H:i:s', strtotime('-5 minutes')),
            ]);
            $o2Id = (int) $this->db->insertID();
            $this->db->table('order_items')->insert([
                'order_id'            => $o2Id,
                'menu_id'             => (int) $m3['id'],
                'menu_name_snapshot'  => $m3['name'],
                'unit_price_snapshot' => (int) $m3['price'],
                'quantity'            => 2,
                'subtotal'            => $sub2,
                'notes'               => 'Tanpa cabai rawit',
            ]);
            $this->db->table('payments')->insert([
                'order_id'          => $o2Id,
                'payment_reference' => 'PAY-20261209-1002',
                'payment_method'    => 'bank_va',
                'channel_name'      => 'BCA Virtual Account',
                'account_number'    => '39081234001002',
                'amount'            => $sub2 + 12500,
                'status'            => 'paid',
                'paid_at'           => date('Y-m-d H:i:s', strtotime('-5 minutes')),
                'created_at'        => date('Y-m-d H:i:s', strtotime('-8 minutes')),
                'updated_at'        => date('Y-m-d H:i:s', strtotime('-5 minutes')),
            ]);
            $this->db->table('order_status_logs')->insertBatch([
                ['order_id' => $o2Id, 'actor_user_id' => $userIds['customer'], 'from_status' => null, 'to_status' => 'pending_payment', 'note' => 'Pesanan dibuat', 'created_at' => date('Y-m-d H:i:s', strtotime('-8 minutes'))],
                ['order_id' => $o2Id, 'actor_user_id' => $userIds['customer'], 'from_status' => 'pending_payment', 'to_status' => 'confirmed', 'note' => 'Pembayaran Virtual Account BCA terverifikasi', 'created_at' => date('Y-m-d H:i:s', strtotime('-5 minutes'))],
            ]);
        }
    }
}
