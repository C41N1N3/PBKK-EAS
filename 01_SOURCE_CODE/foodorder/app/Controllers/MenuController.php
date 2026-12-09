<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class MenuController extends BaseFoodController
{
    public function index(): string
    {
        $q        = trim((string) $this->request->getGet('q'));
        $catSlug  = trim((string) $this->request->getGet('kategori'));
        $spicy    = trim((string) $this->request->getGet('pedas'));
        $sort     = trim((string) $this->request->getGet('urutkan'));

        $builder = $this->db->table('menus m')
            ->select('m.*, mc.name AS category_name, mc.slug AS category_slug')
            ->join('menu_categories mc', 'mc.id = m.category_id')
            ->where('m.deleted_at IS NULL');

        if ($q !== '') {
            $builder->groupStart()
                ->like('m.name', $q)
                ->orLike('m.description', $q)
                ->orLike('mc.name', $q)
                ->groupEnd();
        }
        if ($catSlug !== '') {
            $builder->where('mc.slug', $catSlug);
        }
        if (in_array($spicy, ['none', 'mild', 'medium', 'hot'], true)) {
            $builder->where('m.spicy_level', $spicy);
        }

        if ($sort === 'price_asc') {
            $builder->orderBy('m.price', 'ASC');
        } elseif ($sort === 'price_desc') {
            $builder->orderBy('m.price', 'DESC');
        } else {
            $builder->orderBy('m.status', 'ASC')->orderBy('m.is_featured', 'DESC')->orderBy('m.id', 'ASC');
        }

        $menus = $builder->get()->getResultArray();
        $categories = $this->db->table('menu_categories')->where('status', 1)->orderBy('name', 'ASC')->get()->getResultArray();

        return view('public/menu', $this->baseViewData('Katalog Menu - FOODORDER', [
            'menus'      => $menus,
            'categories' => $categories,
            'filters'    => ['q' => $q, 'kategori' => $catSlug, 'pedas' => $spicy, 'urutkan' => $sort],
        ]));
    }

    public function show(string $slug): string
    {
        $menu = $this->db->table('menus m')
            ->select('m.*, mc.name AS category_name, mc.slug AS category_slug')
            ->join('menu_categories mc', 'mc.id = m.category_id')
            ->where('m.slug', $slug)
            ->where('m.deleted_at IS NULL')
            ->get()
            ->getRowArray();

        if (! is_array($menu)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $reviews = $this->db->table('menu_reviews r')
            ->select('r.*, u.name AS customer_name')
            ->join('users u', 'u.id = r.user_id')
            ->where('r.menu_id', (int) $menu['id'])
            ->orderBy('r.created_at', 'DESC')
            ->get()
            ->getResultArray();

        $avgRow = $this->db->table('menu_reviews')
            ->selectAvg('rating', 'avg_rating')
            ->selectCount('id', 'total_reviews')
            ->where('menu_id', (int) $menu['id'])
            ->get()
            ->getRowArray();

        return view('public/menu_detail', $this->baseViewData($menu['name'] . ' - FOODORDER', [
            'menu'         => $menu,
            'reviews'      => $reviews,
            'avgRating'    => round((float) ($avgRow['avg_rating'] ?? 0), 1),
            'reviewCount'  => (int) ($avgRow['total_reviews'] ?? 0),
        ]));
    }

    public function mediaMenu(string $filename)
    {
        return $this->serveUpload('menus', $filename);
    }

    public function mediaAvatar(string $filename)
    {
        return $this->serveUpload('avatars', $filename);
    }

    private function serveUpload(string $folder, string $filename)
    {
        if (! preg_match('/^[a-zA-Z0-9._-]+\.(jpg|jpeg|png|webp)$/', $filename)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $path = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . $folder . DIRECTORY_SEPARATOR . $filename;
        if (! is_file($path)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $ext  = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'png'  => 'image/png',
            'webp' => 'image/webp',
            default => 'image/jpeg',
        };

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Cache-Control', 'public, max-age=3600')
            ->setBody((string) file_get_contents($path));
    }
}
