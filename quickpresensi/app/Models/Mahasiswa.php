<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';
    protected $primaryKey = 'nim';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nim',
        'nama_lengkap',
        'program_studi',
        'angkatan',
        'email',
        'no_hp',
    ];

    public function presensi(): HasMany
    {
        return $this->hasMany(Presensi::class, 'nim', 'nim');
    }
}

