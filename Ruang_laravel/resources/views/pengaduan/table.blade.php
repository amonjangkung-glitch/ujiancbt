<div class="table-wrap">
    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Kode / Judul</th>
                    @if (auth()->user()->role === 'admin')
                        <th>Pelapor</th>
                    @endif
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengaduans as $item)
                    <tr>
                        <td>
                            <p class="row-meta">{{ $item->kode_pengaduan }}</p>
                            <a class="row-title" href="{{ route('pengaduan.show', $item) }}">{{ $item->judul }}</a>
                        </td>
                        @if (auth()->user()->role === 'admin')
                            <td>{{ $item->user->name }}</td>
                        @endif
                        <td>{{ $item->kategori->nama_kategori }}</td>
                        <td>{{ $item->created_at->format('d M Y') }}</td>
                        <td>
                            <span class="badge badge-{{ strtolower($item->status) }}">{{ $item->status }}</span>
                        </td>
                        <td>
                            <a class="link" href="{{ route('pengaduan.show', $item) }}">Lihat</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}" class="empty-cell">
                            Belum ada pengaduan. @if (auth()->user()->role === 'siswa') <a class="link" href="{{ route('pengaduan.create') }}">Buat pengaduan pertama</a>. @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
