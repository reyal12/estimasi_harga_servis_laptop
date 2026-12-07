<?php

namespace Tests\Feature;

use App\Models\EstimasiServis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class NotifikasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_only_sees_notifications_for_their_own_estimations(): void
    {
        $customer = User::factory()->create(['name' => 'Pelanggan Saya']);
        $otherCustomer = User::factory()->create(['name' => 'Pelanggan Lain']);
        $this->createEstimation($customer, 123000);
        $this->createEstimation($otherCustomer, 999000);

        $this->actingAs($customer)
            ->get(route('notifikasi.index'))
            ->assertOk()
            ->assertSee('Hasil estimasi servis Anda sudah tersedia')
            ->assertSee('Rp123.000')
            ->assertDontSee('Rp999.000')
            ->assertSee('Buka notifikasi');
    }

    public function test_admin_sees_notifications_for_all_estimations(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['name' => 'Pelanggan Demo']);
        $this->createEstimation($customer, 456000);

        $this->actingAs($admin)
            ->get(route('notifikasi.index'))
            ->assertOk()
            ->assertSee('Estimasi baru dari Pelanggan Demo')
            ->assertSee('Rp456.000');
    }

    private function createEstimation(User $user, int $cost): void
    {
        EstimasiServis::create([
            'user_id' => $user->id,
            'session_token' => (string) Str::uuid(),
            'tingkat_kerusakan' => 2,
            'usia_laptop' => 3,
            'kesulitan_perbaikan' => 2,
            'estimasi_biaya' => $cost,
            'kategori_biaya' => 'Murah',
        ]);
    }
}
