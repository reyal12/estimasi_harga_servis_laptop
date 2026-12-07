@extends('layouts.app')

@section('title', 'Form Estimasi – Servis Laptop')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Analisis kondisi perangkat</span>
        <h1 class="mt-1">Buat estimasi servis</h1>
        <p>Ceritakan kondisi yang Anda alami. Anda tidak perlu menilai tingkat kerusakan atau kesulitan servis.</p>
    </div>
    <span class="badge rounded-pill border bg-white text-secondary px-3 py-2"><i class="bi bi-clock me-1"></i>± 1 menit</span>
</div>

<div class="row g-4 align-items-start">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header px-4 py-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="metric-icon"><i class="bi bi-clipboard2-pulse"></i></span>
                    <div>
                        <h2 class="section-title">Data kondisi laptop</h2>
                        <p class="section-description">Pilih frekuensi keluhan dan dampaknya; sistem memetakan jawaban menjadi nilai fuzzy.</p>
                    </div>
                </div>
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger rounded-3">
                        <i class="bi bi-exclamation-triangle me-2"></i>Periksa kembali nilai yang ditandai sebelum melanjutkan.
                    </div>
                @endif

                <form method="POST" action="{{ route('estimasi.store') }}" id="estimasiForm" class="estimation-form" novalidate>
                    @csrf
                    <div class="mb-4">
                        <label for="frekuensi_keluhan" class="form-label fw-semibold">
                            <i class="bi bi-arrow-repeat me-1 text-primary"></i>Seberapa sering keluhan muncul? <span class="text-danger">*</span>
                        </label>
                        <select id="frekuensi_keluhan" name="frekuensi_keluhan"
                                class="form-select @error('frekuensi_keluhan') is-invalid @enderror" required>
                            <option value="">Pilih frekuensi keluhan</option>
                            @foreach($customerInputs['frekuensi_keluhan'] as $value => $option)
                                <option value="{{ $value }}" @selected(old('frekuensi_keluhan') === $value)>{{ $option['label'] }}</option>
                            @endforeach
                        </select>
                        @error('frekuensi_keluhan')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        <div class="input-hint">Pilih berdasarkan yang Anda alami: sesekali, beberapa kali sehari, atau hampir terus-menerus.</div>
                    </div>

                    <div class="mb-4">
                        <label for="usia_laptop" class="form-label fw-semibold">
                            <i class="bi bi-calendar3 me-1 text-primary"></i>Usia Laptop <span class="text-danger">*</span>
                        </label>
                        <div class="row g-3 align-items-center">
                            <div class="col">
                                <input type="range" class="form-range range-slider"
                                       id="slider_usia" min="0" max="10" step="0.01"
                                       value="{{ old('usia_laptop', 0) }}"
                                       oninput="syncInput('usia_laptop', this.value)"
                                       aria-label="Pilih usia laptop dari 0 sampai 10 tahun">
                            </div>
                            <div class="col-auto">
                                <div class="input-group number-input-group">
                                    <button type="button" class="number-step-button" data-number-step="-1" data-increment="0.1" data-target="usia_laptop" aria-label="Kurangi usia laptop">
                                        <i class="bi bi-dash-lg"></i>
                                    </button>
                                    <input type="number" class="form-control number-step-input @error('usia_laptop') is-invalid @enderror"
                                           id="usia_laptop" name="usia_laptop" min="0" max="10" step="0.01"
                                           value="{{ old('usia_laptop', 0) }}"
                                           oninput="syncSlider('slider_usia', this.value)">
                                    <button type="button" class="number-step-button" data-number-step="1" data-increment="0.1" data-target="usia_laptop" aria-label="Tambah usia laptop">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                    <span class="input-group-text">tahun</span>
                                </div>
                            </div>
                        </div>
                        @error('usia_laptop')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        <div class="input-hint">Usia boleh berupa pecahan tahun, misalnya 0,5 tahun = 6 bulan. Perangkat berusia lebih dari 10 tahun dapat diisi 10 tahun.</div>
                    </div>

                    <div class="mb-4">
                        <label for="dampak_penggunaan" class="form-label fw-semibold">
                            <i class="bi bi-laptop me-1 text-primary"></i>Bagaimana dampaknya pada penggunaan laptop? <span class="text-danger">*</span>
                        </label>
                        <select id="dampak_penggunaan" name="dampak_penggunaan"
                                class="form-select @error('dampak_penggunaan') is-invalid @enderror" required>
                            <option value="" disabled hidden @selected(! old('dampak_penggunaan'))>Pilih dampak pada penggunaan</option>
                            @foreach($customerInputs['dampak_penggunaan'] as $value => $option)
                                <option value="{{ $value }}" @selected(old('dampak_penggunaan') === $value)>{{ $option['label'] }}</option>
                            @endforeach
                        </select>
                        @error('dampak_penggunaan')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        <div class="input-hint">Jawab berdasarkan fungsi laptop yang masih bisa digunakan. Anda tidak perlu mendiagnosis kerusakan atau tingkat kesulitan servis.</div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 pt-3 border-top">
                        <span class="text-muted small"><i class="bi bi-shield-check me-1"></i>Riwayat hanya dapat dilihat oleh akun Anda.</span>
                        <button type="submit" class="btn btn-accent px-4 py-2" id="btnHitung">
                            <span id="btnText"><i class="bi bi-calculator me-2"></i>Hitung estimasi</span>
                            <span id="btnLoading" class="d-none"><span class="spinner-border spinner-border-sm me-2"></span>Menghitung…</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <aside class="col-xl-4">
        <div class="card p-4 mb-3">
            <span class="eyebrow">Apa yang akan terjadi?</span>
            <h2 class="section-title mt-2 mb-3">Alur perhitungan</h2>
            <div class="d-flex gap-3 mb-3">
                <span class="step-number flex-shrink-0">1</span>
                <div><div class="fw-semibold small">Pemetaan & fuzzifikasi</div><div class="text-muted small">Pilihan frekuensi dan dampak dipetakan ke nilai crisp, lalu dihitung derajat keanggotaannya.</div></div>
            </div>
            <div class="d-flex gap-3 mb-3">
                <span class="step-number flex-shrink-0">2</span>
                <div><div class="fw-semibold small">Inferensi & agregasi</div><div class="text-muted small">Aturan aktif dihitung dengan MIN dan digabungkan dengan MAX.</div></div>
            </div>
            <div class="d-flex gap-3">
                <span class="step-number flex-shrink-0">3</span>
                <div><div class="fw-semibold small">Defuzzifikasi</div><div class="text-muted small">Centroid menghasilkan nilai biaya crisp.</div></div>
            </div>
        </div>
        <div class="alert alert-perkiraan rounded-3 mb-0 small">
            <i class="bi bi-info-circle me-1"></i>Hasil adalah estimasi awal. Harga akhir dapat berubah setelah pemeriksaan teknisi.
        </div>
    </aside>
</div>
@endsection

@push('scripts')
<script>
function syncInput(inputId, value) {
    document.getElementById(inputId).value = value;
}
function syncSlider(sliderId, value) {
    const v = parseFloat(value);
    const slider = document.getElementById(sliderId);
    if (Number.isFinite(v)) {
        slider.value = Math.max(Number(slider.min), Math.min(Number(slider.max), v));
    }
}

document.querySelectorAll('[data-number-step]').forEach(button => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.target);
        const step = Number(button.dataset.increment || input.step);
        const parsedValue = Number(input.value);
        const current = Number.isFinite(parsedValue) ? parsedValue : Number(input.min);
        const next = Math.max(
            Number(input.min),
            Math.min(Number(input.max), current + Number(button.dataset.numberStep) * step)
        );
        const precision = (input.step.split('.')[1] || '').length;

        input.value = String(Number(next.toFixed(precision)));
        input.dispatchEvent(new Event('input', { bubbles: true }));
        input.focus();
    });
});
document.getElementById('estimasiForm').addEventListener('submit', function() {
    const btn = document.getElementById('btnHitung');
    btn.disabled = true;
    document.getElementById('btnText').classList.add('d-none');
    document.getElementById('btnLoading').classList.remove('d-none');
});
</script>
@endpush
