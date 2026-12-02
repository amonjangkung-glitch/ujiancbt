<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Notifikasi;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller
{
    // Daftar status yang dipakai di form dan filter
    private function daftarStatus()
    {
        return ['Menunggu', 'Ditinjau', 'Diproses', 'Selesai', 'Ditolak'];
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();

        // Hitung jumlah pengaduan sesuai role
        if ($user->role === 'siswa') {
            $jumlah = Pengaduan::where('user_id', $user->id)->count();
            $menunggu = Pengaduan::where('user_id', $user->id)->where('status', 'Menunggu')->count();
            $diproses = Pengaduan::where('user_id', $user->id)->where('status', 'Diproses')->count();
            $pengaduans = Pengaduan::with(['kategori', 'user'])
                ->where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();
        } else {
            $jumlah = Pengaduan::count();
            $menunggu = Pengaduan::where('status', 'Menunggu')->count();
            $diproses = Pengaduan::where('status', 'Diproses')->count();
            $pengaduans = Pengaduan::with(['kategori', 'user'])
                ->latest()
                ->take(5)
                ->get();
        }

        $unread = Notifikasi::where('user_id', $user->id)
            ->where('dibaca', false)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', [
            'jumlah' => $jumlah,
            'menunggu' => $menunggu,
            'diproses' => $diproses,
            'pengaduans' => $pengaduans,
            'unread' => $unread,
        ]);
    }

    public function index(Request $request)
    {
        $query = Pengaduan::with(['kategori', 'user'])->latest();

        // Siswa hanya boleh melihat pengaduan miliknya sendiri
        if ($request->user()->role === 'siswa') {
            $query->where('user_id', $request->user()->id);
        }

        // Filter pencarian berdasarkan judul atau kode pengaduan
        if ($request->filled('q')) {
            $kataKunci = $request->q;
            $query->where(function ($search) use ($kataKunci) {
                $search->where('judul', 'like', '%'.$kataKunci.'%')
                    ->orWhere('kode_pengaduan', 'like', '%'.$kataKunci.'%');
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $pengaduans = $query->paginate(12)->withQueryString();
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $statuses = $this->daftarStatus();

        return view('pengaduan.index', [
            'pengaduans' => $pengaduans,
            'kategoris' => $kategoris,
            'statuses' => $statuses,
        ]);
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('pengaduan.create', [
            'kategoris' => $kategoris,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'judul' => 'required|max:150',
            'deskripsi' => 'required|max:5000',
            'lokasi' => 'required|max:150',
            'bukti' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Buat kode pengaduan sederhana
        $kodePengaduan = 'PGD-'.date('ymd').'-'.rand(10000, 99999);

        $pengaduan = Pengaduan::create([
            'kode_pengaduan' => $kodePengaduan,
            'user_id' => $request->user()->id,
            'kategori_id' => $data['kategori_id'],
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'],
            'lokasi' => $data['lokasi'],
            'status' => 'Menunggu',
        ]);

        // Simpan riwayat status pertama
        $pengaduan->riwayat()->create([
            'user_id' => $request->user()->id,
            'status_sebelumnya' => '-',
            'status_baru' => 'Menunggu',
            'catatan' => 'Pengaduan dibuat.',
            'created_at' => now(),
        ]);

        if ($request->hasFile('bukti')) {
            $path = $request->file('bukti')->store('bukti', 'public');
            $pengaduan->lampirans()->create([
                'nama_file' => $path,
            ]);
        }

        return redirect()
            ->route('pengaduan.show', $pengaduan->id)
            ->with('success', 'Pengaduan berhasil dikirim.');
    }

    public function show(Request $request, Pengaduan $pengaduan)
    {
        // Siswa hanya boleh melihat pengaduan miliknya sendiri
        if ($request->user()->role === 'siswa' && $pengaduan->user_id !== $request->user()->id) {
            abort(403);
        }

        $pengaduan->load(['user', 'kategori', 'lampirans', 'tanggapans.admin', 'riwayat.user', 'ulasan.user']);

        // Urutkan riwayat dari yang terbaru
        $riwayatTerurut = $pengaduan->riwayat->sortByDesc('created_at')->values();
        $pengaduan->setRelation('riwayat', $riwayatTerurut);

        $statuses = $this->daftarStatus();

        // Tandai notifikasi terkait pengaduan ini sebagai sudah dibaca
        if ($request->user()->role === 'siswa') {
            Notifikasi::where('user_id', $request->user()->id)
                ->where('pengaduan_id', $pengaduan->id)
                ->update(['dibaca' => true]);
        }

        return view('pengaduan.show', [
            'pengaduan' => $pengaduan,
            'statuses' => $statuses,
        ]);
    }

    public function reply(Request $request, Pengaduan $pengaduan)
    {
        $data = $request->validate([
            'isi_tanggapan' => 'required|max:3000',
        ]);

        $pengaduan->tanggapans()->create([
            'admin_id' => $request->user()->id,
            'isi_tanggapan' => $data['isi_tanggapan'],
        ]);

        // Kirim notifikasi ke siswa pemilik pengaduan
        Notifikasi::create([
            'user_id' => $pengaduan->user_id,
            'pengaduan_id' => $pengaduan->id,
            'judul' => 'Ada tanggapan baru',
            'pesan' => 'Admin membalas pengaduan '.$pengaduan->kode_pengaduan,
        ]);

        return back()->with('success', 'Tanggapan tersimpan.');
    }

    public function status(Request $request, Pengaduan $pengaduan)
    {
        $data = $request->validate([
            'status' => 'required|in:Menunggu,Ditinjau,Diproses,Selesai,Ditolak',
            'catatan' => 'required_if:status,Ditolak|nullable|max:1000',
        ]);

        $statusLama = $pengaduan->status;
        $statusBaru = $data['status'];

        $pengaduan->update([
            'status' => $statusBaru,
        ]);

        $catatan = null;
        if (isset($data['catatan'])) {
            $catatan = $data['catatan'];
        }

        $pengaduan->riwayat()->create([
            'user_id' => $request->user()->id,
            'status_sebelumnya' => $statusLama,
            'status_baru' => $statusBaru,
            'catatan' => $catatan,
            'created_at' => now(),
        ]);

        Notifikasi::create([
            'user_id' => $pengaduan->user_id,
            'pengaduan_id' => $pengaduan->id,
            'judul' => 'Status pengaduan diperbarui',
            'pesan' => 'Status '.$pengaduan->kode_pengaduan.' berubah menjadi '.$statusBaru.'.',
        ]);

        return back()->with('success', 'Status pengaduan diperbarui.');
    }

    public function ulasan(Request $request, Pengaduan $pengaduan)
    {
        // Cek apakah pengaduan ini milik siswa yang sedang login
        if ($pengaduan->user_id !== $request->user()->id) {
            abort(403);
        }

        // Cek apakah sudah pernah memberi ulasan
        if ($pengaduan->ulasan) {
            return back()->with('success', 'Ulasan sudah pernah dikirim.');
        }

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|max:1000',
        ]);

        $pengaduan->ulasan()->create([
            'user_id' => $request->user()->id,
            'rating' => $data['rating'],
            'komentar' => $data['komentar'],
        ]);

        return back()->with('success', 'Terima kasih, ulasan berhasil dikirim.');
    }

    public function destroy(Request $request, Pengaduan $pengaduan)
    {
        // Hanya admin yang boleh menghapus pengaduan
        if ($request->user()->role !== 'admin') {
            abort(403);
        }

        // Hapus file bukti dari storage
        foreach ($pengaduan->lampirans as $lampiran) {
            Storage::disk('public')->delete($lampiran->nama_file);
        }

        $pengaduan->delete();

        return redirect()
            ->route('pengaduan.index')
            ->with('success', 'Pengaduan berhasil dihapus.');
    }
}
