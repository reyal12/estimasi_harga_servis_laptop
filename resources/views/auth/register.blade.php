@extends('layouts.app')

@section('title', 'Daftar – Estimasi Servis Laptop')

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

    <section class="auth-form-panel auth-register-panel" aria-labelledby="registerTitle">
        <div class="auth-form-heading">
            <span class="eyebrow">Pelanggan baru</span>
            <h2 id="registerTitle">Daftar</h2>
            <p>Buat akun untuk menyimpan dan melihat riwayat estimasi.</p>
        </div>

        <form class="auth-register-form" method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">Nama lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror"
                       autocomplete="name" required autofocus>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       autocomplete="email" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <div class="password-input-wrap">
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           autocomplete="new-password" required>
                    <button type="button" class="password-toggle" data-password-toggle
                            aria-controls="password" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-4">
                <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi password</label>
                <div class="password-input-wrap">
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-control" autocomplete="new-password" required>
                    <button type="button" class="password-toggle" data-password-toggle
                            aria-controls="password_confirmation" aria-label="Tampilkan kata sandi" aria-pressed="false">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary auth-submit w-100 fw-semibold">
                <i class="bi bi-person-check me-2"></i>Daftar
            </button>
        </form>

        <div class="auth-register-footer text-center mt-4 small">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Masuk</a>
        </div>
    </section>
</div>
@endsection
