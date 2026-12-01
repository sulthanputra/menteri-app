@extends('layout')

@section('title', 'Data Menteri')

@section('content')

<div class="main-card card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Data Menteri</h2>
            <p class="text-muted mb-0">Kelola data menteri dan kementerian.</p>
        </div>

        <a href="{{ route('menteri.create') }}" class="btn btn-primary px-4">
            + Tambah Menteri
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Menteri</th>
                    <th>Kementerian</th>
                    <th>Periode</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($menteris as $key => $menteri)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td class="fw-semibold">{{ $menteri->nama_menteri }}</td>
                        <td>{{ $menteri->nama_kementerian }}</td>
                        <td>
                            <span class="badge bg-secondary">
                                {{ $menteri->periode }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('menteri.edit', $menteri->id) }}"
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('menteri.destroy', $menteri->id) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="text-muted">
                                <h5>Belum ada data Menteri</h5>
                                <p>Silakan tambahkan data Menteri terlebih dahulu.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection