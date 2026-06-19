@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>
        <i class="bi bi-book"></i>
        Daftar Buku
    </h1>
    <div class="d-flex gap-2">
        {{-- Tugas 3: Export CSV --}}
        <a href="{{ route('buku.export') }}" class="btn btn-success">
            <i class="bi bi-download"></i> Export CSV
        </a>
        <a href="{{ route('buku.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Buku
        </a>
    </div>
</div>

{{-- Alert --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Statistik --}}
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Buku</h6>
                        <h2 class="mb-0">{{ $totalBuku }}</h2>
                    </div>
                    <i class="bi bi-book-fill text-primary" style="font-size: 3rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Buku Tersedia</h6>
                        <h2 class="mb-0">{{ $bukuTersedia }}</h2>
                    </div>
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Buku Habis</h6>
                        <h2 class="mb-0">{{ $bukuHabis }}</h2>
                    </div>
                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 3rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tugas 2: Bulk Delete Form --}}
<form id="bulk-delete-form" action="{{ route('buku.bulk-delete') }}" method="POST"
      onsubmit="return confirm('Yakin ingin menghapus buku yang dipilih?')">
    @csrf

    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center py-2">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="select-all">
                <label class="form-check-label fw-semibold" for="select-all">
                    Pilih Semua
                </label>
            </div>
            <button type="submit" class="btn btn-sm btn-danger" id="bulk-delete-btn" disabled>
                <i class="bi bi-trash"></i> Hapus yang Dipilih
            </button>
        </div>
    </div>

    {{-- Daftar Buku --}}
    @forelse ($bukus as $buku)
        <div class="card mb-3">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-1 text-center">
                        <input type="checkbox" name="buku_ids[]" value="{{ $buku->id }}"
                               class="form-check-input buku-checkbox" style="width:1.3em;height:1.3em;">
                    </div>
                    <div class="col-md-1 text-center">
                        <i class="bi bi-book text-primary" style="font-size: 3rem;"></i>
                        <div class="mt-2">
                            <span class="badge bg-{{ optional($buku->kategori)->warna ?? 'secondary' }}">
                                {{ optional($buku->kategori)->nama_kategori ?? '-' }}
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h5 class="card-title mb-1">
                            <a href="{{ route('buku.show', $buku->id) }}" class="text-decoration-none">
                                {{ $buku->judul }}
                            </a>
                        </h5>
                        <p class="card-text text-muted mb-1 small">
                            <code>{{ $buku->kode_buku }}</code> |
                            <i class="bi bi-person"></i> {{ $buku->pengarang }} |
                            <i class="bi bi-calendar"></i> {{ $buku->tahun_terbit }}
                        </p>
                    </div>

                    <div class="col-md-4 text-end">
                        <h5 class="text-primary mb-2">{{ $buku->harga_format }}</h5>
                        <div class="mb-2">{!! $buku->status_stok_badge !!}</div>
                        <div class="btn-group-vertical d-grid gap-2">
                            <a href="{{ route('buku.show', $buku->id) }}" class="btn btn-sm btn-info text-white">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            <a href="{{ route('buku.edit', $buku->id) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Tidak ada data buku
        </div>
    @endforelse
</form>
@endsection

@push('scripts')
<script>
    const selectAll      = document.getElementById('select-all');
    const checkboxes     = document.querySelectorAll('.buku-checkbox');
    const bulkDeleteBtn  = document.getElementById('bulk-delete-btn');

    function toggleBulkButton() {
        const anyChecked = Array.from(checkboxes).some(cb => cb.checked);
        bulkDeleteBtn.disabled = !anyChecked;
    }

    selectAll.addEventListener('change', function () {
        checkboxes.forEach(cb => cb.checked = this.checked);
        toggleBulkButton();
    });

    checkboxes.forEach(cb => cb.addEventListener('change', toggleBulkButton));
</script>
@endpush
