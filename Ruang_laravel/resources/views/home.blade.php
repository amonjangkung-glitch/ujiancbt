@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="hero-grid">
        <div class="hero">
            <p class="eyebrow">Layanan pengaduan sekolah</p>
            <h1>Sampaikan masalah sekolah dengan jelas.</h1>
            <p>Ruang Lapor membantu siswa mencatat pengaduan, memantau status penanganan, dan membaca tanggapan dari sekolah dalam satu tempat.</p>
            <div class="hero-actions">
                <a class="btn" href="{{ auth()->check() ? route('pengaduan.create') : route('register') }}">{{ auth()->check() ? 'Buat pengaduan' : 'Daftar dan buat pengaduan' }}</a>
                <a class="btn btn-secondary" href="{{ route('pengaduan.index') }}">{{ auth()->check() ? 'Lihat riwayat pengaduan' : 'Lihat daftar pengaduan' }}</a>
            </div>
            <dl class="hero-facts" aria-label="Informasi layanan">
                <div>
                    <dt>Untuk</dt>
                    <dd>Siswa dan admin sekolah</dd>
                </div>
                <div>
                    <dt>Pencatatan</dt>
                    <dd>Kategori, lokasi, dan bukti</dd>
                </div>
                <div>
                    <dt>Status</dt>
                    <dd>Dapat dipantau hingga selesai</dd>
                </div>
            </dl>
        </div>

        <div class="hero-preview card" aria-labelledby="preview-title">
            <div class="preview-head">
                <p class="preview-kicker" id="preview-title">Contoh tampilan laporan</p>
                <span class="badge badge-menunggu">Menunggu</span>
            </div>
            <p class="preview-code">RLP-2026-001</p>
            <p class="preview-name">Keran air di toilet bocor</p>
            <dl class="preview-meta">
                <div>
                    <dt>Kategori</dt>
                    <dd>Fasilitas</dd>
                </div>
                <div>
                    <dt>Lokasi</dt>
                    <dd>Toilet dekat perpustakaan</dd>
                </div>
                <div>
                    <dt>Pembaruan</dt>
                    <dd>Status dan tanggapan tercatat</dd>
                </div>
            </dl>
            <p class="preview-note muted">Contoh ini hanya ilustrasi tampilan, bukan data pengaduan nyata.</p>
        </div>
    </section>

    <section class="section-block" aria-labelledby="manfaat-title">
        <div class="section-head">
            <p class="eyebrow">Yang kamu dapatkan</p>
            <h2 id="manfaat-title">Pengaduan lebih tertib dan mudah dipantau.</h2>
        </div>
        <div class="info-grid">
            <article class="info-card card">
                <p class="info-number">01</p>
                <h3>Pencatatan jelas</h3>
                <p>Tulis judul, kategori, lokasi, deskripsi, dan lampiran bukti agar laporan mudah dipahami.</p>
            </article>
            <article class="info-card card">
                <p class="info-number">02</p>
                <h3>Status transparan</h3>
                <p>Setiap laporan memiliki status penanganan yang bisa dicek dari Menunggu hingga Selesai atau Ditolak.</p>
            </article>
            <article class="info-card card">
                <p class="info-number">03</p>
                <h3>Tanggapan tercatat</h3>
                <p>Admin sekolah dapat memberi tanggapan, sehingga tindak lanjut laporan tidak hanya berhenti di pengiriman.</p>
            </article>
        </div>
    </section>

    <section class="section-block alur card" aria-labelledby="alur-title">
        <div class="section-head section-head-inline">
            <div>
                <p class="eyebrow">Alur</p>
                <h2 id="alur-title">Cara kerja Ruang Lapor</h2>
            </div>
            <p class="muted">Tiga langkah utama dari pelaporan sampai tindak lanjut.</p>
        </div>
        <ol class="alur-list">
            <li>
                <span class="alur-step">1</span>
                <div>
                    <strong>Tulis laporan.</strong>
                    <span>Isi kategori, lokasi, dan penjelasan masalah yang terjadi.</span>
                </div>
            </li>
            <li>
                <span class="alur-step">2</span>
                <div>
                    <strong>Laporan dicatat.</strong>
                    <span>Pengaduan masuk ke sistem dan dapat ditinjau oleh admin sekolah.</span>
                </div>
            </li>
            <li>
                <span class="alur-step">3</span>
                <div>
                    <strong>Pantau perkembangannya.</strong>
                    <span>Cek status, riwayat perubahan, dan tanggapan dari sekolah.</span>
                </div>
            </li>
        </ol>
    </section>

    <section class="section-block status-demo card" aria-labelledby="status-demo-title">
        <div class="status-demo-head">
            <div>
                <p class="eyebrow">Status laporan</p>
                <h2 id="status-demo-title">Pahami arti setiap status</h2>
                <p class="muted">Pilih status untuk melihat penjelasannya.</p>
            </div>
        </div>
        <div class="status-demo-body">
            <div class="status-buttons">
                <button type="button" class="status-btn is-active" data-status="Menunggu" data-desc="Laporan sudah masuk ke sistem dan menunggu ditinjau oleh admin sekolah.">Menunggu</button>
                <button type="button" class="status-btn" data-status="Ditinjau" data-desc="Admin sedang memeriksa isi laporan dan kelengkapannya.">Ditinjau</button>
                <button type="button" class="status-btn" data-status="Diproses" data-desc="Laporan sedang ditindaklanjuti oleh pihak sekolah.">Diproses</button>
                <button type="button" class="status-btn" data-status="Selesai" data-desc="Penanganan laporan sudah selesai. Kamu bisa melihat tanggapan akhir di detail pengaduan.">Selesai</button>
                <button type="button" class="status-btn" data-status="Ditolak" data-desc="Laporan tidak dapat diproses. Alasan penolakan akan dicatat oleh admin.">Ditolak</button>
            </div>
            <div class="status-panel">
                <p class="status-panel-label" id="status-panel-label">Menunggu</p>
                <p class="status-panel-desc" id="status-panel-desc">Laporan sudah masuk ke sistem dan menunggu ditinjau oleh admin sekolah.</p>
            </div>
        </div>
    </section>

    <section class="section-block home-note">
        <div>
            <p class="eyebrow">Siap melapor</p>
            <h2>Setiap laporan punya catatan penanganan.</h2>
            <p>Gunakan Ruang Lapor untuk menyampaikan masalah secara tertib dan memantau tindak lanjutnya.</p>
        </div>
        @guest
            <a class="btn btn-secondary" href="{{ route('register') }}">Daftar akun siswa</a>
        @else
            <a class="btn btn-secondary" href="{{ route('dashboard') }}">Buka dashboard</a>
        @endguest
    </section>

    <script>
        var buttons = document.querySelectorAll('.status-btn');
        var label = document.getElementById('status-panel-label');
        var desc = document.getElementById('status-panel-desc');

        for (var i = 0; i < buttons.length; i++) {
            buttons[i].addEventListener('click', function () {
                // hapus class aktif dari semua tombol
                for (var j = 0; j < buttons.length; j++) {
                    buttons[j].classList.remove('is-active');
                }

                // aktifkan tombol yang diklik
                this.classList.add('is-active');
                label.textContent = this.dataset.status;
                desc.textContent = this.dataset.desc;
            });
        }
    </script>
@endsection