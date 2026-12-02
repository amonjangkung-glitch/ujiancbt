# DESIGN.md - Ruang Lapor

## Product
- Nama: Ruang Lapor
- Jenis: Layanan pengaduan sekolah
- Audiens: Siswa dan admin sekolah
- Bahasa UI: Indonesia

## Direction
- Nuansa: bersih, tenang, jelas, mudah dipindai
- Identitas visual: sederhana, fungsional, tidak dekoratif berlebihan

## Palette
- Background: #f7f7f5
- Surface: #ffffff
- Text: #1f2937
- Muted: #6b7280
- Line: #e5e7eb
- Accent: #2563eb (aksi utama, link, focus)
- Accent soft: #eff6ff
- Danger: #dc2626 / #fef2f2
- Success: #166534 / #f0fdf4

Alasan: palet netral dengan satu accent biru menjaga hierarki aksi tetap jelas tanpa membuat tampilan ramai.

## Typography
- Font: Plus Jakarta Sans (400, 500, 600, 700)
- Alasan: sans-serif netral yang mudah dibaca untuk UI Bahasa Indonesia; bukan default AI seperti Inter/Geist/Space Grotesk.

## Layout & Components
- Container lebar nyaman, spacing lapang, grid sederhana.
- Kartu, tabel, form, badge status memakai border halus dan radius kecil-konsisten.
- Tidak ada gradient dekoratif, glassmorphism, glow, ilustrasi generik, atau badge hiasan.
- Ikon/dekorasi hanya bila fungsional; default tanpa ikon dekoratif.

## Motion
- Hover/focus seperlunya.
- Hormati `prefers-reduced-motion`.

## Dials
- ENERGY: 1 (calm)
- RHYTHM: 1 (consistent)
- MOTION: 1 (hover/focus only)

## Alasan keputusan visual
- Hero beranda memakai dua kolom teks + kartu contoh laporan: memberi focal point dan menjelaskan fungsi produk tanpa dekorasi palsu.
- Kartu contoh laporan diberi label "Contoh tampilan": menjaga kejujuran konten (bukan data nyata).
- Section beranda diberi pembatas dan jarak yang konsisten: menjaga ritme tenang sambil memisahkan informasi.
- Footer diberi tautan navigasi nyata: menambah kegunaan tanpa menambah elemen hias.
- Blok informasi memakai hierarki ukuran/berat teks, bukan variasi dekoratif: tetap selaras dengan identitas bersih dan fungsional.
- Form buat pengaduan memakai layout dua kolom (form + panduan): memberi focal point, konteks nyata, dan whitespace struktural tanpa dekorasi.
- Field form dikelompokkan menjadi "Detail laporan" dan "Bukti pendukung": memisahkan informasi inti dan lampiran agar pemindaian lebih jelas.
- Kicker section dan tombol utama memakai accent biru yang sama: menjaga satu aksen sengaja yang selaras dengan identitas Ruang Lapor.
- Dashboard memakai kartu statistik utama dengan highlight halus dan panel aktivitas terbaru: memberi focal point pada ringkasan paling penting tanpa dekorasi berlebihan.
- Copy dashboard disesuaikan per peran (siswa/admin): memprioritaskan tugas utama pengguna yang berbeda dengan data yang sama-sama nyata.
- Halaman login memakai layout dua kolom (form + konteks peran): memberi orientasi yang nyata dan focal point yang tenang saat pengguna masuk.
