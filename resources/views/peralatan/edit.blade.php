@extends('layouts.app')
@section('title', 'Ubah Peralatan')
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h4 mb-0">Ubah Peralatan</h1>
                <a href="{{ route('peralatan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('peralatan.update', $peralatan) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="kode_alat" class="form-label">Kode Alat</label>
                            <input id="kode_alat" type="text" name="kode_alat" value="{{ old('kode_alat', $peralatan->kode_alat) }}"
                                   class="form-control @error('kode_alat') is-invalid @enderror" required>
                            @error('kode_alat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nama_alat" class="form-label">Nama Alat</label>
                            <input id="nama_alat" type="text" name="nama_alat" value="{{ old('nama_alat', $peralatan->nama_alat) }}"
                                   class="form-control @error('nama_alat') is-invalid @enderror" required>
                            @error('nama_alat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori</label>
                            <input id="kategori" type="text" name="kategori" value="{{ old('kategori', $peralatan->kategori) }}"
                                   class="form-control @error('kategori') is-invalid @enderror" required>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="stok" class="form-label">Stok</label>
                            <input id="stok" type="number" name="stok" min="0" value="{{ old('stok', $peralatan->stok) }}"
                                   class="form-control @error('stok') is-invalid @enderror" required>
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kondisi" class="form-label">Kondisi</label>
                            <select id="kondisi" name="kondisi" class="form-select @error('kondisi') is-invalid @enderror" required>
                                <option value="baik" @selected(old('kondisi', $peralatan->kondisi) === 'baik')>Baik</option>
                                <option value="rusak_ringan" @selected(old('kondisi', $peralatan->kondisi) === 'rusak_ringan')>Rusak Ringan</option>
                            </select>
                            @error('kondisi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Perbarui</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
