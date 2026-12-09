<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Creates all 11 normalized MySQL tables for FOODORDER.
 */
final class CreateFoodOrderSchema extends Migration
{
    public function up(): void
    {
        // 1. roles
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'description' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('roles', true);

        // 2. users
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'role_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 160],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'phone'         => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
            'address'       => ['type' => 'TEXT', 'null' => true],
            'avatar'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('users', true);

        // 3. menu_categories
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'slug'        => ['type' => 'VARCHAR', 'constraint' => 120],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('menu_categories', true);

        // 4. menus
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'category_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'name'         => ['type' => 'VARCHAR', 'constraint' => 140],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 160],
            'description'  => ['type' => 'TEXT', 'null' => true],
            'price'        => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'stock'        => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'image'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'prep_minutes' => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 15],
            'spicy_level'  => ['type' => 'ENUM', 'constraint' => ['none', 'mild', 'medium', 'hot'], 'default' => 'none'],
            'is_featured'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'status'       => ['type' => 'ENUM', 'constraint' => ['available', 'unavailable'], 'default' => 'available'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey(['category_id', 'status']);
        $this->forge->addForeignKey('category_id', 'menu_categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('menus', true);

        // 5. cart_items
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'menu_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'quantity'   => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'notes'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'menu_id']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('menu_id', 'menus', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('cart_items', true);

        // 6. orders
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_code'       => ['type' => 'VARCHAR', 'constraint' => 36],
            'user_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'order_type'       => ['type' => 'ENUM', 'constraint' => ['delivery', 'pickup', 'dine_in'], 'default' => 'delivery'],
            'table_number'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'delivery_address' => ['type' => 'TEXT', 'null' => true],
            'delivery_notes'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'subtotal'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'delivery_fee'     => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'service_fee'      => ['type' => 'INT', 'unsigned' => true, 'default' => 2500],
            'discount'         => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'total_amount'     => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'status'           => ['type' => 'ENUM', 'constraint' => ['pending_payment', 'confirmed', 'preparing', 'ready', 'delivering', 'completed', 'cancelled'], 'default' => 'pending_payment'],
            'expires_at'       => ['type' => 'DATETIME'],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('order_code');
        $this->forge->addKey(['user_id', 'status']);
        $this->forge->addKey(['status', 'expires_at']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('orders', true);

        // 7. order_items
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'menu_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'menu_name_snapshot'  => ['type' => 'VARCHAR', 'constraint' => 140],
            'unit_price_snapshot' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'quantity'            => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'subtotal'            => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'notes'               => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('menu_id', 'menus', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('order_items', true);

        // 8. payments
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'payment_reference' => ['type' => 'VARCHAR', 'constraint' => 64],
            'payment_method'    => ['type' => 'ENUM', 'constraint' => ['qris', 'bank_va', 'e_wallet', 'cod'], 'default' => 'qris'],
            'channel_name'      => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'account_number'    => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'amount'            => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'status'            => ['type' => 'ENUM', 'constraint' => ['pending', 'paid', 'failed', 'expired', 'refunded'], 'default' => 'pending'],
            'paid_at'           => ['type' => 'DATETIME', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('payment_reference');
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('payments', true);

        // 9. order_status_logs
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'actor_user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'from_status'   => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'to_status'     => ['type' => 'VARCHAR', 'constraint' => 30],
            'note'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'    => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('actor_user_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('order_status_logs', true);

        // 10. menu_reviews
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'order_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'menu_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'user_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'rating'     => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 5],
            'comment'    => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['order_id', 'menu_id', 'user_id']);
        $this->forge->addForeignKey('order_id', 'orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('menu_id', 'menus', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('menu_reviews', true);

        // 11. activity_logs
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'action'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'object_type' => ['type' => 'VARCHAR', 'constraint' => 50],
            'object_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'metadata'    => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('activity_logs', true);
    }

    public function down(): void
    {
        foreach ([
            'activity_logs', 'menu_reviews', 'order_status_logs', 'payments',
            'order_items', 'orders', 'cart_items', 'menus',
            'menu_categories', 'users', 'roles',
        ] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
