<?php

namespace App\Controllers;

class AdminCategoryController extends BaseFoodController
{
    public function index(): string
    {
        $categories = $this->db->table('menu_categories mc')
            ->select('mc.*, COUNT(m.id) AS menu_count')
            ->join('menus m', 'm.category_id = mc.id AND m.deleted_at IS NULL', 'left')
            ->groupBy('mc.id')
            ->orderBy('mc.name', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/categories', $this->baseViewData('Kategori Menu - FOODORDER', [
            'categories' => $categories,
        ]));
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[2]|max_length[100]',
            'description' => 'permit_empty|max_length[255]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->to('/admin/categories')->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = trim((string) $this->request->getPost('name'));
        $base = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-')) ?: 'kategori';
        $slug = $base;
        if ($this->db->table('menu_categories')->where('slug', $slug)->countAllResults() > 0) {
            $slug .= '-' . substr(bin2hex(random_bytes(2)), 0, 4);
        }

        $now = date('Y-m-d H:i:s');
        $this->db->table('menu_categories')->insert([
            'name'        => $name,
            'slug'        => $slug,
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'status'      => 1,
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);

        return redirect()->to('/admin/categories')->with('success', "Kategori {$name} berhasil ditambahkan.");
    }

    public function update(int $id)
    {
        $name   = trim((string) $this->request->getPost('name'));
        $desc   = trim((string) $this->request->getPost('description'));
        $status = (int) ($this->request->getPost('status') ?? 1) === 1 ? 1 : 0;

        if (mb_strlen($name) < 2) {
            return redirect()->to('/admin/categories')->with('error', 'Nama kategori minimal 2 karakter.');
        }

        $this->db->table('menu_categories')->where('id', $id)->update([
            'name'        => $name,
            'description' => $desc !== '' ? $desc : null,
            'status'      => $status,
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori diperbarui.');
    }

    public function delete(int $id)
    {
        $menuCount = $this->db->table('menus')
            ->where('category_id', $id)
            ->where('deleted_at IS NULL')
            ->countAllResults();

        if ($menuCount > 0) {
            return redirect()->to('/admin/categories')
                ->with('error', "Kategori tidak dapat dihapus karena masih memiliki {$menuCount} menu aktif.");
        }

        $this->db->table('menu_categories')->where('id', $id)->delete();

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus.');
    }
}
