@extends('layout')

@section('title', 'Edit Menteri')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="main-card card p-4">

            <h2 class="fw-bold mb-1">Edit Data Menteri</h2>
            <p class="text-muted mb-4">Perbarui informasi menteri.</p>

            <form action="{{ route('menteri.update', $menteri->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Menteri</label>
                    <input type="text" name="nama_menteri"
                           class="form-control"
                           value="{{ $menteri->nama_menteri }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kementerian</label>
                    <input type="text" name="nama_kementerian"
                           class="form-control"
                           value="{{ $menteri->nama_kementerian }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Periode</label>
                    <input type="text" name="periode"
                           class="form-control"
                           value="{{ $menteri->periode }}" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        Update Data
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