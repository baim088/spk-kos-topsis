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

    public function test_authenticated_admin_cannot_access_public_routes_and_stays_in_admin(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->get('/')->assertRedirect('/admin');
        $this->actingAs($admin)->get('/rekomendasi')->assertRedirect('/admin');
        $this->actingAs($admin)->get('/rekomendasi/hasil')->assertRedirect('/admin');
        $this->actingAs($admin)->get('/rekomendasi/detail')->assertRedirect('/admin');

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Edit Profil')
            ->assertSee('Edit Password')
            ->assertSee('/admin/rekomendasi')
            ->assertSee('Sebaran Kategori Kos');
    }

    public function test_admin_can_update_profile_and_password_with_current_password_check(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Lama',
            'email' => 'lama@spkkos.test',
            'password' => Hash::make('rahasia123'),
        ]);

        $this->actingAs($admin)
            ->get('/admin/profil')
            ->assertOk()
            ->assertSee('Edit Profil Administrator')
            ->assertSee('Administrator');

        $this->actingAs($admin)
            ->get('/admin/password')
            ->assertOk()
            ->assertSee('Edit Password Administrator');

        $this->actingAs($admin)
            ->put('/admin/profil', [
                'name' => 'Admin Baru',
                'email' => 'baru@spkkos.test',
            ])
            ->assertRedirect('/admin/profil');

        $this->assertSame('Admin Baru', $admin->fresh()->name);
        $this->assertSame('baru@spkkos.test', $admin->fresh()->email);

        $this->actingAs($admin)
            ->from('/admin/password')
            ->put('/admin/password', [
                'current_password' => 'salah123',
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordbaru123',
            ])
            ->assertRedirect('/admin/password')
            ->assertSessionHasErrors('current_password');

        $this->actingAs($admin)
            ->put('/admin/password', [
                'current_password' => 'rahasia123',
                'password' => 'passwordbaru123',
                'password_confirmation' => 'passwordbaru123',
            ])
            ->assertRedirect('/admin/password');

        $this->assertTrue(Hash::check('passwordbaru123', $admin->fresh()->password));
    }

    public function test_login_rate_limiting_and_unauthenticated_profile_or_simulation_routes(): void
    {
        $this->get('/admin/profil')->assertRedirect('/login');
        $this->get('/admin/password')->assertRedirect('/login');
        $this->get('/admin/rekomendasi')->assertRedirect('/login');

        User::factory()->create([
            'email' => 'throttle@spkkos.test',
            'password' => Hash::make('rahasia123'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->from('/login')
                ->post('/login', ['email' => 'throttle@spkkos.test', 'password' => 'salah'])
                ->assertRedirect('/login');
        }

        $this->from('/login')
            ->post('/login', ['email' => 'throttle@spkkos.test', 'password' => 'salah'])
            ->assertStatus(429);
    }
}
