<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $fillable = [
        'kode_pengaduan',
        'user_id',
        'kategori_id',
        'judul',
        'deskripsi',
        'lokasi',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function lampirans()
    {
        return $this->hasMany(Lampiran::class);
    }

    public function tanggapans()
    {
        return $this->hasMany(Tanggapan::class);
    }

    public function riwayat()
    {
        return $this->hasMany(RiwayatStatus::class);
    }

    public function ulasan()
    {
        return $this->hasOne(Ulasan::class);
    }
}
