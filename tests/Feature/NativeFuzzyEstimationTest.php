<?php

namespace Tests\Feature;

use App\Models\EstimasiServis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NativeFuzzyEstimationTest extends TestCase
{
    use RefreshDatabase;

    public function test_estimation_form_uses_customer_friendly_choices_and_supports_fractional_age(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('estimasi.form'))
            ->assertOk()
            ->assertSee('Seberapa sering keluhan muncul?')
            ->assertSee('Laptop masih bisa dipakai')
            ->assertSee('Sebagian fungsi terganggu')
            ->assertSee('Laptop tidak bisa dipakai')
            ->assertSee('disabled hidden', false)
            ->assertDontSee('Perkiraan Tingkat Kerusakan')
            ->assertDontSee('Perkiraan Kesulitan Perbaikan')
            ->assertSee('0,5 tahun = 6 bulan')
            ->assertSee('id="usia_laptop" name="usia_laptop" min="0" max="10" step="0.01"', false);
    }

    public function test_estimation_is_calculated_and_result_page_shows_native_charts(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->followingRedirects()
            ->post(route('estimasi.store'), [
                'frekuensi_keluhan' => 'sesekali',
                'usia_laptop' => 3,
                'dampak_penggunaan' => 'masih_bisa_dipakai',
            ]);

        $response->assertOk()
            ->assertSee('Visualisasi fungsi keanggotaan')
            ->assertSee('Proses perhitungan fuzzy')
            ->assertSee('Aturan yang terpicu')
            ->assertSee('Frekuensi Keluhan')
            ->assertSee('Dampak Penggunaan')
            ->assertSee('Sesekali')
            ->assertSee('nilai crisp 2.0/10')
            ->assertSee('MAKA biaya Murah')
            ->assertSee('frekuensi_keluhan')
            ->assertSee('Rp349.000');

        $this->assertDatabaseHas('estimasi_servis', [
            'user_id' => $user->id,
            'tingkat_kerusakan' => 2,
            'kesulitan_perbaikan' => 2,
            'estimasi_biaya' => 349000,
            'kategori_biaya' => 'Murah',
        ]);
        $this->assertSame(1, EstimasiServis::where('user_id', $user->id)->count());
    }

    public function test_dropdown_answers_are_mapped_to_manual_validation_crisp_values(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->followingRedirects()
            ->post(route('estimasi.store'), [
                'frekuensi_keluhan' => 'beberapa_kali_sehari',
                'usia_laptop' => 5,
                'dampak_penggunaan' => 'fungsi_terganggu',
            ])
            ->assertOk()
            ->assertSee('Rp1.025.000')
            ->assertSee('Beberapa kali sehari')
            ->assertSee('Sebagian fungsi terganggu');

        $this->assertDatabaseHas('estimasi_servis', [
            'user_id' => $user->id,
            'tingkat_kerusakan' => 5,
            'usia_laptop' => 5,
            'kesulitan_perbaikan' => 5,
            'estimasi_biaya' => 1025000,
            'versi_fuzzy' => '2.0',
        ]);

        $this->followingRedirects()->post(route('estimasi.store'), [
            'frekuensi_keluhan' => 'hampir_terus_menerus',
            'usia_laptop' => 10,
            'dampak_penggunaan' => 'tidak_bisa_dipakai',
        ])->assertOk()
            ->assertSee('Rp1.729.000')
            ->assertSee('Hampir terus-menerus')
            ->assertSee('Laptop tidak bisa dipakai');

        $this->assertDatabaseHas('estimasi_servis', [
            'user_id' => $user->id,
            'tingkat_kerusakan' => 8,
            'usia_laptop' => 10,
            'kesulitan_perbaikan' => 8,
            'estimasi_biaya' => 1729000,
            'versi_fuzzy' => '2.0',
        ]);
    }

    public function test_invalid_customer_dropdown_answers_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('estimasi.form'))
            ->post(route('estimasi.store'), [
                'frekuensi_keluhan' => 'rusak_parah',
                'usia_laptop' => 5,
                'dampak_penggunaan' => 'sulit_diperbaiki',
            ])
            ->assertSessionHasErrors(['frekuensi_keluhan', 'dampak_penggunaan']);

        $this->assertSame(0, EstimasiServis::count());
    }
}
