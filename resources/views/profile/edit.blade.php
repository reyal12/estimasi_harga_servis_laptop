@extends('layouts.app')

@section('title', 'Profil Akun – Estimasi Servis Laptop')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Pengaturan akun</span>
        <h1 class="mt-1">Profil saya</h1>
        <p>Perbarui identitas akun dan kata sandi yang digunakan untuk masuk.</p>
    </div>
</div>

<div class="row g-4 align-items-start">
    <div class="col-lg-4">
        <div class="card p-4 text-center">
            <div class="mx-auto mb-3 topbar-avatar" style="width:68px;height:68px;border-radius:20px;font-size:30px">
                <i class="bi bi-person-fill"></i>
            </div>
            <h2 class="section-title">{{ $user->name }}</h2>
            <p class="text-muted small mb-3">{{ $user->email }}</p>
            <span class="badge rounded-pill text-bg-primary align-self-center px-3 py-2">
                <i class="bi bi-shield-check me-1"></i>{{ $user->isAdmin() ? 'Administrator' : 'Pengguna' }}
            </span>
            <hr class="my-4">
            <div class="d-flex justify-content-between small">
                <span class="text-muted">Bergabung sejak</span>
                <span class="fw-semibold">{{ $user->created_at->format('d M Y') }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header px-4 py-3">
                <h2 class="section-title"><i class="bi bi-person-vcard me-2"></i>Informasi akun</h2>
                <p class="section-description">Nama dan email tampil pada akun Anda.</p>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                               class="form-control @error('name') is-invalid @enderror" autocomplete="name" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                               class="form-control @error('email') is-invalid @enderror" autocomplete="email" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check2 me-1"></i>Simpan perubahan
                    </button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header px-4 py-3">
                <h2 class="section-title"><i class="bi bi-key me-2"></i>Ubah kata sandi</h2>
                <p class="section-description">Masukkan kata sandi saat ini untuk mengatur kata sandi baru.</p>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold">Kata sandi saat ini</label>
                        <input type="password" id="current_password" name="current_password"
                               class="form-control @error('current_password') is-invalid @enderror"
                               autocomplete="current-password" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Kata sandi baru</label>
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   autocomplete="new-password" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi kata sandi</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control" autocomplete="new-password" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-outline-primary px-4">
                        <i class="bi bi-arrow-repeat me-1"></i>Perbarui kata sandi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
