<?php

namespace App\Controllers;

use App\Services\UploadService;
use CodeIgniter\Exceptions\PageNotFoundException;

class AdminMenuController extends BaseFoodController
{
    public function index(): string
    {
        $menus = $this->db->table('menus m')
            ->select('m.*, mc.name AS category_name')
            ->join('menu_categories mc', 'mc.id = m.category_id')
            ->where('m.deleted_at IS NULL')
            ->orderBy('m.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/menus', $this->baseViewData('Manajemen Menu - FOODORDER', [
            'menus' => $menus,
        ]));
    }

    public function createForm(): string
    {
        $categories = $this->db->table('menu_categories')->where('status', 1)->orderBy('name', 'ASC')->get()->getResultArray();

        return view('admin/menu_form', $this->baseViewData('Tambah Menu Baru - FOODORDER', [
            'menu'       => null,
            'categories' => $categories,
        ]));
    }

    public function store()
    {
        $rules = [
            'name'         => 'required|min_length[3]|max_length[140]',
            'category_id'  => 'required|integer',
            'price'        => 'required|integer|greater_than[0]',
            'stock'        => 'required|integer|greater_than_equal_to[0]',
            'prep_minutes' => 'required|integer|greater_than[0]',
            'spicy_level'  => 'required|in_list[none,mild,medium,hot]',
            'status'       => 'required|in_list[available,unavailable]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $up = (new UploadService())->storeImage($this->request->getFile('image'), 'menus', 'menu');
        if (! $up['ok']) {
            return redirect()->back()->withInput()->with('error', $up['error']);
        }

        $name = trim((string) $this->request->getPost('name'));
        $slug = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-')) . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
        $now  = date('Y-m-d H:i:s');

        $this->db->table('menus')->insert([
            'category_id'  => (int) $this->request->getPost('category_id'),
            'name'         => $name,
            'slug'         => $slug,
            'description'  => trim((string) $this->request->getPost('description')),
            'price'        => (int) $this->request->getPost('price'),
            'stock'        => (int) $this->request->getPost('stock'),
            'image'        => $up['filename'] ?? '/assets/menus/nasi-goreng.jpg',
            'prep_minutes' => (int) $this->request->getPost('prep_minutes'),
            'spicy_level'  => (string) $this->request->getPost('spicy_level'),
            'is_featured'  => $this->request->getPost('is_featured') ? 1 : 0,
            'status'       => (string) $this->request->getPost('status'),
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);

        return redirect()->to('/admin/menus')->with('success', "Menu {$name} berhasil ditambahkan.");
    }

    public function editForm(int $id): string
    {
        $menu = $this->db->table('menus')->where('id', $id)->where('deleted_at IS NULL')->get()->getRowArray();
        if (! is_array($menu)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $categories = $this->db->table('menu_categories')->orderBy('name', 'ASC')->get()->getResultArray();

        return view('admin/menu_form', $this->baseViewData("Edit Menu: {$menu['name']}", [
            'menu'       => $menu,
            'categories' => $categories,
        ]));
    }

    public function update(int $id)
    {
        $menu = $this->db->table('menus')->where('id', $id)->where('deleted_at IS NULL')->get()->getRowArray();
        if (! is_array($menu)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'name'         => 'required|min_length[3]|max_length[140]',
            'category_id'  => 'required|integer',
            'price'        => 'required|integer|greater_than[0]',
            'stock'        => 'required|integer|greater_than_equal_to[0]',
            'prep_minutes' => 'required|integer|greater_than[0]',
            'spicy_level'  => 'required|in_list[none,mild,medium,hot]',
            'status'       => 'required|in_list[available,unavailable]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $up = (new UploadService())->storeImage($this->request->getFile('image'), 'menus', 'menu');
        if (! $up['ok']) {
            return redirect()->back()->withInput()->with('error', $up['error']);
        }

        $this->db->table('menus')->where('id', $id)->update([
            'category_id'  => (int) $this->request->getPost('category_id'),
            'name'         => trim((string) $this->request->getPost('name')),
            'description'  => trim((string) $this->request->getPost('description')),
            'price'        => (int) $this->request->getPost('price'),
            'stock'        => (int) $this->request->getPost('stock'),
            'image'        => $up['filename'] ?? $menu['image'],
            'prep_minutes' => (int) $this->request->getPost('prep_minutes'),
            'spicy_level'  => (string) $this->request->getPost('spicy_level'),
            'is_featured'  => $this->request->getPost('is_featured') ? 1 : 0,
            'status'       => (string) $this->request->getPost('status'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/menus')->with('success', 'Menu berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $this->db->table('menus')->where('id', $id)->update(['deleted_at' => date('Y-m-d H:i:s'), 'status' => 'unavailable']);

        return redirect()->to('/admin/menus')->with('success', 'Menu diarsipkan dari daftar aktif.');
    }
}
