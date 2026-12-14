@extends('layouts.app')
@section('title', $isAdmin ? 'Kelola Peminjaman' : 'Peminjaman Saya')
@section('content')
    @php
        $prefix = $isAdmin ? 'admin.transaksi' : 'anggota.transaksi';
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h3 mb-1">{{ $isAdmin ? 'Kelola Semua Peminjaman' : 'Peminjaman Saya' }}</h1>
            <p class="text-muted mb-0">
                {{ $isAdmin ? 'Admin dapat melihat dan mengelola transaksi semua pengguna.' : 'Menampilkan transaksi peminjaman milik Anda sendiri.' }}
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('laporan.pdf') }}" target="_blank" class="btn btn-outline-secondary btn-sm">Cetak PDF</a>
            <a href="{{ route($prefix.'.create') }}" class="btn btn-primary btn-sm">+ Pinjam Peralatan</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped js-datatable align-middle w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Peminjam</th>
                            <th>Kode Alat</th>
                            <th>Nama Alat</th>
                            <th>Jumlah</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaksi as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->user->name ?? '-' }}</td>
                                <td>{{ $item->peralatan->kode_alat ?? '-' }}</td>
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
                                <td class="text-nowrap">
                                    @if ($item->status === 'dipinjam')
                                        <form method="POST" action="{{ route($prefix.'.kembalikan', $item) }}" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success">Kembalikan</button>
                                        </form>
                                    @endif
                                    <a href="{{ route($prefix.'.edit', $item) }}" class="btn btn-sm btn-warning">Ubah</a>
                                    <form method="POST" action="{{ route($prefix.'.destroy', $item) }}" class="d-inline"
                                          onsubmit="return confirm('Hapus transaksi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
