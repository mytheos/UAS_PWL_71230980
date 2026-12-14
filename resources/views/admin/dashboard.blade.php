@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Dashboard Admin</h1>
            <p class="text-muted mb-0">Kelola data peralatan, seluruh transaksi peminjaman, dan laporan PDF.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('peralatan.create') }}" class="btn btn-primary btn-sm">+ Tambah Peralatan</a>
            <a href="{{ route('laporan.pdf') }}" target="_blank" class="btn btn-outline-secondary btn-sm">Cetak Laporan PDF</a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted small">Jenis Peralatan</div>
                    <div class="fs-3 fw-bold">{{ $totalPeralatan }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted small">Total Stok</div>
                    <div class="fs-3 fw-bold">{{ $totalStok }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted small">Sedang Dipinjam</div>
                    <div class="fs-3 fw-bold">{{ $sedangDipinjam }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="text-muted small">Total Pengguna</div>
                    <div class="fs-3 fw-bold">{{ $totalPengguna }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center bg-white">
            <span class="fw-semibold">Transaksi Peminjaman Terbaru</span>
            <a href="{{ route('admin.transaksi.index') }}" class="btn btn-link btn-sm p-0">Lihat Semua</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Peminjam</th>
                            <th>Peralatan</th>
                            <th>Jumlah</th>
                            <th>Tanggal Pinjam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksiTerbaru as $item)
                            <tr>
                                <td>{{ $item->user->name ?? '-' }}</td>
                                <td>{{ $item->peralatan->nama_alat ?? '-' }}</td>
                                <td>{{ $item->jumlah }}</td>
                                <td>{{ optional($item->tanggal_pinjam)->format('d/m/Y') }}</td>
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
                                <td colspan="5" class="text-center text-muted">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
