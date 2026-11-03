<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Presensi extends Model
{
    use HasFactory;

    protected $table = 'presensi';
    protected $primaryKey = 'id_presensi';

    protected $fillable = [
        'id_kegiatan',
        'nim',
        'waktu_hadir',
        'status',
        'jarak_meter',
        'latitude',
        'longitude',
        'user_agent',
        'ip_address',
    ];

    protected $casts = [
        'waktu_hadir' => 'datetime',
        'jarak_meter' => 'float',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(Kegiatan::class, 'id_kegiatan', 'id_kegiatan');
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'nim', 'nim');
    }
}

