@extends('layouts.app')

@section('title', 'Model Fuzzy – Panel Administrator')

@section('content')
@php
    $variableLabels = [
        'frekuensi_keluhan' => 'Frekuensi keluhan',
        'usia_laptop' => 'Usia laptop',
        'dampak_penggunaan' => 'Dampak penggunaan',
        'estimasi_biaya' => 'Estimasi biaya',
    ];
    $setLabels = [
        'frekuensi_keluhan' => [
            'sesekali' => 'Sesekali',
            'beberapa_kali' => 'Beberapa kali',
            'hampir_terus_menerus' => 'Hampir terus-menerus',
        ],
        'usia_laptop' => ['muda' => 'Muda', 'sedang' => 'Sedang', 'tua' => 'Tua'],
        'dampak_penggunaan' => [
            'masih_bisa_dipakai' => 'Masih bisa dipakai',
            'sebagian_terganggu' => 'Sebagian fungsi terganggu',
            'tidak_bisa_dipakai' => 'Tidak bisa dipakai',
        ],
        'estimasi_biaya' => ['murah' => 'Murah', 'sedang' => 'Sedang', 'mahal' => 'Mahal'],
    ];
    $colors = ['#2563eb', '#06b6d4', '#7189e8'];
@endphp

<div class="page-heading">
    <div>
        <span class="eyebrow">Dokumentasi sistem</span>
        <h1 class="mt-1">Model Fuzzy Mamdani</h1>
        <p>Parameter dan basis aturan yang digunakan untuk menghitung estimasi. Halaman ini hanya untuk ditinjau admin.</p>
    </div>
    <span class="badge rounded-pill border bg-white text-secondary px-3 py-2">Versi {{ $fuzzyConfig['versi'] }}</span>
</div>

<div class="alert alert-perkiraan rounded-3 mb-4">
    <i class="bi bi-info-circle me-2"></i>
    Pemetaan pilihan ke nilai crisp adalah parameter awal untuk demonstrasi dan perlu divalidasi teknisi/pakar. Estimasi bukan diagnosis atau harga final.
</div>

<section class="card mb-4">
    <div class="card-header px-4 py-3">
        <h2 class="section-title">Pemetaan jawaban pelanggan</h2>
        <p class="section-description">Skala internal frekuensi dan dampak adalah 0–10; nilai pilihan dipetakan seperti berikut.</p>
    </div>
    <div class="card-body">
        <div class="row g-4">
            @foreach($fuzzyConfig['customer_inputs'] as $input => $options)
                <div class="col-md-6">
                    <h3 class="small fw-bold">{{ $variableLabels[$input] }}</h3>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead><tr><th>Pilihan</th><th class="text-end">Nilai crisp</th></tr></thead>
                            <tbody>
                                @foreach($options as $option)
                                    <tr>
                                        <td>{{ $option['label'] }}</td>
                                        <td class="text-end">{{ number_format($option['crisp'], 1) }}/10</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="mb-4">
    <div class="mb-3">
        <span class="eyebrow">Fuzzifikasi</span>
        <h2 class="section-title mt-1">Variabel dan fungsi keanggotaan</h2>
        <p class="section-description">Kurva dan parameter yang digunakan sistem untuk menghitung derajat keanggotaan.</p>
    </div>
    <div class="row g-3">
        @foreach($fuzzyConfig['variables'] as $key => $variable)
            <div class="col-xl-6">
                <article class="card h-100 p-3 p-md-4">
                    <h3 class="section-title">{{ $variableLabels[$key] }}</h3>
                    <p class="section-description">
                        Rentang {{ number_format($variable['range'][0], 0, ',', '.') }}–{{ number_format($variable['range'][1], 0, ',', '.') }}
                        {{ $key === 'usia_laptop' ? 'tahun' : ($key === 'estimasi_biaya' ? 'rupiah' : 'skala') }}
                    </p>
                    <div class="model-chart-legend">
                        @foreach($variable['sets'] as $name => $set)
                            <span><i style="--legend-color:{{ $colors[$loop->index % count($colors)] }}"></i>{{ $setLabels[$key][$name] ?? ucfirst($name) }}</span>
                        @endforeach
                    </div>
                    <canvas class="model-chart" data-variable="{{ $key }}" aria-label="Kurva fungsi keanggotaan {{ $variableLabels[$key] }}"></canvas>
                    <div class="table-responsive mt-2">
                        <table class="table table-sm mb-0">
                            <thead><tr><th>Himpunan</th><th>Bentuk kurva</th><th>Parameter</th></tr></thead>
                            <tbody>
                                @foreach($variable['sets'] as $name => $set)
                                    <tr>
                                        <td>{{ $setLabels[$key][$name] ?? ucfirst($name) }}</td>
                                        <td>{{ ucfirst($set['type']) }}</td>
                                        <td class="text-nowrap">[{{ implode(', ', $set['params']) }}]</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
</section>

<section class="card">
    <div class="card-header px-4 py-3">
        <h2 class="section-title">Basis aturan IF–THEN <span class="badge rounded-pill text-bg-primary ms-1">{{ count($fuzzyConfig['rules']) }}</span></h2>
        <p class="section-description">Operator AND memakai MIN, agregasi keluaran memakai MAX, lalu nilai biaya ditentukan dengan centroid.</p>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th class="ps-4">No.</th>
                    <th>Frekuensi keluhan</th>
                    <th>Usia laptop</th>
                    <th>Dampak penggunaan</th>
                    <th class="pe-4">Maka biaya</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fuzzyConfig['rules'] as $rule)
                    <tr>
                        <td class="ps-4 text-muted">{{ $rule['no'] }}</td>
                        <td>{{ $setLabels['frekuensi_keluhan'][$rule['frekuensi']] }}</td>
                        <td>{{ $setLabels['usia_laptop'][$rule['usia']] }}</td>
                        <td>{{ $setLabels['dampak_penggunaan'][$rule['dampak']] }}</td>
                        <td class="pe-4 fw-semibold">{{ ucfirst($rule['biaya']) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('styles')
<style>
.model-chart { display:block;width:100%;height:210px;margin-top:8px; }
.model-chart-legend { display:flex;flex-wrap:wrap;gap:6px 12px;margin-top:16px;color:#526174;font-size:10px;line-height:1.4; }
.model-chart-legend span { display:inline-flex;align-items:center;gap:5px; }
.model-chart-legend i { width:9px;height:9px;flex:none;border-radius:50%;background:var(--legend-color); }
</style>
@endpush

@push('scripts')
<script>
(() => {
    const variables = @json($fuzzyConfig['variables']);
    const colors = ['#2563eb', '#06b6d4', '#7189e8'];

    function membership(value, definition) {
        const p = definition.params;
        if (definition.type === 'segitiga') {
            const [a, b, c] = p;
            if (value < a || value > c) return 0;
            if (value === b) return 1;
            return value < b ? (value - a) / (b - a) : (c - value) / (c - b);
        }
        const [a, b, c, d] = p;
        if (value < a || value > d) return 0;
        if (value >= b && value <= c) return 1;
        return value < b ? (value - a) / (b - a) : (d - value) / (d - c);
    }

    function draw(canvas) {
        const context = canvas.getContext('2d');
        const ratio = window.devicePixelRatio || 1;
        const width = Math.max(280, Math.floor(canvas.getBoundingClientRect().width));
        const height = 210;
        canvas.width = width * ratio;
        canvas.height = height * ratio;
        context.setTransform(ratio, 0, 0, ratio, 0, 0);
        context.clearRect(0, 0, width, height);

        const variable = variables[canvas.dataset.variable];
        const [minimum, maximum] = variable.range;
        const left = 42, right = width - 12, top = 14, bottom = height - 34;
        const x = value => left + ((value - minimum) / (maximum - minimum)) * (right - left);
        const y = value => bottom - value * (bottom - top);

        context.font = '11px Inter, sans-serif';
        context.strokeStyle = '#e2e8f0';
        context.fillStyle = '#657487';
        [0, 0.5, 1].forEach(tick => {
            context.beginPath();
            context.moveTo(left, y(tick));
            context.lineTo(right, y(tick));
            context.stroke();
            context.fillText(tick.toFixed(1), 8, y(tick) + 4);
        });
        context.fillText(String(minimum), left, height - 10);
        context.fillText(String(maximum), right - 28, height - 10);

        Object.values(variable.sets).forEach((definition, index) => {
            context.beginPath();
            for (let point = 0; point <= 120; point++) {
                const value = minimum + ((maximum - minimum) * point / 120);
                const px = x(value), py = y(membership(value, definition));
                if (point === 0) context.moveTo(px, py);
                else context.lineTo(px, py);
            }
            context.strokeStyle = colors[index];
            context.lineWidth = 2;
            context.stroke();
        });
    }

    const charts = document.querySelectorAll('.model-chart');
    charts.forEach(draw);
    window.addEventListener('resize', () => charts.forEach(draw));
})();
</script>
@endpush
