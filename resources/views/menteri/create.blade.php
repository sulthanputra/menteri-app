@extends('layout')

@section('title', 'Tambah Menteri')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="main-card card p-4">

            <h2 class="fw-bold mb-1">Tambah Menteri</h2>
            <p class="text-muted mb-4">Masukkan informasi menteri baru.</p>

            <form action="{{ route('menteri.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Menteri</label>
                    <input type="text" name="nama_menteri"
                           class="form-control" placeholder="Masukkan nama menteri"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kementerian</label>
                    <input type="text" name="nama_kementerian"
                           class="form-control" placeholder="Masukkan nama kementerian"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Periode</label>
                    <input type="text" name="periode"
                           class="form-control" placeholder="Contoh: 2024-2029"
                           required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        Simpan Data
                    </button>

                    <a href="{{ route('menteri.index') }}"
                       class="btn btn-outline-secondary">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection