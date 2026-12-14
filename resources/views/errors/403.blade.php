@extends('layouts.app')
@section('title', '403 Akses Ditolak')
@section('content')
    <div class="row justify-content-center mt-4">
        <div class="col-md-6">
            <div class="card border-danger">
                <div class="card-body text-center p-4">
                    <h1 class="h3 text-danger mb-2">403 - Akses Ditolak</h1>
                    <p class="text-muted mb-3">
                        {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman ini.' }}
                    </p>
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
    </div>
@endsection
