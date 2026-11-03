<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';
    protected $primaryKey = 'id_kegiatan';

    protected $fillable = [
        'nama_kegiatan',
        'deskripsi',
        'kategori',
        'tanggal_kegiatan',
        'waktu_mulai',
        'waktu_selesai',
        'lokasi_nama',
        'latitude',
        'longitude',
        'radius_meter',
        'kuota_peserta',
        'qr_token',
        'totp_secret',
        'is_dinamis',
        'id_panitia',
        'status_kegiatan',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
        'is_dinamis' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function panitia(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_panitia');
    }

    public function presensi(): HasMany
    {
        return $this->hasMany(Presensi::class, 'id_kegiatan', 'id_kegiatan');
    }
}

