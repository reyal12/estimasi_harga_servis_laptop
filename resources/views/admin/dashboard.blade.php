@extends('layouts.app')

@section('title', 'Dashboard Administrator')

@section('content')
<section class="hero-panel admin-hero-panel mb-4">
    <div>
        <span class="eyebrow">Ringkasan sistem</span>
        <h1 class="mt-1">Dashboard administrator</h1>
        <p>Ringkasan pelanggan, estimasi, dan aktivitas terbaru pada sistem.</p>
        <a href="{{ route('admin.model') }}" class="btn btn-accent admin-model-cta">
            <i class="bi bi-diagram-3 me-2"></i>Tinjau model fuzzy
        </a>
    </div>
    <div class="hero-visual" aria-hidden="true">
        <img class="hero-laptop-image" src="{{ asset('images/hero-laptop.svg') }}" alt="">
    </div>
</section>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card stat-card stat-card-compact">
            <div class="stat-icon"><i class="bi bi-people"></i></div>
            <div class="stat-value">{{ $stats['pelanggan'] }}</div>
            <div class="stat-label">Total pelanggan</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card stat-card-compact">
            <div class="stat-icon"><i class="bi bi-receipt"></i></div>
            <div class="stat-value">{{ $stats['estimasi'] }}</div>
            <div class="stat-label">Total estimasi</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card stat-card-compact">
            <div class="stat-icon"><i class="bi bi-tools"></i></div>
            <div class="stat-value">{{ $stats['mahal'] }}</div>
            <div class="stat-label">Estimasi kategori mahal</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h2 class="section-title"><i class="bi bi-clock-history me-2"></i>Estimasi terbaru</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Pelanggan</th>
                            <th>Biaya</th>
                            <th>Kategori</th>
                            <th class="pe-3">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayatTerbaru as $item)
                        <tr>
                            <td class="ps-3">{{ $item->user?->name ?? 'Pengguna lama' }}</td>
                            <td class="fw-semibold">{{ $item->estimasi_biaya_formatted }}</td>
                            <td>{{ $item->kategori_biaya }}</td>
                            <td class="pe-3 small">{{ $item->created_at->diffForHumans() }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada estimasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header bg-white py-3">
                <h2 class="section-title"><i class="bi bi-people me-2"></i>Daftar akun</h2>
            </div>
            <div class="list-group list-group-flush">
                @foreach($users as $user)
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold">{{ $user->name }}</div>
                        <div class="small text-muted">{{ $user->email }}</div>
                    </div>
                    <span class="badge {{ $user->isAdmin() ? 'text-bg-dark' : 'text-bg-primary' }}">
                        {{ $user->isAdmin() ? 'Admin' : 'Pelanggan' }}
                    </span>
                </div>
                @endforeach
            </div>
            @if($users->hasPages())
            <div class="card-body">{{ $users->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
