# Ruang Lapor â€” Website Pengaduan Masalah Sekolah

Project Laravel sederhana untuk belajar: siswa dapat mendaftar, mengirim pengaduan, melihat status dan tanggapan. Admin dapat mengelola status, memberi tanggapan, mengatur kategori, serta melihat daftar pengguna.

## Menjalankan di Laragon / XAMPP

1. Ekstrak ZIP ke folder project, lalu buka terminal di folder tersebut.
2. Pastikan PHP 8.2+ dan Composer sudah tersedia.
3. Jalankan `composer install`.
4. Salin `.env.example` menjadi `.env`, lalu jalankan `php artisan key:generate`.
5. Buat file database SQLite kosong di `database/database.sqlite` (PowerShell: `New-Item database/database.sqlite -ItemType File`).
6. Jalankan `php artisan migrate --seed`.
7. Jalankan `php artisan storage:link` lalu `php artisan serve`.
8. Buka alamat yang tampil, biasanya `http://127.0.0.1:8000`.

## Akun contoh

- Admin: `admin@sekolah.test`
- Password: `admin12345`
- Siswa: buat akun melalui tombol Daftar.

## Catatan belajar

- Role admin dibuat melalui seeder; formulir daftar hanya membuat role siswa.
- Bukti foto bersifat opsional, JPG/PNG maksimal 2 MB.
- Kategori yang sudah dipakai pengaduan tidak dapat dihapus agar laporan lama tetap utuh.
- Notifikasi tersimpan dan tampil di dashboard siswa; membuka detail laporan menandainya sebagai dibaca.
- Rekap dashboard berisi jumlah total, menunggu, dan diproses. Daftar dapat dicari serta difilter.
- Data pengguna tersedia untuk dilihat admin. Pengubahan role sengaja tidak disediakan lewat form umum agar hak admin tidak berubah tanpa sengaja.
- Untuk memakai MySQL, ubah `DB_CONNECTION` dan isi `DB_*` di `.env` sesuai database lokal.

Struktur memakai controller, model, migration, middleware, route, dan Blade standar supaya alur Laravel mudah diikuti.