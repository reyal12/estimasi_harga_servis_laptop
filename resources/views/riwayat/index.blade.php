@extends('layouts.app')

@section('title', 'Riwayat Estimasi')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">Catatan perhitungan</span>
        <h1 class="mt-1">Riwayat estimasi</h1>
        <p>Lihat kembali hasil estimasi yang pernah dibuat dan detail perhitungan fuzzy-nya.</p>
    </div>
    @unless(auth()->user()->isAdmin())
    <a href="{{ route('estimasi.form') }}" class="btn btn-accent px-3 py-2">
        <i class="bi bi-plus-lg me-1"></i>Estimasi baru
    </a>
    @endunless
</div>

<div class="card overflow-hidden">
    <div class="card-header d-flex align-items-center justify-content-between gap-3 px-4 py-3">
        <div>
            <h2 class="section-title">Semua estimasi</h2>
            <p class="section-description">{{ $riwayat->total() }} catatan tersimpan</p>
        </div>
        <span class="metric-icon"><i class="bi bi-archive"></i></span>
    </div>
    <div class="card-body p-0">
        @if($riwayat->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon"><i class="bi bi-inbox"></i></div>
                <h2 class="section-title mb-2">Belum ada riwayat</h2>
                <p class="text-muted small mb-3">{{ auth()->user()->isAdmin() ? 'Data estimasi pelanggan akan muncul di halaman ini.' : 'Estimasi yang Anda buat akan tersimpan di halaman ini.' }}</p>
                @unless(auth()->user()->isAdmin())
                <a href="{{ route('estimasi.form') }}" class="btn btn-accent px-3">
                    <i class="bi bi-calculator me-2"></i>Mulai estimasi pertama
                </a>
                @endunless
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">#</th>
                            @if(auth()->user()->isAdmin())<th>Pelanggan</th>@endif
                            <th>Tanggal</th>
                            <th class="text-center">Frekuensi Keluhan</th>
                            <th class="text-center">Usia</th>
                            <th class="text-center">Dampak Penggunaan</th>
                            <th>Estimasi Biaya</th>
                            <th class="text-center">Kategori</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($riwayat as $i => $item)
                            @php
                                $kat = strtolower($item->kategori_biaya);
                                $bc  = match($kat) { 'murah'=>'badge-murah','sedang'=>'badge-sedang','mahal'=>'badge-mahal',default=>'bg-secondary' };
                                $inputPelanggan = $item->detail_fuzzy['input_pelanggan'] ?? [];
                            @endphp
                            <tr>
                                <td class="ps-4 text-muted">{{ $riwayat->firstItem() + $i }}</td>
                                @if(auth()->user()->isAdmin())<td>{{ $item->user?->name ?? 'Pelanggan lama' }}</td>@endif
                                <td class="text-nowrap">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-center">{{ $inputPelanggan['frekuensi_keluhan']['label'] ?? 'Skor lama' }}</td>
                                <td class="text-center">{{ number_format($item->usia_laptop, 1) }} thn</td>
                                <td class="text-center">{{ $inputPelanggan['dampak_penggunaan']['label'] ?? 'Skor lama' }}</td>
                                <td class="fw-semibold text-nowrap">{{ $item->estimasi_biaya_formatted }}</td>
                                <td class="text-center"><span class="badge {{ $bc }} rounded-pill px-3">{{ $item->kategori_biaya }}</span></td>
                                <td class="text-center pe-4 text-nowrap">
                                    <a href="{{ route('riwayat.show', $item->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Detail" aria-label="Detail estimasi">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @unless(auth()->user()->isAdmin())
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus"
                                            data-bs-toggle="modal" data-bs-target="#modalHapus"
                                            data-id="{{ $item->id }}" data-biaya="{{ $item->estimasi_biaya_formatted }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                    @endunless
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($riwayat->hasPages())
                <div class="d-flex justify-content-center py-3">{{ $riwayat->links() }}</div>
            @endif
        @endif
    </div>
</div>

@unless(auth()->user()->isAdmin())
<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title"><i class="bi bi-trash text-danger me-2"></i>Hapus Estimasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus estimasi <strong id="modalBiaya"></strong>?
                Tindakan ini tidak dapat dibatalkan.
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="formHapus" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endunless
@endsection

@unless(auth()->user()->isAdmin())
@push('scripts')
<script>
document.getElementById('modalHapus').addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    const id    = btn.getAttribute('data-id');
    const biaya = btn.getAttribute('data-biaya');
    document.getElementById('modalBiaya').textContent = biaya;
    document.getElementById('formHapus').action = '{{ url('/riwayat') }}/' + id;
});
</script>
@endpush
@endunless
