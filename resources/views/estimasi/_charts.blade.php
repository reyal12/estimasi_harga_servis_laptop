<div class="card mb-4">
    <div class="card-header px-4 py-3">
        <h2 class="section-title"><i class="bi bi-graph-up me-2"></i>Visualisasi fungsi keanggotaan</h2>
        <p class="section-description">Titik penanda menunjukkan input Anda. Grafik biaya menampilkan agregasi Mamdani.</p>
    </div>
    @if(isset($estimasi->detail_fuzzy['input_pelanggan']))
    <div class="card-body">
        <div class="row g-4">
            <div class="col-lg-6">
                <h6 class="small fw-semibold">Frekuensi Keluhan</h6>
                <div class="chart-legend" aria-label="Legenda frekuensi keluhan">
                    <span><i style="--legend-color:#2563eb"></i>Sesekali</span>
                    <span><i style="--legend-color:#06b6d4"></i>Beberapa kali</span>
                    <span><i style="--legend-color:#7189e8"></i>Hampir terus-menerus</span>
                </div>
                <canvas class="fuzzy-chart" data-chart="frekuensi_keluhan" data-value="{{ $estimasi->tingkat_kerusakan }}" aria-label="Grafik keanggotaan frekuensi keluhan"></canvas>
                <p class="chart-input-note">Nilai crisp terpetakan: {{ number_format($estimasi->tingkat_kerusakan, 1) }}/10</p>
            </div>
            <div class="col-lg-6">
                <h6 class="small fw-semibold">Usia Laptop</h6>
                <div class="chart-legend" aria-label="Legenda usia laptop">
                    <span><i style="--legend-color:#2563eb"></i>Muda</span>
                    <span><i style="--legend-color:#06b6d4"></i>Sedang</span>
                    <span><i style="--legend-color:#7189e8"></i>Tua</span>
                </div>
                <canvas class="fuzzy-chart" data-chart="usia_laptop" data-value="{{ $estimasi->usia_laptop }}" aria-label="Grafik keanggotaan usia laptop"></canvas>
                <p class="chart-input-note">Input usia: {{ number_format($estimasi->usia_laptop, 1) }} tahun</p>
            </div>
            <div class="col-lg-6">
                <h6 class="small fw-semibold">Dampak Penggunaan</h6>
                <div class="chart-legend" aria-label="Legenda dampak penggunaan">
                    <span><i style="--legend-color:#2563eb"></i>Masih bisa dipakai</span>
                    <span><i style="--legend-color:#06b6d4"></i>Sebagian terganggu</span>
                    <span><i style="--legend-color:#7189e8"></i>Tidak bisa dipakai</span>
                </div>
                <canvas class="fuzzy-chart" data-chart="dampak_penggunaan" data-value="{{ $estimasi->kesulitan_perbaikan }}" aria-label="Grafik keanggotaan dampak penggunaan"></canvas>
                <p class="chart-input-note">Nilai crisp terpetakan: {{ number_format($estimasi->kesulitan_perbaikan, 1) }}/10</p>
            </div>
            <div class="col-lg-6">
                <h6 class="small fw-semibold">Agregasi Output Biaya dan Defuzzifikasi</h6>
                <div class="chart-legend" aria-label="Legenda kategori biaya">
                    <span><i style="--legend-color:#2563eb"></i>Murah</span>
                    <span><i style="--legend-color:#06b6d4"></i>Sedang</span>
                    <span><i style="--legend-color:#7189e8"></i>Mahal</span>
                    <span><i class="chart-legend-result"></i>Agregasi</span>
                </div>
                <canvas class="fuzzy-chart" data-chart="estimasi_biaya" data-value="{{ $estimasi->estimasi_biaya }}" aria-label="Grafik agregasi estimasi biaya"></canvas>
                <p class="chart-input-note">Hasil centroid: {{ $estimasi->estimasi_biaya_formatted }}</p>
            </div>
        </div>
        @else
        <div class="card-body">
            <div class="alert alert-perkiraan mb-0">Grafik pada estimasi tersimpan versi lama tidak ditampilkan dengan parameter model terbaru.</div>
        </div>
        @endif
    </div>
</div>

@push('styles')
<style>
.fuzzy-chart { display:block;width:100%;height:230px; }
.chart-legend { display:flex;flex-wrap:wrap;gap:6px 12px;min-height:27px;margin:0 0 4px;color:#526174;font-size:10px;line-height:1.4; }
.chart-legend span { display:inline-flex;align-items:center;gap:5px; }
.chart-legend i { display:inline-block;width:9px;height:9px;flex:none;border-radius:50%;background:var(--legend-color); }
.chart-legend .chart-legend-result { width:14px;height:0;border-top:2px solid #17365d;border-radius:0;background:transparent; }
.chart-input-note { margin:0;color:#718096;font-size:10px;line-height:1.5; }
</style>
@endpush

@push('scripts')
<script>
(() => {
    const config = @json($fuzzyConfig);
    const rules = @json($estimasi->detail_fuzzy['aturan_aktif'] ?? []);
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

    function drawChart(canvas) {
        const context = canvas.getContext('2d');
        const ratio = window.devicePixelRatio || 1;
        const width = Math.max(280, Math.floor(canvas.getBoundingClientRect().width));
        const height = 230;
        canvas.width = width * ratio;
        canvas.height = height * ratio;
        context.setTransform(ratio, 0, 0, ratio, 0, 0);
        context.clearRect(0, 0, width, height);

        const key = canvas.dataset.chart;
        const variable = config.variables[key];
        const [minimum, maximum] = variable.range;
        const left = 42, right = width - 12, top = 14, bottom = height - 34;
        const x = value => left + ((value - minimum) / (maximum - minimum)) * (right - left);
        const y = value => bottom - value * (bottom - top);

        context.font = '11px Inter, sans-serif';
        context.strokeStyle = '#dce3ea';
        context.fillStyle = '#657487';
        context.lineWidth = 1;
        [0, 0.5, 1].forEach(tick => {
            context.beginPath();
            context.moveTo(left, y(tick));
            context.lineTo(right, y(tick));
            context.stroke();
            context.fillText(tick.toFixed(1), 8, y(tick) + 4);
        });
        context.fillText(String(minimum), left - 2, height - 10);
        context.fillText(String(maximum), right - 28, height - 10);

        const setEntries = Object.entries(variable.sets);
        if (key === 'estimasi_biaya') {
            const strengths = Object.fromEntries(setEntries.map(([name]) => [name, 0]));
            rules.forEach(rule => {
                const category = String(rule.biaya).toLowerCase();
                if (Object.hasOwn(strengths, category)) {
                    strengths[category] = Math.max(strengths[category], Number(rule.alpha));
                }
            });
            const count = 180;
            let aggregate = [];
            setEntries.forEach(([name, definition], setIndex) => {
                const points = [];
                for (let i = 0; i <= count; i++) {
                    const value = minimum + ((maximum - minimum) * i / count);
                    points.push([x(value), y(Math.min(strengths[name], membership(value, definition)))]);
                }
                aggregate = aggregate.length === 0
                    ? points
                    : aggregate.map((point, index) => [point[0], Math.min(point[1], points[index][1])]);
                context.beginPath();
                points.forEach(([px, py], index) => index ? context.lineTo(px, py) : context.moveTo(px, py));
                context.strokeStyle = colors[setIndex];
                context.lineWidth = 1.5;
                context.stroke();
            });
            context.beginPath();
            aggregate.forEach(([px, py], index) => index ? context.lineTo(px, py) : context.moveTo(px, py));
            context.strokeStyle = '#17365D';
            context.lineWidth = 2.5;
            context.stroke();
            const estimateX = x(Number(canvas.dataset.value));
            context.setLineDash([4, 4]);
            context.beginPath();
            context.moveTo(estimateX, top);
            context.lineTo(estimateX, bottom);
            context.strokeStyle = '#17365D';
            context.stroke();
            context.setLineDash([]);
            return;
        }

        const value = Number(canvas.dataset.value);
        setEntries.forEach(([, definition], setIndex) => {
            const points = [];
            for (let i = 0; i <= 100; i++) {
                const crisp = minimum + ((maximum - minimum) * i / 100);
                points.push([x(crisp), y(membership(crisp, definition))]);
            }
            context.beginPath();
            points.forEach(([px, py], index) => index ? context.lineTo(px, py) : context.moveTo(px, py));
            context.strokeStyle = colors[setIndex];
            context.lineWidth = 2;
            context.stroke();
            const degree = membership(value, definition);
            context.beginPath();
            context.arc(x(value), y(degree), 4, 0, Math.PI * 2);
            context.fill();
        });
        context.setLineDash([4, 4]);
        context.beginPath();
        context.moveTo(x(value), top);
        context.lineTo(x(value), bottom);
        context.strokeStyle = '#17365D';
        context.stroke();
        context.setLineDash([]);
    }

    document.querySelectorAll('.fuzzy-chart').forEach(drawChart);
    window.addEventListener('resize', () => document.querySelectorAll('.fuzzy-chart').forEach(drawChart));
})();
</script>
@endpush
