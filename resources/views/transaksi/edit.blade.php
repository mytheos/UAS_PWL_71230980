@extends('layouts.app')
@section('title', 'Ubah Peminjaman')
@section('content')
    @php
        $prefix = $isAdmin ? 'admin.transaksi' : 'anggota.transaksi';
    @endphp

    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h4 mb-0">Ubah Transaksi Peminjaman</h1>
                <a href="{{ route($prefix.'.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route($prefix.'.update', $transaksi) }}">
                        @csrf
                        @method('PUT')

                        @if ($isAdmin)
                            <div class="mb-3">
                                <label for="user_id" class="form-label">Peminjam</label>
                                <select id="user_id" name="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                                    @foreach ($users as $akun)
                                        <option value="{{ $akun->id }}" @selected((int) old('user_id', $transaksi->user_id) === $akun->id)>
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
                                <input type="text" class="form-control" value="{{ $transaksi->user->name ?? Auth::user()->name }}" disabled>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="peralatan_id" class="form-label">Peralatan</label>
                            <select id="peralatan_id" name="peralatan_id" class="form-select @error('peralatan_id') is-invalid @enderror" required>
                                @foreach ($peralatan as $alat)
                                    <option value="{{ $alat->id }}" @selected((int) old('peralatan_id', $transaksi->peralatan_id) === $alat->id)>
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
                            <input id="jumlah" type="number" name="jumlah" min="1"
                                   value="{{ old('jumlah', $transaksi->jumlah) }}"
                                   class="form-control @error('jumlah') is-invalid @enderror" required>
                            @error('jumlah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                            <input id="tanggal_pinjam" type="date" name="tanggal_pinjam"
                                   value="{{ old('tanggal_pinjam', optional($transaksi->tanggal_pinjam)->format('Y-m-d')) }}"
                                   class="form-control @error('tanggal_pinjam') is-invalid @enderror" required>
                            @error('tanggal_pinjam')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_kembali" class="form-label">Tanggal Kembali</label>
                            <input id="tanggal_kembali" type="date" name="tanggal_kembali"
                                   value="{{ old('tanggal_kembali', optional($transaksi->tanggal_kembali)->format('Y-m-d')) }}"
                                   class="form-control @error('tanggal_kembali') is-invalid @enderror">
                            @error('tanggal_kembali')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="dipinjam" @selected(old('status', $transaksi->status) === 'dipinjam')>Dipinjam</option>
                                <option value="dikembalikan" @selected(old('status', $transaksi->status) === 'dikembalikan')>Dikembalikan</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
