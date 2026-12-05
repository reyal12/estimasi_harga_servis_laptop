@extends('layouts.app')

@section('title', 'Dashboard – Estimasi Servis Laptop')

@section('content')
<div class="dashboard-page">
    <section class="hero-panel mb-4">
        <div>
            <span class="eyebrow">Analisis servis berbasis Fuzzy Mamdani</span>
            <h1>Ketahui perkiraan biaya servis sebelum ke bengkel.</h1>
            <p>Pilih frekuensi keluhan, usia laptop, dan dampaknya untuk melihat perkiraan biaya serta proses fuzzy yang digunakan.</p>
            @if($user->isAdmin())
                <span class="badge rounded-pill text-bg-dark mb-3">Anda masuk sebagai administrator</span>
            @endif
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('estimasi.form') }}" class="btn btn-accent px-4 py-2">
                    <i class="bi bi-calculator me-2"></i>Mulai estimasi
                </a>
                <a href="{{ route('riwayat.index') }}" class="btn btn-outline-primary px-4 py-2">
                    <i class="bi bi-clock-history me-2"></i>Lihat riwayat
                </a>
            </div>
        </div>
        <div class="hero-visual" aria-hidden="true">
            <img class="hero-laptop-image" src="{{ asset('images/hero-laptop.svg') }}" alt="">
        </div>
    </section>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="card stat-card">
                <div class="stat-icon"><i class="bi bi-receipt"></i></div>
                <div class="stat-value">{{ $jumlahEstimasi }}</div>
                <div class="stat-label">{{ $user->isAdmin() ? 'Total estimasi dalam sistem' : 'Estimasi yang pernah Anda buat' }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card stat-card">
                <div class="stat-icon"><i class="bi bi-sliders"></i></div>
                <div class="stat-value">3</div>
                <div class="stat-label">Variabel kondisi laptop dianalisis</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="card stat-card">
                <div class="stat-icon"><i class="bi bi-diagram-3"></i></div>
                <div class="stat-value">27</div>
                <div class="stat-label">Aturan fuzzy pada basis pengetahuan</div>
            </div>
        </div>
    </div>

    <section class="mb-4">
        <div class="d-flex align-items-end justify-content-between gap-3 mb-3">
            <div>
                <span class="eyebrow">Alur penggunaan</span>
                <h2 class="section-title mt-1">Tiga langkah menuju estimasi</h2>
            </div>
            <span class="text-muted small d-none d-sm-inline">Cepat, jelas, dan transparan</span>
        </div>
        <div class="row g-3">
            <div class="col-md-4">
                <article class="step-card">
                    <span class="step-number">01</span>
                    <h3>Isi kondisi laptop</h3>
                    <p>Pilih seberapa sering keluhan muncul, usia laptop, dan dampaknya pada penggunaan.</p>
                </article>
            </div>
            <div class="col-md-4">
                <article class="step-card">
                    <span class="step-number">02</span>
                    <h3>Sistem memproses data</h3>
                    <p>Laravel menjalankan fuzzifikasi, evaluasi aturan, agregasi, hingga defuzzifikasi.</p>
                </article>
            </div>
            <div class="col-md-4">
                <article class="step-card">
                    <span class="step-number">03</span>
                    <h3>Tinjau hasilnya</h3>
                    <p>Tinjau biaya, grafik keanggotaan, aturan aktif, dan riwayat estimasi.</p>
                </article>
            </div>
        </div>
    </section>

    <div class="alert alert-perkiraan rounded-3 mb-0">
        <i class="bi bi-info-circle me-2"></i>
        Estimasi merupakan gambaran awal berdasarkan data yang dimasukkan dan bukan harga final bengkel.
    </div>
</div>
@endsection
