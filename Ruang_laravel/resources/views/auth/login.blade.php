@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="page-head auth-head">
        <div>
            <p class="eyebrow">Akses akun</p>
            <h1>Masuk ke Ruang Lapor</h1>
            <p>Gunakan akun Anda untuk memantau pengaduan, melihat pembaruan, dan mengelola laporan sesuai peran.</p>
        </div>
    </div>

    <div class="auth-layout">
        <div class="form-card auth-form-card">
            <div class="auth-card-head">
                <p class="form-section-kicker">Masuk</p>
                <h2 class="form-section-title">Detail akun</h2>
                <p class="form-section-desc">Masukkan email dan kata sandi yang terdaftar.</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="auth-form">
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@sekolah.sch.id" required autofocus autocomplete="email">
                </div>

                <div class="field">
                    <label for="password">Kata sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                </div>

                <div class="form-actions auth-form-actions">
                    <button type="submit" class="btn">Masuk</button>
                    <a href="{{ route('register') }}" class="link">Daftar akun siswa</a>
                </div>
            </form>
        </div>

        <aside class="auth-aside" aria-label="Informasi akses Ruang Lapor">
            <div class="card auth-aside-card">
                <p class="form-section-kicker">Ruang Lapor</p>
                <h2>Akses sesuai peran Anda</h2>
                <ul class="complaint-guide-list auth-info-list">
                    <li>
                        <strong>Siswa</strong>
                        <span>Kirim pengaduan, pantau status penanganan, dan baca tanggapan dari petugas sekolah.</span>
                    </li>
                    <li>
                        <strong>Admin</strong>
                        <span>Tinjau laporan masuk, perbarui status, dan berikan tanggapan kepada pelapor.</span>
                    </li>
                    <li>
                        <strong>Belum punya akun siswa?</strong>
                        <span>Gunakan halaman daftar untuk membuat akun dan mulai mengirim laporan.</span>
                    </li>
                </ul>
            </div>
        </aside>
    </div>
@endsection
