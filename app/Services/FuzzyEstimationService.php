<?php

namespace App\Services;

use RuntimeException;

class FuzzyEstimationService
{
    /**
     * Run fuzzification, Mamdani MIN-MAX inference, and discrete centroid defuzzification.
     *
     * @return array{
     *     estimasi_biaya: int,
     *     kategori_biaya: string,
     *     versi_fuzzy: string,
     *     derajat_keanggotaan: array<string, array<string, float>>,
     *     aturan_aktif: array<int, array{no: int, alpha: float, biaya: string}>
     * }
     */
    public function estimate(float $frekuensi, float $usia, float $dampak): array
    {
        $config = $this->configuration();
        $variables = $config['variables'];
        $membership = [
            'frekuensi' => $this->fuzzify($frekuensi, $variables['frekuensi_keluhan']['sets']),
            'usia' => $this->fuzzify($usia, $variables['usia_laptop']['sets']),
            'dampak' => $this->fuzzify($dampak, $variables['dampak_penggunaan']['sets']),
        ];

        $derajatKeanggotaan = [];
        foreach ($membership as $variable => $sets) {
            $derajatKeanggotaan[$variable] = array_map(
                static fn (float $degree): float => round($degree, 4),
                $sets
            );
        }

        $range = $config['output_range'];
        $outputSets = $variables['estimasi_biaya']['sets'];
        $steps = (int) round(($range['max'] - $range['min']) / $range['step']);
        $aggregated = array_fill_keys(array_keys($outputSets), array_fill(0, $steps + 1, 0.0));
        $aturanAktif = [];

        foreach ($config['rules'] as $rule) {
            $alpha = min(
                $membership['frekuensi'][$rule['frekuensi']],
                $membership['usia'][$rule['usia']],
                $membership['dampak'][$rule['dampak']]
            );

            if ($alpha <= 0.0) {
                continue;
            }

            $outputKey = $rule['biaya'];
            for ($index = 0; $index <= $steps; $index++) {
                $z = $range['min'] + ($index * $range['step']);
                $clipped = min($alpha, $this->membership($z, $outputSets[$outputKey]));
                $aggregated[$outputKey][$index] = max($aggregated[$outputKey][$index], $clipped);
            }

            $aturanAktif[] = [
                'no' => $rule['no'],
                'alpha' => round($alpha, 4),
                'biaya' => ucfirst($outputKey),
            ];
        }

        $sumMembership = 0.0;
        $weightedSum = 0.0;
        for ($index = 0; $index <= $steps; $index++) {
            $degree = 0.0;
            foreach ($aggregated as $values) {
                $degree = max($degree, $values[$index]);
            }
            $z = $range['min'] + ($index * $range['step']);
            $sumMembership += $degree;
            $weightedSum += $degree * $z;
        }

        if ($sumMembership === 0.0) {
            throw new RuntimeException('Tidak ada aturan fuzzy yang aktif untuk input ini.');
        }

        $crispValue = $weightedSum / $sumMembership;
        $estimate = (int) (round($crispValue / 1000, 0, PHP_ROUND_HALF_EVEN) * 1000);
        $outputIndex = max(0, min($steps, (int) round(($estimate - $range['min']) / $range['step'])));
        $degreeAtEstimate = [];
        foreach ($aggregated as $name => $values) {
            $degreeAtEstimate[$name] = $values[$outputIndex];
        }

        $maximumDegree = max($degreeAtEstimate);
        $category = 'mahal';
        foreach (['mahal', 'sedang', 'murah'] as $priority) {
            if ($degreeAtEstimate[$priority] === $maximumDegree) {
                $category = $priority;
                break;
            }
        }

        return [
            'estimasi_biaya' => $estimate,
            'kategori_biaya' => ucfirst($category),
            'versi_fuzzy' => $config['versi'],
            'derajat_keanggotaan' => $derajatKeanggotaan,
            'aturan_aktif' => $aturanAktif,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function configuration(): array
    {
        $contents = file_get_contents(config_path('fuzzy_params.json'));
        if ($contents === false) {
            throw new RuntimeException('Konfigurasi fuzzy tidak dapat dibaca.');
        }

        return json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
    }

    /**
     * @param array<string, array{type: string, params: array<int, float|int>}> $sets
     * @return array<string, float>
     */
    private function fuzzify(float $value, array $sets): array
    {
        $degrees = [];
        foreach ($sets as $name => $definition) {
            $degrees[$name] = $this->membership($value, $definition);
        }

        return $degrees;
    }

    /**
     * @param array{type: string, params: array<int, float|int>} $definition
     */
    private function membership(float $value, array $definition): float
    {
        $parameters = $definition['params'];

        if ($definition['type'] === 'segitiga') {
            [$a, $b, $c] = $parameters;
            if ($value < $a || $value > $c) {
                return 0.0;
            }
            if ($value === (float) $b) {
                return 1.0;
            }
            if ($value < $b) {
                return ($value - $a) / ($b - $a);
            }

            return ($c - $value) / ($c - $b);
        }

        if ($definition['type'] !== 'trapesium') {
            throw new RuntimeException("Bentuk fungsi keanggotaan tidak dikenal: {$definition['type']}");
        }

        [$a, $b, $c, $d] = $parameters;
        if ($value < $a || $value > $d) {
            return 0.0;
        }
        if ($value >= $b && $value <= $c) {
            return 1.0;
        }
        if ($value < $b) {
            return ($value - $a) / ($b - $a);
        }

        return ($d - $value) / ($d - $c);
    }
}
