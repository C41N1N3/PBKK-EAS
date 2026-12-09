<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table = 'menus';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'category_id', 'name', 'slug', 'description', 'price', 'stock',
        'image', 'prep_minutes', 'spicy_level', 'is_featured', 'status',
    ];
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;

    public function imageUrl(array $menu): string
    {
        $image = (string) ($menu['image'] ?? '');
        if ($image === '') {
            return base_url('assets/menus/nasi-goreng.jpg');
        }
        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://') || str_starts_with($image, '/')) {
            return str_starts_with($image, '/') ? base_url(ltrim($image, '/')) : $image;
        }

        return site_url('media/menus/' . $image);
    }
}
