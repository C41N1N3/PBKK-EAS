<?php

namespace Tests\Feature;

require_once __DIR__ . '/FoodFeatureTestCase.php';

/**
 * @internal
 */
final class KitchenCourierAndReportTest extends FoodFeatureTestCase
{
    public function testKitchenAndCourierWorkflowRespectsRoleBoundaries(): void
    {
        $kitchen = $this->sessionFor('kitchen@foodorder.test');
        $courier = $this->sessionFor('courier@foodorder.test');

        $seededConfirmed = $this->db->table('orders')->where('status', 'confirmed')->get()->getRowArray();
        $this->assertIsArray($seededConfirmed);
        $ordId = (int) $seededConfirmed['id'];

        // Kitchen moves confirmed -> preparing -> ready
        $toPrep = $this->withSession($kitchen)->post("/kitchen/orders/{$ordId}/status", $this->withCsrf([
            'status' => 'preparing',
            'note'   => 'Dimasak oleh Chef Budi',
        ]));
        $toPrep->assertRedirectTo('/kitchen/orders');
        $this->seeInDatabase('orders', ['id' => $ordId, 'status' => 'preparing']);

        $toReady = $this->withSession($kitchen)->post("/kitchen/orders/{$ordId}/status", $this->withCsrf([
            'status' => 'ready',
            'note'   => 'Siap diantar kurir',
        ]));
        $toReady->assertRedirectTo('/kitchen/orders');
        $this->seeInDatabase('orders', ['id' => $ordId, 'status' => 'ready']);

        // Kitchen cannot advance ready -> completed
        $kitchenComplete = $this->withSession($kitchen)->post("/kitchen/orders/{$ordId}/status", $this->withCsrf([
            'status' => 'completed',
        ]));
        $kitchenComplete->assertRedirectTo('/kitchen/orders');
        $this->seeInDatabase('orders', ['id' => $ordId, 'status' => 'ready']);

        // Kitchen can toggle menu stock visibility
        $menu = $this->db->table('menus')->where('slug', 'es-teh-leci-dingin')->get()->getRowArray();
        $this->assertIsArray($menu);
        $this->withSession($kitchen)->post('/kitchen/menus/' . (int) $menu['id'] . '/toggle', $this->withCsrf())
            ->assertRedirectTo('/kitchen/orders');
        $this->seeInDatabase('menus', ['id' => (int) $menu['id'], 'status' => 'unavailable']);

        // Courier moves ready -> delivering -> completed
        $toDeliv = $this->withSession($courier)->post("/courier/deliveries/{$ordId}/status", $this->withCsrf([
            'status' => 'delivering',
            'note'   => 'Kurir Raka menuju lokasi',
        ]));
        $toDeliv->assertRedirectTo('/courier/deliveries');
        $this->seeInDatabase('orders', ['id' => $ordId, 'status' => 'delivering']);

        $toDone = $this->withSession($courier)->post("/courier/deliveries/{$ordId}/status", $this->withCsrf([
            'status' => 'completed',
            'note'   => 'Diterima pelanggan',
        ]));
        $toDone->assertRedirectTo('/courier/deliveries');
        $this->seeInDatabase('orders', ['id' => $ordId, 'status' => 'completed']);
    }

    public function testAdminUsersManagementAndPdfExcelReports(): void
    {
        $admin = $this->sessionFor('admin@foodorder.test');
        $kitchenRole = $this->db->table('roles')->where('name', 'kitchen')->get()->getRowArray();

        $createUser = $this->withSession($admin)->post('/admin/users', $this->withCsrf([
            'name'     => 'Sinta Staf Dapur',
            'email'    => 'sinta.kitchen@foodorder.test',
            'role_id'  => (string) $kitchenRole['id'],
            'phone'    => '08190001122',
            'password' => 'KitchenBaru2026!',
        ]));
        $createUser->assertRedirectTo('/admin/users');
        $this->seeInDatabase('users', ['email' => 'sinta.kitchen@foodorder.test', 'status' => 1]);

        $newUser = $this->db->table('users')->where('email', 'sinta.kitchen@foodorder.test')->get()->getRowArray();
        $this->withSession($admin)->post('/admin/users/' . (int) $newUser['id'] . '/toggle', $this->withCsrf())
            ->assertRedirectTo('/admin/users');
        $this->seeInDatabase('users', ['id' => (int) $newUser['id'], 'status' => 0]);

        $repHtml = $this->withSession($admin)->get('/admin/reports');
        $repHtml->assertStatus(200);
        $repHtml->assertSee('Laporan Transaksi Penjualan');

        $repPdf = $this->withSession($admin)->get('/admin/reports/pdf');
        $repPdf->assertStatus(200);
        $this->assertStringStartsWith('%PDF-', (string) $repPdf->response()->getBody());

        $repXls = $this->withSession($admin)->get('/admin/reports/excel');
        $repXls->assertStatus(200);
        $this->assertStringContainsString('<Workbook', (string) $repXls->response()->getBody());
    }
}
