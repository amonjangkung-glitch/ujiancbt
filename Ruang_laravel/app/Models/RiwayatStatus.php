<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatStatus extends Model
{
    // Tabel ini hanya punya created_at, jadi timestamps otomatis dimatikan
    public $timestamps = false;

    protected $table = 'riwayat_status';

    protected $fillable = [
        'pengaduan_id',
        'user_id',
        'status_sebelumnya',
        'status_baru',
        'catatan',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }
}
