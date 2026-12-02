@extends('layouts.app')

@section('title', $pengaduan->kode_pengaduan)

@section('content')
    <a href="{{ route('pengaduan.index') }}" class="back-link">Kembali ke daftar pengaduan</a>

    <div class="detail-head">
        <div>
            <h1>{{ $pengaduan->judul }}</h1>
            <div class="detail-meta">
                <span>{{ $pengaduan->kode_pengaduan }}</span>
                <span>{{ $pengaduan->created_at->format('d M Y, H:i') }}</span>
                <span>{{ $pengaduan->kategori->nama_kategori }}</span>
                <span>{{ $pengaduan->lokasi }}</span>
                @if (auth()->user()->role === 'admin')
                    <span>Pelapor: {{ $pengaduan->user->name }}</span>
                @endif
            </div>
        </div>
        <span class="badge badge-{{ strtolower($pengaduan->status) }}">{{ $pengaduan->status }}</span>
    </div>

    <div class="detail-grid">
        <div class="stack">
            <section class="card">
                <h2>Deskripsi pengaduan</h2>
                <p class="prose">{{ $pengaduan->deskripsi }}</p>

                @foreach ($pengaduan->lampirans as $file)
                    <a class="attachment" target="_blank" rel="noopener noreferrer" href="{{ asset('storage/' . $file->nama_file) }}">Lihat foto bukti</a>
                @endforeach
            </section>

            <section class="card">
                <h2>Tanggapan sekolah</h2>
                @forelse ($pengaduan->tanggapans as $reply)
                    <div class="list-item">
                        <div class="list-head">
                            <strong>{{ $reply->admin->name }}</strong>
                            <span>{{ $reply->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <p>{{ $reply->isi_tanggapan }}</p>
                    </div>
                @empty
                    <p class="muted">Belum ada tanggapan.</p>
                @endforelse
            </section>

            <section class="card">
                <h2>Rating dan Komentar</h2>

                @if ($pengaduan->ulasan)
                    <div class="list-item">
                        <div class="list-head">
                            <strong>{{ $pengaduan->ulasan->user->name }}</strong>
                            <span>{{ $pengaduan->ulasan->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <p><strong>Rating:</strong> {{ $pengaduan->ulasan->rating }}/5</p>
                        <p>{{ $pengaduan->ulasan->komentar }}</p>
                    </div>
                @else
                    <p class="muted">Belum ada rating dan komentar.</p>
                @endif

                @if (auth()->user()->role === 'siswa' && auth()->id() === $pengaduan->user_id && !$pengaduan->ulasan)
                    <form method="POST" action="{{ route('pengaduan.ulasan', $pengaduan) }}" class="ulasan-form">
                        @csrf
                        <div class="field">
                            <label for="rating">Rating (1-5)</label>
                            <select id="rating" name="rating" required>
                                <option value="">Pilih rating</option>
                                <option value="1">1 - Sangat buruk</option>
                                <option value="2">2 - Buruk</option>
                                <option value="3">3 - Cukup</option>
                                <option value="4">4 - Baik</option>
                                <option value="5">5 - Sangat baik</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="komentar">Komentar</label>
                            <textarea id="komentar" name="komentar" rows="4" required placeholder="Tulis komentar kamu">{{ old('komentar') }}</textarea>
                        </div>
                        <button type="submit" class="btn">Kirim ulasan</button>
                    </form>
                @endif
            </section>

            @if (auth()->user()->role === 'admin')
                <section class="card">
                    <h2>Berikan tanggapan</h2>
                    <form method="POST" action="{{ route('pengaduan.reply', $pengaduan) }}">
                        @csrf
                        <div class="field">
                            <label for="isi_tanggapan">Tanggapan</label>
                            <textarea id="isi_tanggapan" name="isi_tanggapan" rows="4" required placeholder="Tulis tanggapan untuk pelapor"></textarea>
                        </div>
                        <button type="submit" class="btn">Kirim tanggapan</button>
                    </form>
                </section>
            @endif
        </div>

        <aside class="stack">
            <section class="card">
                <h2>Riwayat status</h2>
                @foreach ($pengaduan->riwayat as $event)
                    <div class="list-item">
                        <div class="list-head">
                            <strong>{{ $event->status_baru }}</strong>
                            <span>{{ $event->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <p>
                            {{ $event->user->name }}
                            @if ($event->catatan)
                                - {{ $event->catatan }}
                            @endif
                        </p>
                    </div>
                @endforeach
            </section>

            @if (auth()->user()->role === 'admin')
                <section class="card">
                    <h2>Perbarui status</h2>
                    <form method="POST" action="{{ route('pengaduan.status', $pengaduan) }}">
                        @csrf
                        <div class="field">
                            <label for="status">Status</label>
                            <select id="status" name="status" required>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" @selected($pengaduan->status === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="catatan">Catatan <span class="field-hint">(wajib jika ditolak)</span></label>
                            <textarea id="catatan" name="catatan" rows="3">{{ old('catatan') }}</textarea>
                        </div>
                        <button type="submit" class="btn">Simpan status</button>
                    </form>
                </section>

                <section class="card">
                    <h2>Hapus pengaduan</h2>
                    <p class="small delete-note">Tindakan ini akan menghapus pengaduan, tanggapan, riwayat, lampiran, dan ulasan terkait.</p>
                    <form method="POST" action="{{ route('pengaduan.destroy', $pengaduan) }}" onsubmit="return confirm('Hapus pengaduan ini? Tindakan ini tidak dapat dibatalkan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus pengaduan</button>
                    </form>
                </section>
            @endif
        </aside>
    </div>
@endsection
