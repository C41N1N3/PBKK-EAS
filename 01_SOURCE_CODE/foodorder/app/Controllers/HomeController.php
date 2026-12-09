<?php

namespace App\Controllers;

class HomeController extends BaseFoodController
{
    public function index(): string
    {
        $categories = $this->db->table('menu_categories')
            ->where('status', 1)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $featured = $this->db->table('menus m')
            ->select('m.*, mc.name AS category_name, mc.slug AS category_slug')
            ->join('menu_categories mc', 'mc.id = m.category_id')
            ->where('m.deleted_at IS NULL')
            ->where('m.status', 'available')
            ->orderBy('m.is_featured', 'DESC')
            ->orderBy('m.id', 'ASC')
            ->limit(6)
            ->get()
            ->getResultArray();

        $stats = [
            'menus'      => $this->db->table('menus')->where('deleted_at IS NULL')->where('status', 'available')->countAllResults(),
            'categories' => count($categories),
            'orders'     => $this->db->table('orders')->where('status !=', 'cancelled')->countAllResults(),
        ];

        $recentReviews = $this->db->table('menu_reviews r')
            ->select('r.*, m.name AS menu_name, m.slug AS menu_slug, u.name AS customer_name')
            ->join('menus m', 'm.id = r.menu_id')
            ->join('users u', 'u.id = r.user_id')
            ->orderBy('r.created_at', 'DESC')
            ->limit(3)
            ->get()
            ->getResultArray();

        return view('public/home', $this->baseViewData('FOODORDER - Pesan Makanan Nusantara Segar', [
            'categories'    => $categories,
            'featured'      => $featured,
            'stats'         => $stats,
            'recentReviews' => $recentReviews,
        ]));
    }
}
