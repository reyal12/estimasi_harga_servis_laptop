@extends('layouts.app')

@section('title', 'Masuk – Estimasi Servis Laptop')

@section('content')
<div class="auth-split-layout">
    <section class="auth-hero" aria-label="Informasi aplikasi estimasi servis laptop">
        <a class="auth-inline-brand" href="{{ route('login') }}">
            <img src="{{ asset('images/logo-icon.svg') }}" alt="">
            <span><strong>Servis Laptop</strong><small>Estimasi cerdas</small></span>
        </a>
        <div class="auth-hero-copy">
            <span class="auth-hero-kicker">SISTEM PENDUKUNG KEPUTUSAN</span>
            <h1>Estimasi servis laptop lebih mudah.</h1>
        </div>
        <div class="auth-hero-footer">
            <span>Praktis</span><span>Transparan</span><span>Fuzzy Mamdani</span>
        </div>
    </section>

    <section class="auth-form-panel" aria-labelledby="loginTitle">
        <div class="auth-form-heading">
            <span class="eyebrow">Selamat datang kembali</span>
            <h2 id="loginTitle">Masuk</h2>
            <p>Masukkan email dan kata sandi untuk melanjutkan.</p>
        </div>

        <form class="auth-login-form" method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="nama@email.com" autocomplete="email" required autofocus>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <div class="password-input-wrap">
                    <input type="password" id="password" name="password"
                           class="form-control" placeholder="Masukkan password"
                           autocomplete="current-password" required>
                    <button type="button" class="password-toggle" data-password-toggle
                            aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button type="submit" class="btn btn-primary auth-submit w-100 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
            </button>
        </form>

        <div class="text-center mt-4 small">
            Belum punya akun?
            <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar sekarang</a>
        </div>
    </div>
</div>
@endsection

