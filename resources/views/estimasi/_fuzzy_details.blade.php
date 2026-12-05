@php
    $detail = $estimasi->detail_fuzzy ?? [];
    $degrees = $detail['derajat_keanggotaan'] ?? [];
    $activeRules = $detail['aturan_aktif'] ?? [];
    $rulesByNumber = collect($fuzzyConfig['rules'] ?? [])->keyBy('no');
    $setLabels = [
        'frekuensi' => ['sesekali' => 'Sesekali', 'beberapa_kali' => 'Beberapa kali', 'hampir_terus_menerus' => 'Hampir terus-menerus'],
        'usia' => ['muda' => 'Muda', 'sedang' => 'Sedang', 'tua' => 'Tua'],
        'dampak' => ['masih_bisa_dipakai' => 'Masih bisa dipakai', 'sebagian_terganggu' => 'Sebagian terganggu', 'tidak_bisa_dipakai' => 'Tidak bisa dipakai'],
    ];
    $variables = [
        'frekuensi' => 'Frekuensi keluhan',
        'usia' => 'Usia laptop',
        'dampak' => 'Dampak penggunaan',
    ];
    $currentModel = isset($degrees['frekuensi']);
@endphp

<div class="card mb-4">
    <div class="card-header px-4 py-3">
        <h2 class="section-title"><i class="bi bi-diagram-3 me-2"></i>Proses perhitungan fuzzy</h2>
        <p class="section-description">Derajat keanggotaan hasil fuzzifikasi dan aturan IF–THEN yang aktif pada input ini.</p>
    </div>
    <div class="card-body p-0">
        @if($degrees && $currentModel)
            <div class="row g-3 p-3 p-md-4">
                @foreach($variables as $key => $label)
                    <div class="col-lg-4">
                        <section class="border rounded-3 p-3 h-100">
                            <h3 class="section-title mb-3">{{ $label }}</h3>
                            @foreach($setLabels[$key] as $setKey => $setLabel)
                                @php
                                    $degree = $degrees[$key][$setKey] ?? 0;
                                @endphp
                                <div class="d-flex justify-content-between align-items-center gap-2 py-2 border-top">
                                    <span class="small">{{ $setLabel }}</span>
                                    <span class="{{ $degree > 0 ? 'text-primary fw-semibold' : 'text-muted' }}">
                                        μ = {{ number_format($degree, 4) }}
                                    </span>
                                </div>
                            @endforeach
                        </section>
                    </div>
                @endforeach
            </div>
        @elseif($degrees)
            <div class="alert alert-perkiraan m-3">Rincian fuzzifikasi tersimpan menggunakan model versi sebelumnya dan tidak ditampilkan dengan label model terbaru.</div>
        @endif

        @if($activeRules && $currentModel)
            <div class="border-top px-4 py-3">
                <h3 class="section-title">Aturan yang terpicu <span class="badge rounded-pill text-bg-primary ms-1">{{ count($activeRules) }}</span></h3>
                <p class="section-description">Kekuatan aturan (α) dihitung dengan operator MIN/AND.</p>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">No.</th>
                            <th>Aturan IF–THEN</th>
                            <th class="text-center">α</th>
                            <th class="text-center pe-4">Output</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activeRules as $rule)
                            @php
                                $definition = $rulesByNumber->get($rule['no']);
                                $badgeClass = match(strtolower($rule['biaya'] ?? '')) {
                                    'murah' => 'badge-murah',
                                    'sedang' => 'badge-sedang',
                                    'mahal' => 'badge-mahal',
                                    default => 'bg-secondary',
                                };
                            @endphp
                            @if($definition)
                                <tr>
                                    <td class="ps-4 text-muted">{{ $rule['no'] }}</td>
                                    <td class="rule-description">
                                        JIKA frekuensi keluhan {{ $setLabels['frekuensi'][$definition['frekuensi']] }}
                                        DAN usia {{ $setLabels['usia'][$definition['usia']] }}
                                        DAN dampak penggunaan {{ $setLabels['dampak'][$definition['dampak']] }}
                                        MAKA biaya {{ ucfirst($definition['biaya']) }}
                                    </td>
                                    <td class="text-center fw-semibold">{{ number_format($rule['alpha'], 4) }}</td>
                                    <td class="text-center pe-4"><span class="badge {{ $badgeClass }} rounded-pill">{{ $rule['biaya'] }}</span></td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        @elseif($activeRules)
            <div class="alert alert-perkiraan m-3">Basis aturan pada estimasi ini mengikuti model versi sebelumnya.</div>
        @endif
    </div>
</div>
