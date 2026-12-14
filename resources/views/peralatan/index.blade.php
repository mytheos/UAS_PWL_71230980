@extends('layouts.app')
@section('title', 'Kelola Peralatan')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Kelola Peralatan Laboratorium</h1>
            <p class="text-muted mb-0">Halaman khusus Admin untuk menambah, mengubah, dan menghapus peralatan.</p>
        </div>
        <a href="{{ route('peralatan.create') }}" class="btn btn-primary btn-sm">+ Tambah Peralatan</a>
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
                                <td class="text-nowrap">
                                    <a href="{{ route('peralatan.edit', $alat) }}" class="btn btn-sm btn-warning">Ubah</a>
                                    <form method="POST" action="{{ route('peralatan.destroy', $alat) }}" class="d-inline"
                                          onsubmit="return confirm('Hapus peralatan {{ $alat->nama_alat }}?')">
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
