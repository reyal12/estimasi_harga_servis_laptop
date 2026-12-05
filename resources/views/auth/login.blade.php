@extends('layouts.app')

@section('title', 'Masuk – Estimasi Servis Laptop')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card auth-card">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="brand-mark mx-auto mb-3">
                            <i class="bi bi-laptop fs-4"></i>
                        </div>
                        <h1 class="h4 fw-bold mb-1" style="color:var(--primary)">Masuk ke Aplikasi</h1>
                        <p class="section-description mx-auto">Estimasi biaya servis laptop berbasis Fuzzy Mamdani</p>
                    </div>

                    <form method="POST" action="{{ route('login.store') }}">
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
                            <input type="password" id="password" name="password"
                                   class="form-control" placeholder="Masukkan password"
                                   autocomplete="current-password" required>
                        </div>
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                        </button>
                    </form>

                    <div class="text-center mt-4 small">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

