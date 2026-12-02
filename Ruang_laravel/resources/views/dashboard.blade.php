@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $isAdmin = auth()->user()->role === 'admin';
    @endphp

    <div class="page-head dashboard-head">
        <div>
            <p class="eyebrow">Dashboard</p>
            <h1>{{ $isAdmin ? 'Ringkasan pengaduan' : 'Dashboard saya' }}</h1>
            <p>
                Halo, {{ auth()->user()->name }}.
                {{ $isAdmin ? 'Pantau laporan yang masuk dan lihat item yang perlu ditindaklanjuti.' : 'Pantau status laporan Anda dan kabar terbaru dari petugas sekolah.' }}
            </p>
        </div>
        @if (! $isAdmin)
            <a class="btn" href="{{ route('pengaduan.create') }}">Buat pengaduan</a>
        @endif
    </div>

    <section class="stats dashboard-stats" aria-label="Ringkasan pengaduan">
        <a class="stat stat-link dashboard-stat dashboard-stat--primary" href="{{ route('pengaduan.index') }}">
            <p class="stat-label">{{ $isAdmin ? 'Total laporan' : 'Laporan saya' }}</p>
            <p class="stat-value">{{ $jumlah }}</p>
            <p class="stat-note">{{ $isAdmin ? 'Semua laporan yang tercatat di sistem' : 'Semua laporan yang pernah Anda kirim' }}</p>
        </a>
        <a class="stat stat-link dashboard-stat" href="{{ route('pengaduan.index', ['status' => 'Menunggu']) }}">
            <p class="stat-label">Menunggu</p>
            <p class="stat-value">{{ $menunggu }}</p>
            <p class="stat-note">{{ $isAdmin ? 'Perlu ditinjau oleh petugas' : 'Menunggu ditinjau petugas' }}</p>
        </a>
        <a class="stat stat-link dashboard-stat" href="{{ route('pengaduan.index', ['status' => 'Diproses']) }}">
            <p class="stat-label">Diproses</p>
            <p class="stat-value">{{ $diproses }}</p>
            <p class="stat-note">Sedang ditangani</p>
        </a>
    </section>

    <section class="dashboard-panel" aria-labelledby="dashboard-recent-title">
        <div class="dashboard-panel-head">
            <div>
                <p class="form-section-kicker">{{ $isAdmin ? 'Aktivitas terbaru' : 'Riwayat terbaru' }}</p>
                <h2 id="dashboard-recent-title" class="section-title">{{ $isAdmin ? 'Laporan terbaru' : 'Laporan terbaru saya' }}</h2>
                <p class="section-subtitle">Lima pengaduan terakhir yang tercatat.</p>
            </div>
            <a class="link" href="{{ route('pengaduan.index') }}">Lihat semua pengaduan</a>
        </div>

        @include('pengaduan.table')
    </section>

    @if ($unread->isNotEmpty())
        <section class="notice dashboard-notice" aria-label="Notifikasi">
            <div class="notice-head">
                <div>
                    <p class="form-section-kicker">Pembaruan</p>
                    <h2>Kabar terbaru</h2>
                </div>
                <span class="badge">{{ $unread->count() }} baru</span>
            </div>
            <div class="notice-list">
                @foreach ($unread as $note)
                    <p class="notice-item">{{ $note->pesan }}</p>
                @endforeach
            </div>
        </section>
    @endif
@endsection
