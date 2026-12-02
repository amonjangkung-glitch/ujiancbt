<?php

namespace App\Http\Controllers;

use App\Models\RiwayatStatus;
use App\Models\Tanggapan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'nis' => 'required|unique:users,nis',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:8',
            'rombel' => 'nullable|max:50',
            'rayon' => 'nullable|max:50',
        ]);

        // Akun yang daftar dari halaman register otomatis jadi siswa
        $data['role'] = 'siswa';

        $user = User::create($data);

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function users(Request $request)
    {
        $query = User::query();

        // Jika ada pencarian, cari berdasarkan nama atau email
        if ($request->q) {
            $kataKunci = $request->q;
            $query->where(function ($search) use ($kataKunci) {
                $search->where('name', 'like', '%'.$kataKunci.'%')
                    ->orWhere('email', 'like', '%'.$kataKunci.'%');
            });
        }

        $users = $query->latest()->paginate(15);

        return view('users.index', [
            'users' => $users,
        ]);
    }

    public function destroyUser(Request $request, User $user)
    {
        // Hanya admin yang boleh menghapus pengguna
        if ($request->user()->role !== 'admin') {
            abort(403);
        }

        // Admin tidak boleh menghapus akunnya sendiri
        if ($request->user()->id === $user->id) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun sendiri.']);
        }

        // Hapus file bukti dari semua pengaduan milik user
        $user->load('pengaduans.lampirans');
        foreach ($user->pengaduans as $pengaduan) {
            foreach ($pengaduan->lampirans as $lampiran) {
                Storage::disk('public')->delete($lampiran->nama_file);
            }
        }

        // Hapus data terkait yang dibuat oleh user ini
        Tanggapan::where('admin_id', $user->id)->delete();
        RiwayatStatus::where('user_id', $user->id)->delete();

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
