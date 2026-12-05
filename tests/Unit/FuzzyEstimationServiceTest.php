<?php

namespace Tests\Unit;

use App\Services\FuzzyEstimationService;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FuzzyEstimationServiceTest extends TestCase
{
    #[DataProvider('representativeInputs')]
    public function test_it_matches_reference_fuzzy_scenarios(
        float $frequency,
        float $age,
        float $impact,
        int $expectedPrice,
        string $expectedCategory
    ): void {
        $result = app(FuzzyEstimationService::class)->estimate($frequency, $age, $impact);

        $this->assertLessThanOrEqual(1000, abs($result['estimasi_biaya'] - $expectedPrice));
        $this->assertSame($expectedCategory, $result['kategori_biaya']);
        $this->assertNotEmpty($result['aturan_aktif']);
    }

    public static function representativeInputs(): array
    {
        return [
            'low and transitioning' => [2, 3, 5, 711000, 'Sedang'],
            'mixed medium and high' => [5, 6, 8, 1701000, 'Mahal'],
            'high frequency and impact' => [8, 9, 8, 1729000, 'Mahal'],
        ];
    }

    #[DataProvider('tenScenarios')]
    public function test_ten_scenarios_cover_low_normal_transition_and_high_inputs(
        float $frequency,
        float $age,
        float $impact,
        int $expectedPrice,
        string $expectedCategory
    ): void {
        $result = app(FuzzyEstimationService::class)->estimate($frequency, $age, $impact);

        $this->assertSame($expectedPrice, $result['estimasi_biaya']);
        $this->assertSame($expectedCategory, $result['kategori_biaya']);
        $this->assertNotEmpty($result['aturan_aktif']);
        foreach ($result['derajat_keanggotaan'] as $sets) {
            foreach ($sets as $degree) {
                $this->assertGreaterThanOrEqual(0, $degree);
                $this->assertLessThanOrEqual(1, $degree);
            }
        }
    }

    public static function tenScenarios(): array
    {
        return [
            'extreme low' => [2, 0, 2, 321000, 'Murah'],
            'low boundary' => [2, 1, 2, 321000, 'Murah'],
            'lower transition' => [2, 4, 5, 899000, 'Sedang'],
            'normal center' => [5, 5, 5, 1025000, 'Sedang'],
            'upper transition' => [8, 6, 5, 1701000, 'Mahal'],
            'low-frequency unavailable' => [2, 5, 8, 1025000, 'Sedang'],
            'medium frequency unavailable' => [5, 6, 8, 1701000, 'Mahal'],
            'high boundary' => [8, 8, 8, 1729000, 'Mahal'],
            'high typical scenario' => [8, 9, 8, 1729000, 'Mahal'],
            'extreme high' => [8, 10, 8, 1729000, 'Mahal'],
        ];
    }

    public function test_manual_validation_at_medium_peak_has_less_than_one_percent_error(): void
    {
        $result = app(FuzzyEstimationService::class)->estimate(5, 5, 5);
        $manualCentroid = (300000 + 1025000 + 1750000) / 3;
        $errorPercent = abs($result['estimasi_biaya'] - $manualCentroid) / $manualCentroid * 100;

        $this->assertSame(1025000, $result['estimasi_biaya']);
        $this->assertSame('Sedang', $result['kategori_biaya']);
        $this->assertSame([14], array_column($result['aturan_aktif'], 'no'));
        $this->assertLessThan(1, $errorPercent);
    }

    public function test_manual_validation_at_high_peak_has_less_than_one_percent_error(): void
    {
        $result = app(FuzzyEstimationService::class)->estimate(8, 10, 8);
        $triangleArea = (1750000 - 1250000) / 2;
        $triangleCentroid = 1250000 + (2 / 3 * (1750000 - 1250000));
        $rectangleArea = 2000000 - 1750000;
        $rectangleCentroid = (1750000 + 2000000) / 2;
        $manualCentroid = (
            $triangleArea * $triangleCentroid
            + $rectangleArea * $rectangleCentroid
        ) / ($triangleArea + $rectangleArea);
        $errorPercent = abs($result['estimasi_biaya'] - $manualCentroid) / $manualCentroid * 100;

        $this->assertSame(1729000, $result['estimasi_biaya']);
        $this->assertSame('Mahal', $result['kategori_biaya']);
        $this->assertSame([27], array_column($result['aturan_aktif'], 'no'));
        $this->assertLessThan(1, $errorPercent);
    }

    public function test_boundary_inputs_activate_shoulder_sets_and_return_a_valid_estimate(): void
    {
        $service = app(FuzzyEstimationService::class);
        $low = $service->estimate(0, 0, 0);
        $high = $service->estimate(8, 10, 8);

        $this->assertSame(1.0, $low['derajat_keanggotaan']['frekuensi']['sesekali']);
        $this->assertSame(1.0, $low['derajat_keanggotaan']['usia']['muda']);
        $this->assertSame(1.0, $low['derajat_keanggotaan']['dampak']['masih_bisa_dipakai']);
        $this->assertSame(1.0, $high['derajat_keanggotaan']['frekuensi']['hampir_terus_menerus']);
        $this->assertSame(1.0, $high['derajat_keanggotaan']['usia']['tua']);
        $this->assertSame(1.0, $high['derajat_keanggotaan']['dampak']['tidak_bisa_dipakai']);
        $this->assertNotEmpty($low['aturan_aktif']);
        $this->assertNotEmpty($high['aturan_aktif']);
    }
}
