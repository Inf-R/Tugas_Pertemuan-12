@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<div class="mb-4">
    <h1 class="fw-bold"><i class="bi bi-plus-circle text-primary me-2"></i>Tambah Buku</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('buku.index') }}">Buku</a></li>
            <li class="breadcrumb-item active">Tambah Buku</li>
        </ol>
    </nav>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-primary text-white fw-semibold">
        <i class="bi bi-book me-2"></i>Form Tambah Buku
    </div>
    <div class="card-body p-4">
        <form action="{{ route('buku.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                {{-- Kode Buku --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Kode Buku <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="kode_buku"
                           class="form-control @error('kode_buku') is-invalid @enderror"
                           value="{{ old('kode_buku') }}"
                           placeholder="Contoh: BK-PROG-001">
                    <div class="form-text text-muted">Format: BK-[KATEGORI]-[3 digit angka]</div>
                    @error('kode_buku')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Kategori <span class="text-danger">*</span>
                    </label>
                    <select name="kategori_id"
                            class="form-select @error('kategori_id') is-invalid @enderror">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id }}"
                                {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Judul --}}
                <div class="col-12">
                    <label class="form-label fw-semibold">
                        Judul Buku <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="judul"
                           class="form-control @error('judul') is-invalid @enderror"
                           value="{{ old('judul') }}"
                           placeholder="Masukkan judul buku">
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Pengarang --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Pengarang <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="pengarang"
                           class="form-control @error('pengarang') is-invalid @enderror"
                           value="{{ old('pengarang') }}"
                           placeholder="Nama pengarang">
                    @error('pengarang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Penerbit --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Penerbit</label>
                    <input type="text" name="penerbit"
                           class="form-control @error('penerbit') is-invalid @enderror"
                           value="{{ old('penerbit') }}"
                           placeholder="Nama penerbit">
                    @error('penerbit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- ISBN --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">ISBN</label>
                    <input type="text" name="isbn"
                           class="form-control @error('isbn') is-invalid @enderror"
                           value="{{ old('isbn') }}"
                           placeholder="978-xxx-xxx-xxx">
                    @error('isbn')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tahun Terbit --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Tahun Terbit <span class="text-danger">*</span>
                    </label>
                    <input type="number" name="tahun_terbit"
                           class="form-control @error('tahun_terbit') is-invalid @enderror"
                           value="{{ old('tahun_terbit') }}"
                           placeholder="Contoh: 2024" min="1900" max="{{ date('Y') + 1 }}">
                    @error('tahun_terbit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Bahasa --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Bahasa <span class="text-danger">*</span>
                    </label>
                    <select name="bahasa"
                            class="form-select @error('bahasa') is-invalid @enderror">
                        <option value="Indonesia" {{ old('bahasa') == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                        <option value="Inggris"   {{ old('bahasa') == 'Inggris'   ? 'selected' : '' }}>Inggris</option>
                        <option value="Lainnya"   {{ old('bahasa') == 'Lainnya'   ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('bahasa')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Harga --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Harga <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="harga"
                               class="form-control @error('harga') is-invalid @enderror"
                               value="{{ old('harga') }}"
                               placeholder="0" min="0">
                        @error('harga')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Stok --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Stok <span class="text-danger">*</span>
                    </label>
                    <input type="number" name="stok"
                           class="form-control @error('stok') is-invalid @enderror"
                           value="{{ old('stok') }}"
                           placeholder="0" min="0">
                    @error('stok')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div class="col-12">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" rows="4"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Deskripsi singkat buku...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            {{-- Tombol --}}
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Simpan Buku
                </button>
                <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
