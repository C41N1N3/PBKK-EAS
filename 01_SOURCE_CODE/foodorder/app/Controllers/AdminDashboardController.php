<?php

namespace App\Controllers;

class AdminDashboardController extends BaseFoodController
{
    public function index(): string
    {
        $totalMenus      = $this->db->table('menus')->where('deleted_at IS NULL')->countAllResults();
        $totalCategories = $this->db->table('menu_categories')->where('status', 1)->countAllResults();
        $totalOrders     = $this->db->table('orders')->countAllResults();
        $activeOrders    = $this->db->table('orders')->whereIn('status', ['confirmed', 'preparing', 'ready', 'delivering'])->countAllResults();
        $revRow          = $this->db->table('orders o')
            ->selectSum('o.total_amount', 'revenue')
            ->join('payments p', 'p.order_id = o.id')
            ->where('p.status', 'paid')
            ->get()
            ->getRowArray();

        // Real sales grouped by menu category
        $catSales = $this->db->table('order_items oi')
            ->select('mc.name AS label, COALESCE(SUM(oi.subtotal), 0) AS total_sales, COALESCE(SUM(oi.quantity), 0) AS total_qty')
            ->join('menus m', 'm.id = oi.menu_id')
            ->join('menu_categories mc', 'mc.id = m.category_id')
            ->join('orders o', 'o.id = oi.order_id')
            ->where('o.status !=', 'cancelled')
            ->groupBy('mc.id, mc.name')
            ->orderBy('total_sales', 'DESC')
            ->get()
            ->getResultArray();

        $statusRows = $this->db->table('orders')
            ->select('status, COUNT(id) AS total')
            ->groupBy('status')
            ->get()
            ->getResultArray();

        $recentOrders = $this->db->table('orders o')
            ->select('o.*, u.name AS customer_name, p.channel_name, p.status AS payment_status')
            ->join('users u', 'u.id = o.user_id')
            ->join('payments p', 'p.order_id = o.id', 'left')
            ->orderBy('o.created_at', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        return view('admin/dashboard', $this->baseViewData('Dashboard Admin - FOODORDER', [
            'kpis' => [
                'menus'      => $totalMenus,
                'categories' => $totalCategories,
                'orders'     => $totalOrders,
                'active'     => $activeOrders,
                'revenue'    => (int) ($revRow['revenue'] ?? 0),
                'users'      => $this->db->table('users')->where('status', 1)->countAllResults(),
            ],
            'catSales'     => $catSales,
            'statusRows'   => $statusRows,
            'recentOrders' => $recentOrders,
        ]));
    }
}
