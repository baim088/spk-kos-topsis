<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_access_to_admin_routes_redirects_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/kriteria')->assertRedirect('/login');
        $this->get('/admin/kos')->assertRedirect('/login');
        $this->get('/admin/impor')->assertRedirect('/login');
        $this->get('/admin/pengaturan')->assertRedirect('/login');
    }

    public function test_login_page_renders_and_public_registration_is_unavailable(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke Dashboard Admin');

        $this->get('/register')->assertNotFound();
    }

    public function test_admin_can_login_with_valid_credentials_and_logout(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@spkkos.test',
            'password' => Hash::make('rahasia123'),
        ]);

        $loginResponse = $this->post('/login', [
            'email' => 'admin@spkkos.test',
            'password' => 'rahasia123',
        ]);

        $loginResponse->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Total Data Kos')
            ->assertSee('Total Kriteria')
            ->assertSee('Total Bobot')
            ->assertSee('Kelengkapan Data');

        $logoutResponse = $this->post('/logout');

        $logoutResponse->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'admin@spkkos.test',
            'password' => Hash::make('rahasia123'),
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@spkkos.test',
            'password' => 'salah',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
