@extends('layouts.app')

@section('title', 'Detail Estimasi – Servis Laptop')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-11">

        @php
            $kategori  = strtolower($estimasi->kategori_biaya);
            $badgeClass = match($kategori) { 'murah'=>'badge-murah','sedang'=>'badge-sedang','mahal'=>'badge-mahal',default=>'bg-secondary' };
            $textClass  = match($kategori) { 'murah'=>'text-murah','sedang'=>'text-sedang','mahal'=>'text-mahal',default=>'text-secondary' };
        @endphp

        <div class="page-heading">
            <div>
                <span class="eyebrow">Rincian hasil fuzzy</span>
                <h1 class="mt-1">Detail estimasi servis</h1>
                <p>Lihat nilai input, derajat keanggotaan, aturan aktif, dan grafik agregasi hasil.</p>
            </div>
            <a href="{{ route('riwayat.index') }}" class="btn btn-outline-primary px-3 py-2">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>

        <div class="card mb-4">
            <div class="card-header py-3 px-4">
                <h2 class="section-title"><i class="bi bi-cpu me-2"></i>Ringkasan hasil perhitungan</h2>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    @php($inputPelanggan = $estimasi->detail_fuzzy['input_pelanggan'] ?? [])
                    <div class="col-md-6 text-center border-end">
                        <div class="result-price {{ $textClass }}" style="font-size:clamp(34px,4vw,46px)">
                            {{ $estimasi->estimasi_biaya_formatted }}
                        </div>
                        <span class="badge {{ $badgeClass }} fs-6 px-3 py-1 rounded-pill mt-1">
                            {{ $estimasi->kategori_biaya }}
                        </span>
                    </div>
                    <div class="col-md-6 ps-4 mt-3 mt-md-0">
                        <table class="table table-borderless table-sm mb-0">
                            <tr>
                                <td class="text-muted">Frekuensi keluhan</td>
                                <td class="fw-semibold">{{ $inputPelanggan['frekuensi_keluhan']['label'] ?? 'Skor model lama: '.number_format($estimasi->tingkat_kerusakan, 1).'/100' }}</td>
                            </tr>
                            <tr><td class="text-muted">Usia</td><td class="fw-semibold">{{ number_format($estimasi->usia_laptop,1) }} tahun</td></tr>
                            <tr>
                                <td class="text-muted">Dampak penggunaan</td>
                                <td class="fw-semibold">{{ $inputPelanggan['dampak_penggunaan']['label'] ?? 'Skor model lama: '.number_format($estimasi->kesulitan_perbaikan, 1).'/10' }}</td>
                            </tr>
                            <tr><td class="text-muted">Tanggal</td><td class="fw-semibold small">{{ $estimasi->created_at->format('d M Y, H:i') }}</td></tr>
                            <tr><td class="text-muted">Versi Fuzzy</td><td class="fw-semibold">v{{ $estimasi->versi_fuzzy }}</td></tr>
                        </table>
                    </div>
                </div>

                <div class="alert alert-perkiraan mt-3 mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Hasil ini merupakan <strong>perkiraan</strong> berdasarkan data yang dimasukkan dan
                    <strong>bukan harga pasti</strong> dari tempat servis.
                </div>
            </div>
        </div>

        @include('shared.fuzzy.charts')
        @include('shared.fuzzy.details')

        <!-- Tombol -->
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('riwayat.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Riwayat
            </a>
            @unless(auth()->user()->isAdmin())
            <a href="{{ route('estimasi.form') }}" class="btn btn-primary">
                <i class="bi bi-calculator me-2"></i>Estimasi Baru
            </a>
            @endunless
        </div>

    </div>
</div>
@endsection
