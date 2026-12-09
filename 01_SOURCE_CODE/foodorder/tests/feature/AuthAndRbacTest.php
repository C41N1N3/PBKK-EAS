<?php

namespace Tests\Feature;

require_once __DIR__ . '/FoodFeatureTestCase.php';

use CodeIgniter\Security\Exceptions\SecurityException;

/**
 * @internal
 */
final class AuthAndRbacTest extends FoodFeatureTestCase
{
    public function testPublicCatalogPagesReturn200(): void
    {
        $home = $this->get('/');
        $home->assertStatus(200);
        $home->assertSee('FOODORDER');
        $home->assertSee('Nasi Goreng Kampung Spesial');

        $catalog = $this->get('/menu');
        $catalog->assertStatus(200);
        $catalog->assertSee('Katalog Menu Nusantara');

        $detail = $this->get('/menu/nasi-goreng-kampung-spesial');
        $detail->assertStatus(200);
        $detail->assertSee('Nasi Goreng Kampung Spesial');
    }

    public function testRegisterLoginAndLogoutWorkflow(): void
    {
        $reg = $this->withSession([csrf_token() => csrf_hash()])->post('/auth/register', $this->withCsrf([
            'name'             => 'Dewi Mahasiswa',
            'email'            => 'dewi.test@foodorder.test',
            'phone'            => '081234567899',
            'password'         => 'Rahasia123',
            'password_confirm' => 'Rahasia123',
        ]));
        $reg->assertRedirectTo('/login');
        $this->seeInDatabase('users', ['email' => 'dewi.test@foodorder.test']);

        $login = $this->withSession([csrf_token() => csrf_hash()])->post('/auth/login', $this->withCsrf([
            'email'    => 'dewi.test@foodorder.test',
            'password' => 'Rahasia123',
        ]));
        $login->assertRedirectTo('/menu');
        $this->assertTrue((bool) session()->get('logged_in'));

        $logout = $this->withSession($this->sessionFor('dewi.test@foodorder.test'))->post('/logout', $this->withCsrf());
        $logout->assertRedirectTo('/login');
    }

    public function testPostWithoutCsrfIsRejected(): void
    {
        $this->expectException(SecurityException::class);

        $this->post('/auth/login', [
            'email'    => 'customer@foodorder.test',
            'password' => 'Customer2026!',
        ]);
    }

    public function testCustomerIsBlockedWith403FromStaffPortals(): void
    {
        $custSession = $this->sessionFor('customer@foodorder.test');

        $adminRes = $this->withSession($custSession)->get('/admin/dashboard');
        $adminRes->assertStatus(403);
        $adminRes->assertSee('Error 403');

        $kitchenRes = $this->withSession($custSession)->get('/kitchen/orders');
        $kitchenRes->assertStatus(403);

        $courierRes = $this->withSession($custSession)->get('/courier/deliveries');
        $courierRes->assertStatus(403);
    }

    public function testInactiveUserCannotLogin(): void
    {
        $this->db->table('users')->where('email', 'customer@foodorder.test')->update(['status' => 0]);

        $res = $this->withSession([csrf_token() => csrf_hash()])->post('/auth/login', $this->withCsrf([
            'email'    => 'customer@foodorder.test',
            'password' => 'Customer2026!',
        ]));

        $res->assertRedirect();
        $this->assertNull(session()->get('logged_in'));
    }
}
