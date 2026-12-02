@extends('layouts.app')

@section('title', 'Pengguna')

@section('content')
    <div class="page-head">
        <div>
            <h1>Pengguna</h1>
            <p>Daftar akun siswa dan admin yang terdaftar di sistem. Total: {{ $users->total() }} pengguna.</p>
        </div>
    </div>

    <form class="filters" method="GET" action="{{ route('users.index') }}">
        <label class="sr-only" for="q">Cari pengguna</label>
        <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email">
        <button type="submit" class="btn btn-secondary">Cari</button>
    </form>

    <div class="table-wrap">
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>NIS</th>
                        <th>Email</th>
                        <th>Rombel / Rayon</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $person)
                        <tr>
                            <td>{{ $person->name }}</td>
                            <td>{{ $person->nis ?: '-' }}</td>
                            <td>{{ $person->email }}</td>
                            <td>{{ $person->rombel ?: '-' }} / {{ $person->rayon ?: '-' }}</td>
                            <td><span class="badge">{{ $person->role }}</span></td>
                            <td>
                                @if (auth()->id() === $person->id)
                                    <span class="muted small">Akun Anda</span>
                                @else
                                    <form method="POST" action="{{ route('users.destroy', $person) }}" onsubmit="return confirm('Hapus pengguna ini? Semua data terkait juga akan terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-cell">Tidak ada pengguna ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="pagination">
        {{ $users->links() }}
    </div>
@endsection
