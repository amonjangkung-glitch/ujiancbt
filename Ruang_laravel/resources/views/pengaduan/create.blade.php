@extends('layouts.app')

@section('title', 'Buat Pengaduan')

@section('content')
    <div class="page-head complaint-head">
        <div>
            <h1>Buat pengaduan</h1>
            <p>Sampaikan masalah dengan jelas agar petugas sekolah dapat memahami dan menindaklanjuti laporan Anda.</p>
        </div>
    </div>

    <div class="complaint-layout">
        <div class="form-card complaint-form-card">
            <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-section">
                    <div class="form-section-head">
                        <p class="form-section-kicker">Detail laporan</p>
                        <h2 class="form-section-title">Informasi utama</h2>
                        <p class="form-section-desc">Isi data inti agar laporan mudah dipahami sejak pertama dibaca.</p>
                    </div>

                    <div class="field-grid">
                        <div class="field">
                            <label for="kategori_id">Kategori</label>
                            <select id="kategori_id" name="kategori_id" required>
                                <option value="">Pilih kategori</option>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" @selected((string) old('kategori_id') === (string) $kategori->id)>{{ $kategori->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label for="lokasi">Lokasi kejadian</label>
                            <input id="lokasi" type="text" name="lokasi" value="{{ old('lokasi') }}" placeholder="Contoh: Toilet dekat perpustakaan" required>
                        </div>
                    </div>

                    <div class="field">
                        <label for="judul">Judul pengaduan</label>
                        <input id="judul" type="text" name="judul" maxlength="150" value="{{ old('judul') }}" placeholder="Contoh: Keran air di toilet bocor" required>
                        <p class="field-hint">Gunakan judul singkat yang langsung menggambarkan masalah.</p>
                    </div>

                    <div class="field">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="6" placeholder="Jelaskan apa yang terjadi, kapan terjadi, dan dampaknya." required>{{ old('deskripsi') }}</textarea>
                    </div>
                </div>

                <div class="form-section">
                    <div class="form-section-head">
                        <p class="form-section-kicker">Bukti pendukung</p>
                        <h2 class="form-section-title">Lampiran</h2>
                        <p class="form-section-desc">Tambahkan foto bila ada, agar petugas lebih mudah memverifikasi kondisi.</p>
                    </div>

                    <div class="field">
                        <label for="bukti">Foto bukti <span class="field-hint">(opsional, JPG/PNG, maks. 2 MB)</span></label>
                        <input id="bukti" type="file" name="bukti" accept="image/jpeg,image/png">
                    </div>
                </div>

                <div class="complaint-form-footer">
                    <p class="small">Laporan ini dapat dilihat oleh Anda dan petugas sekolah.</p>

                    <div class="form-actions">
                        <button type="submit" class="btn">Kirim pengaduan</button>
                        <a href="{{ route('pengaduan.index') }}" class="link">Batal</a>
                    </div>
                </div>
            </form>
        </div>

        <aside class="complaint-aside" aria-label="Panduan pengaduan">
            <div class="card complaint-guide">
                <p class="form-section-kicker">Panduan singkat</p>
                <h2>Agar laporan mudah ditindaklanjuti</h2>
                <ul class="complaint-guide-list">
                    <li>
                        <strong>Tulis judul spesifik</strong>
                        <span>Sebutkan masalah utama, bukan kalimat umum.</span>
                    </li>
                    <li>
                        <strong>Cantumkan lokasi jelas</strong>
                        <span>Tulis area, ruangan, atau titik yang mudah ditemukan.</span>
                    </li>
                    <li>
                        <strong>Jelaskan kronologi singkat</strong>
                        <span>Sertakan apa yang terjadi dan dampaknya bagi siswa atau kegiatan sekolah.</span>
                    </li>
                    <li>
                        <strong>Lampirkan foto bila ada</strong>
                        <span>Foto membantu petugas memverifikasi tanpa menebak kondisi di lapangan.</span>
                    </li>
                </ul>
            </div>
        </aside>
    </div>
@endsection
