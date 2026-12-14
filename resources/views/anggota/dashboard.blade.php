@extends('layouts.app')
@section('title', 'Dashboard Anggota')
@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Dashboard Anggota</h1>
            <p class="text-muted mb-0">Halo, {{ $user->name }}. Lihat stok alat dan kelola peminjaman Anda sendiri.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('anggota.transaksi.create') }}" class="btn btn-primary btn-sm">+ Pinjam Alat</a>
            <a href="{{ route('laporan.pdf') }}" target="_blank" class="btn btn-outline-secondary btn-sm">Cetak Laporan Saya</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted small">Peralatan Tersedia</div>
                    <div class="fs-3 fw-bold">{{ $totalPeralatan }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted small">Sedang Saya Pinjam</div>
                    <div class="fs-3 fw-bold">{{ $pinjamanAktif }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted small">Sudah Dikembalikan</div>
                    <div class="fs-3 fw-bold">{{ $pinjamanSelesai }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center bg-white">
            <span class="fw-semibold">Riwayat Peminjaman Saya</span>
            <a href="{{ route('anggota.transaksi.index') }}" class="btn btn-link btn-sm p-0">Lihat Semua</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Peralatan</th>
                            <th>Jumlah</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayatTerbaru as $item)
                            <tr>
                                <td>{{ $item->peralatan->nama_alat ?? '-' }}</td>
                                <td>{{ $item->jumlah }}</td>
                                <td>{{ optional($item->tanggal_pinjam)->format('d/m/Y') }}</td>
                                <td>{{ $item->tanggal_kembali ? $item->tanggal_kembali->format('d/m/Y') : '-' }}</td>
                                <td>
                                    @if ($item->status === 'dipinjam')
                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                    @else
                                        <span class="badge bg-success">Dikembalikan</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada peminjaman.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
