@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
    <div class="page-head">
        <div>
            <h1>Kategori pengaduan</h1>
            <p>Atur kategori yang bisa dipilih siswa saat membuat pengaduan. Total: {{ $kategoris->count() }} kategori.</p>
        </div>
    </div>

    <div class="admin-grid">
        <section class="form-card">
            <h2>Tambah kategori</h2>
            <form method="POST" action="{{ route('kategori.store') }}">
                @csrf
                <div class="field">
                    <label for="nama_kategori">Nama kategori</label>
                    <input id="nama_kategori" type="text" name="nama_kategori" required maxlength="100" value="{{ old('nama_kategori') }}">
                </div>
                <div class="field">
                    <label for="deskripsi">Deskripsi <span class="field-hint">(opsional)</span></label>
                    <textarea id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi') }}</textarea>
                </div>
                <button type="submit" class="btn">Simpan kategori</button>
            </form>
        </section>

        <section class="card">
            <h2>Daftar kategori</h2>
            @forelse ($kategoris as $kategori)
                <div class="category-row">
                    <div>
                        <p class="category-name">{{ $kategori->nama_kategori }}</p>
                        <p class="category-meta">{{ $kategori->pengaduans_count }} pengaduan</p>
                    </div>
                    <form method="POST" action="{{ route('kategori.destroy', $kategori) }}" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" @disabled($kategori->pengaduans_count > 0)>Hapus</button>
                    </form>
                </div>
            @empty
                <p class="muted">Belum ada kategori.</p>
            @endforelse
        </section>
    </div>
@endsection
