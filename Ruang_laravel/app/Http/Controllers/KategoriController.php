<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount('pengaduans')
            ->orderBy('nama_kategori')
            ->get();

        return view('kategori.index', [
            'kategoris' => $kategoris,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|max:100|unique:kategoris,nama_kategori',
            'deskripsi' => 'nullable|max:500',
        ]);

        Kategori::create($data);

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function destroy(Kategori $kategori)
    {
        // Kategori tidak boleh dihapus jika masih dipakai pengaduan
        if ($kategori->pengaduans()->exists()) {
            return back()->withErrors([
                'kategori' => 'Kategori masih digunakan oleh pengaduan.',
            ]);
        }

        $kategori->delete();

        return back()->with('success', 'Kategori dihapus.');
    }
}
