@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Aktivitas terbaru</span>
        <h1 class="mt-1">Notifikasi</h1>
        <p>{{ auth()->user()->isAdmin() ? 'Pantau estimasi servis terbaru dari pelanggan.' : 'Lihat kabar terbaru dari estimasi servis yang Anda buat.' }}</p>
    </div>
</div>

<div class="card overflow-hidden">
    <div class="card-header d-flex align-items-center justify-content-between gap-3 px-4 py-3">
        <div>
            <h2 class="section-title">Aktivitas estimasi</h2>
            <p class="section-description">{{ $notifications->total() }} aktivitas tersimpan</p>
        </div>
        <span class="metric-icon"><i class="bi bi-bell"></i></span>
    </div>

    @if($notifications->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon"><i class="bi bi-bell-slash"></i></div>
            <h2 class="section-title mb-2">Belum ada notifikasi</h2>
            <p class="text-muted small mb-3">{{ auth()->user()->isAdmin() ? 'Aktivitas estimasi pelanggan akan muncul di sini.' : 'Setelah Anda membuat estimasi, aktivitasnya akan muncul di sini.' }}</p>
            @unless(auth()->user()->isAdmin())
            <a href="{{ route('estimasi.form') }}" class="btn btn-accent px-3">
                <i class="bi bi-calculator me-2"></i>Mulai estimasi
            </a>
            @endunless
        </div>
    @else
        <div>
            @foreach($notifications as $notification)
            <a class="notification-item" href="{{ route('riwayat.show', $notification->id) }}">
                <span class="notification-icon"><i class="bi bi-receipt-cutoff" aria-hidden="true"></i></span>
                <span class="flex-grow-1 min-w-0">
                    <span class="d-flex align-items-center justify-content-between gap-3">
                        <span class="notification-title">{{ auth()->user()->isAdmin() ? 'Estimasi baru dari ' . ($notification->user?->name ?? 'Pelanggan') : 'Hasil estimasi servis Anda sudah tersedia' }}</span>
                        <span class="notification-time">{{ $notification->created_at->diffForHumans() }}</span>
                    </span>
                    <span class="notification-copy d-block">Estimasi biaya {{ $notification->estimasi_biaya_formatted }} · Kategori {{ $notification->kategori_biaya }}</span>
                </span>
                <i class="bi bi-chevron-right text-muted" aria-hidden="true"></i>
            </a>
            @endforeach
        </div>

        @if($notifications->hasPages())
        <div class="d-flex justify-content-center py-3">{{ $notifications->links() }}</div>
        @endif
    @endif
</div>
@endsection
