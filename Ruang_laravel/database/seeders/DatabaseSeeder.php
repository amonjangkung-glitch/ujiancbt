<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat akun admin jika belum ada
        User::firstOrCreate(
            ['email' => 'admin@wikrama.sch.id'],
            [
                'name' => 'Admin Sekolah',
                'nis' => 'ADMIN001',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
                'rombel' => '-',
                'rayon' => '-',
            ]
        );

        // Buat kategori default
        $daftarKategori = ['Fasilitas', 'Kebersihan', 'Keamanan', 'Perundungan', 'Lainnya'];

        foreach ($daftarKategori as $nama) {
            Kategori::firstOrCreate(['nama_kategori' => $nama]);
        }
    }
}
