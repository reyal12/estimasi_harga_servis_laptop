<?php

namespace Tests\Feature;

use App\Models\EstimasiServis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class RiwayatDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_detail_page_shows_an_icon_only_back_link_next_to_the_heading(): void
    {
        $user = User::factory()->create();
        $estimasi = EstimasiServis::create([
            'user_id' => $user->id,
            'session_token' => (string) Str::uuid(),
            'tingkat_kerusakan' => 2,
            'usia_laptop' => 3,
            'kesulitan_perbaikan' => 2,
            'estimasi_biaya' => 349000,
            'kategori_biaya' => 'Murah',
        ]);

        $this->actingAs($user)
            ->get(route('riwayat.show', $estimasi->id))
            ->assertOk()
            ->assertSee('Rincian hasil fuzzy')
            ->assertSee('Detail estimasi servis')
            ->assertSee('aria-label="Kembali ke riwayat"', false)
            ->assertSee('bi-chevron-left', false)
            ->assertDontSee('Kembali ke Riwayat');
    }
}
