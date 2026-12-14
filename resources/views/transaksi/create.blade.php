@extends('layouts.app')
@section('title', 'Tambah Peminjaman')
@section('content')
    @php
        $prefix = $isAdmin ? 'admin.transaksi' : 'anggota.transaksi';
        $selectedAlat = old('peralatan_id', request('peralatan_id'));
    @endphp

    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h4 mb-0">Form Peminjaman Peralatan</h1>
                <a href="{{ route($prefix.'.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route($prefix.'.store') }}">
                        @csrf

                        @if ($isAdmin)
                            <div class="mb-3">
                                <label for="user_id" class="form-label">Peminjam</label>
                                <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Peminjam --</option>
                                    @foreach ($users as $akun)
                                        <option value="{{ $akun->id }}" @selected((int) old('user_id') === $akun->id)>
                                            {{ $akun->name }} ({{ $akun->peran }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @else
                            <div class="mb-3">
                                <label class="form-label">Peminjam</label>
                                <input type="text" class="form-control" value="{{ Auth::user()->name }}" disabled>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="peralatan_id" class="form-label">Peralatan</label>
                            <select id="peralatan_id" name="peralatan_id" class="form-select @error('peralatan_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Peralatan --</option>
                                @foreach ($peralatan as $alat)
                                    <option value="{{ $alat->id }}" @selected((int) $selectedAlat === $alat->id)>
                                        {{ $alat->kode_alat }} - {{ $alat->nama_alat }} (Stok: {{ $alat->stok }})
                                    </option>
                                @endforeach
                            </select>
                            @error('peralatan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Jumlah</label>
                            <input id="jumlah" type="number" name="jumlah" min="1" value="{{ old('jumlah', 1) }}"
                                   class="form-control @error('jumlah') is-invalid @enderror" required>
                            @error('jumlah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                            <input id="tanggal_pinjam" type="date" name="tanggal_pinjam"
                                   value="{{ old('tanggal_pinjam', now()->toDateString()) }}"
                                   class="form-control @error('tanggal_pinjam') is-invalid @enderror" required>
                            @error('tanggal_pinjam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Peminjaman</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
