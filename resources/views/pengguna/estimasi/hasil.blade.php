@extends('layouts.app')

@section('title', 'Hasil Estimasi – Servis Laptop')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-10 col-xxl-9">

        @php
            $kategori = strtolower($estimasi->kategori_biaya);
            $badgeClass = match($kategori) {
                'murah' => 'badge-murah',
                'sedang' => 'badge-sedang',
                'mahal' => 'badge-mahal',
                default => 'bg-secondary',
            };
            $textClass = match($kategori) {
                'murah' => 'text-murah',
                'sedang' => 'text-sedang',
                'mahal' => 'text-mahal',
                default => 'text-secondary',
            };
            $iconClass = match($kategori) {
                'murah' => 'bi-emoji-smile-fill',
                'sedang' => 'bi-emoji-neutral-fill',
                'mahal' => 'bi-emoji-frown-fill',
                default => 'bi-question',
            };
            $inputPelanggan = $estimasi->detail_fuzzy['input_pelanggan'] ?? [];
        @endphp

        <div class="page-heading">
            <div>
                <span class="eyebrow">Analisis selesai</span>
                <h1 class="mt-1">Hasil estimasi servis</h1>
                <p>Berikut ringkasan biaya dan visualisasi proses perhitungan Fuzzy Mamdani.</p>
            </div>
            <a href="{{ route('riwayat.index') }}" class="btn btn-outline-primary px-3 py-2">
                <i class="bi bi-clock-history me-1"></i>Riwayat
            </a>
        </div>

        <div class="card mb-4 overflow-hidden">
            <div class="card-body text-center p-4 p-md-5">
                <div class="eyebrow mb-2">Perkiraan biaya perbaikan</div>
                <div class="result-price {{ $textClass }}">
                    {{ $estimasi->estimasi_biaya_formatted }}
                </div>
                <div class="mt-3">
                    <span class="badge {{ $badgeClass }} fs-6 px-4 py-2 rounded-pill">
                        <i class="bi {{ $iconClass }} me-2"></i>{{ $estimasi->kategori_biaya }}
                    </span>
                </div>
                <div class="alert alert-perkiraan mt-4 mx-auto text-start" style="max-width:480px">
                    <i class="bi bi-info-circle me-2"></i>
                    Hasil ini adalah <strong>perkiraan awal</strong> berdasarkan data yang dimasukkan, bukan harga final bengkel.
                </div>
            </div>
        </div>

        @include('shared.fuzzy.charts')
        @include('shared.fuzzy.details')

        <!-- Data Input -->
        <div class="card mb-4">
            <div class="card-header py-3 px-4">
                <h2 class="section-title"><i class="bi bi-clipboard-data me-2"></i>Data yang dianalisis</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                <table class="table mb-0">
                    <tbody>
                        <tr>
                            <td class="ps-4 text-muted" width="50%">Frekuensi Keluhan</td>
                            <td class="fw-semibold">
                                @if(isset($inputPelanggan['frekuensi_keluhan']))
                                    {{ $inputPelanggan['frekuensi_keluhan']['label'] }}
                                    <span class="text-muted fw-normal">(nilai crisp {{ number_format($inputPelanggan['frekuensi_keluhan']['crisp'], 1) }}/10)</span>
                                @else
                                    Skor model lama: {{ number_format($estimasi->tingkat_kerusakan, 1) }}/100
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-4 text-muted">Usia Laptop</td>
                            <td class="fw-semibold">{{ number_format($estimasi->usia_laptop, 1) }} tahun</td>
                        </tr>
                        <tr>
                            <td class="ps-4 text-muted">Dampak Penggunaan</td>
                            <td class="fw-semibold">
                                @if(isset($inputPelanggan['dampak_penggunaan']))
                                    {{ $inputPelanggan['dampak_penggunaan']['label'] }}
                                    <span class="text-muted fw-normal">(nilai crisp {{ number_format($inputPelanggan['dampak_penggunaan']['crisp'], 1) }}/10)</span>
                                @else
                                    Skor model lama: {{ number_format($estimasi->kesulitan_perbaikan, 1) }}/10
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="ps-4 text-muted">Dihitung pada</td>
                            <td class="fw-semibold">{{ $estimasi->created_at->format('d M Y, H:i') }} WIB</td>
                        </tr>
                        <tr>
                            <td class="ps-4 text-muted">Versi Parameter Fuzzy</td>
                            <td class="fw-semibold">v{{ $estimasi->versi_fuzzy }}</td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('riwayat.show', $estimasi->id) }}" class="btn btn-outline-primary">
                <i class="bi bi-search me-2"></i>Lihat Detail Fuzzy
            </a>
            @unless(auth()->user()->isAdmin())
            <a href="{{ route('estimasi.form') }}" class="btn btn-primary">
                <i class="bi bi-arrow-repeat me-2"></i>Estimasi Lagi
            </a>
            @endunless
            <a href="{{ route('riwayat.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-clock-history me-2"></i>Riwayat
            </a>
        </div>

    </div>
</div>
@endsection
