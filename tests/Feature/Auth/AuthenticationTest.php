<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_dapat_melihat_halaman_login(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke Portal Admin');
    }

    public function test_admin_dapat_login_dan_diarahkan_ke_dashboard(): void
    {
        $admin = User::factory()->admin()->create(['password' => 'rahasia123']);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_login_menerima_email_tanpa_membedakan_huruf_besar_kecil(): void
    {
        $editor = User::factory()->editor()->create([
            'email' => 'editor@example.com',
            'password' => 'rahasia123',
        ]);

        $this->post(route('login.store'), [
            'email' => '  EDITOR@Example.COM  ',
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($editor);
    }

    public function test_editor_dapat_login_dan_diarahkan_ke_dashboard(): void
    {
        $editor = User::factory()->editor()->create(['password' => 'rahasia123']);

        $this->post(route('login.store'), [
            'email' => $editor->email,
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($editor);
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        $user = User::factory()->editor()->create(['password' => 'rahasia123']);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'password-salah',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_percobaan_login_dibatasi_setelah_lima_kali_gagal(): void
    {
        $user = User::factory()->editor()->create(['password' => 'rahasia123']);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'password-salah',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'rahasia123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan login',
            session('errors')->getBag('default')->first('email'),
        );
        $this->assertGuest();
    }

    public function test_user_dapat_logout(): void
    {
        $user = User::factory()->admin()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_guest_diarahkan_ke_login_saat_mengakses_area_admin(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
    }

    public function test_user_terautentikasi_diarahkan_dari_halaman_login(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_tidak_tersedia_registrasi_publik(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Pengguna Baru',
            'email' => 'baru@example.com',
            'password' => 'rahasia123',
        ])->assertNotFound();
    }
}
