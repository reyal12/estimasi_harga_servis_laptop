<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_open_admin_panel(): void
    {
        $customer = User::factory()->create(['role' => 'pengguna']);

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admin_can_open_admin_panel(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard administrator')
            ->assertSee(route('admin.dashboard'))
            ->assertDontSee('Panel admin')
            ->assertSee('<span>Profil</span>', false)
            ->assertDontSee('<span>Profil saya</span>', false)
            ->assertSee('Daftar akun')
            ->assertDontSee('Tinjau model fuzzy')
            ->assertDontSee('Buat estimasi')
            ->assertDontSee('Estimasi baru');
    }

    public function test_admin_can_review_the_read_only_fuzzy_model_and_customers_cannot_open_it(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'pengguna']);

        $this->actingAs($admin)
            ->get(route('admin.model'))
            ->assertOk()
            ->assertSee('Basis aturan IF–THEN')
            ->assertSee('Hampir terus-menerus')
            ->assertSee('Tidak bisa dipakai')
            ->assertSee('Kurva fungsi keanggotaan Frekuensi keluhan')
            ->assertSee('Menu utama')
            ->assertDontSee('Pengelolaan')
            ->assertSee(route('admin.dashboard'))
            ->assertSee(route('admin.model'))
            ->assertSee(route('riwayat.index'))
            ->assertSee(route('profile.edit'));

        $this->actingAs($customer)
            ->get(route('admin.model'))
            ->assertForbidden();
    }

    public function test_customer_dashboard_uses_the_short_profile_navigation_label(): void
    {
        $customer = User::factory()->create(['role' => 'pengguna']);

        $this->actingAs($customer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('<span>Profil</span>', false)
            ->assertDontSee('<span>Profil saya</span>', false)
            ->assertDontSee('Mulai estimasi')
            ->assertDontSee('Lihat riwayat');
    }

    public function test_admin_is_limited_to_monitoring_and_cannot_create_or_delete_estimations(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));

        $this->get(route('estimasi.form'))
            ->assertForbidden();

        $this->post(route('estimasi.store'), [
            'tingkat_kerusakan' => 25,
            'usia_laptop' => 3,
            'kesulitan_perbaikan' => 4,
        ])->assertForbidden();

        $this->delete(route('riwayat.destroy', 1))
            ->assertForbidden();
    }

    public function test_registration_cannot_assign_admin_role(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Pelanggan Baru',
            'email' => 'customer@example.com',
            'password' => 'password-123',
            'password_confirmation' => 'password-123',
            'role' => 'admin',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'customer@example.com',
            'role' => 'pengguna',
        ]);
    }
}
