<?php

namespace Tests\Feature;

require_once __DIR__ . '/FoodFeatureTestCase.php';

/**
 * @internal
 */
final class MenuAndCategoryCrudTest extends FoodFeatureTestCase
{
    public function testAdminCanCreateUpdateAndDeleteCategory(): void
    {
        $admin = $this->sessionFor('admin@foodorder.test');

        $create = $this->withSession($admin)->post('/admin/categories', $this->withCsrf([
            'name'        => 'Camilan Goreng',
            'description' => 'Tempe mendoan dan bakwan hangat',
        ]));
        $create->assertRedirectTo('/admin/categories');
        $this->seeInDatabase('menu_categories', ['name' => 'Camilan Goreng']);

        $cat = $this->db->table('menu_categories')->where('name', 'Camilan Goreng')->get()->getRowArray();
        $this->assertIsArray($cat);

        $update = $this->withSession($admin)->post('/admin/categories/' . (int) $cat['id'], $this->withCsrf([
            'name'        => 'Camilan Nusantara',
            'description' => 'Gorengan segar hangat',
            'status'      => '1',
        ]));
        $update->assertRedirectTo('/admin/categories');
        $this->seeInDatabase('menu_categories', ['id' => (int) $cat['id'], 'name' => 'Camilan Nusantara']);

        $delete = $this->withSession($admin)->post('/admin/categories/' . (int) $cat['id'] . '/delete', $this->withCsrf());
        $delete->assertRedirectTo('/admin/categories');
        $this->dontSeeInDatabase('menu_categories', ['id' => (int) $cat['id']]);
    }

    public function testAdminCannotDeleteCategoryThatStillHasMenus(): void
    {
        $admin = $this->sessionFor('admin@foodorder.test');
        $cat   = $this->db->table('menu_categories')->where('slug', 'makanan-utama')->get()->getRowArray();
        $this->assertIsArray($cat);

        $res = $this->withSession($admin)->post('/admin/categories/' . (int) $cat['id'] . '/delete', $this->withCsrf());
        $res->assertRedirectTo('/admin/categories');
        $this->seeInDatabase('menu_categories', ['id' => (int) $cat['id']]);
    }

    public function testAdminCanCreateUpdateAndSoftDeleteMenu(): void
    {
        $admin = $this->sessionFor('admin@foodorder.test');
        $cat   = $this->db->table('menu_categories')->where('slug', 'makanan-utama')->get()->getRowArray();

        $create = $this->withSession($admin)->post('/admin/menus', $this->withCsrf([
            'name'         => 'Ayam Geprek Sambal Matah',
            'category_id'  => (string) $cat['id'],
            'price'        => '31000',
            'stock'        => '25',
            'prep_minutes' => '15',
            'spicy_level'  => 'hot',
            'status'       => 'available',
            'description'  => 'Ayam goreng renyah dengan sambal matah Bali segar.',
            'is_featured'  => '1',
        ]));
        $create->assertRedirectTo('/admin/menus');
        $this->seeInDatabase('menus', ['name' => 'Ayam Geprek Sambal Matah', 'price' => 31000]);

        $menu = $this->db->table('menus')->where('name', 'Ayam Geprek Sambal Matah')->get()->getRowArray();
        $this->assertIsArray($menu);

        $update = $this->withSession($admin)->post('/admin/menus/' . (int) $menu['id'], $this->withCsrf([
            'name'         => 'Ayam Geprek Sambal Matah Spesial',
            'category_id'  => (string) $cat['id'],
            'price'        => '33000',
            'stock'        => '30',
            'prep_minutes' => '18',
            'spicy_level'  => 'medium',
            'status'       => 'available',
            'description'  => 'Porsi lengkap dengan nasi hangat.',
        ]));
        $update->assertRedirectTo('/admin/menus');
        $this->seeInDatabase('menus', ['id' => (int) $menu['id'], 'price' => 33000, 'stock' => 30]);

        $del = $this->withSession($admin)->post('/admin/menus/' . (int) $menu['id'] . '/delete', $this->withCsrf());
        $del->assertRedirectTo('/admin/menus');

        $deleted = $this->db->table('menus')->where('id', (int) $menu['id'])->get()->getRowArray();
        $this->assertNotNull($deleted['deleted_at']);
    }

    public function testCatalogFilteringByKeywordCategorySpicyAndSort(): void
    {
        $res = $this->get('/menu?q=rendang&kategori=makanan-utama&pedas=medium&urutkan=price_asc');
        $res->assertStatus(200);
        $res->assertSee('Rendang Daging Minang');
        $res->assertDontSee('Es Kopi Gula Aren');
    }
}
