@extends('layouts.app')
@section('title', 'Daftar Peralatan')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Daftar Peralatan Laboratorium</h1>
            <p class="text-muted mb-0">Katalog alat yang dapat dipinjam oleh anggota laboratorium.</p>
        </div>
        <a href="{{ route('anggota.transaksi.create') }}" class="btn btn-primary btn-sm">+ Ajukan Peminjaman</a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped js-datatable align-middle w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Alat</th>
                            <th>Nama Alat</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Kondisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peralatan as $index => $alat)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $alat->kode_alat }}</td>
                                <td>{{ $alat->nama_alat }}</td>
                                <td>{{ $alat->kategori }}</td>
                                <td>{{ $alat->stok }}</td>
                                <td>
                                    @if ($alat->kondisi === 'baik')
                                        <span class="badge bg-success">Baik</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Rusak Ringan</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($alat->stok > 0)
                                        <a href="{{ route('anggota.transaksi.create', ['peralatan_id' => $alat->id]) }}"
                                           class="btn btn-sm btn-primary">Pinjam</a>
                                    @else
                                        <span class="text-muted small">Habis</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
