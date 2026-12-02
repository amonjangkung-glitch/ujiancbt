@extends('layouts.app')

@section('title', 'Pengaduan')

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ auth()->user()->role === 'admin' ? 'Semua pengaduan' : 'Riwayat pengaduan' }}</h1>
            <p>Cari dan pantau pengaduan yang sudah tercatat.</p>
        </div>
        @if (auth()->user()->role === 'siswa')
            <a class="btn" href="{{ route('pengaduan.create') }}">Buat pengaduan</a>
        @endif
    </div>

    <div class="filter-chips" aria-label="Filter status cepat">
        <a href="{{ route('pengaduan.index', ['q' => request('q'), 'kategori_id' => request('kategori_id')]) }}" class="chip {{ request('status') ? '' : 'is-active' }}">Semua</a>
        @foreach ($statuses as $status)
            <a href="{{ route('pengaduan.index', ['q' => request('q'), 'kategori_id' => request('kategori_id'), 'status' => $status]) }}" class="chip {{ request('status') === $status ? 'is-active' : '' }}">{{ $status }}</a>
        @endforeach
    </div>

    <form class="filters" method="GET" action="{{ route('pengaduan.index') }}">
        <label class="sr-only" for="q">Cari pengaduan</label>
        <input id="q" type="text" name="q" placeholder="Cari kode atau judul" value="{{ request('q') }}">

        <label class="sr-only" for="status">Status</label>
        <select id="status" name="status">
            <option value="">Semua status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
            @endforeach
        </select>

        <label class="sr-only" for="kategori_id">Kategori</label>
        <select id="kategori_id" name="kategori_id">
            <option value="">Semua kategori</option>
            @foreach ($kategoris as $kategori)
                <option value="{{ $kategori->id }}" @selected((string) request('kategori_id') === (string) $kategori->id)>{{ $kategori->nama_kategori }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-secondary">Cari</button>
    </form>

    @include('pengaduan.table')

    <div class="pagination">
        {{ $pengaduans->links() }}
    </div>
@endsection
