<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hari extends Model
{
    use HasFactory;

    protected $table = 'hari';

    protected $fillable = [
        'nama_hari',
        'urutan_hari',
        'is_aktif',
    ];

    protected $casts = [
        'urutan_hari' => 'integer',
        'is_aktif' => 'boolean',
    ];

    public function jadwalPelajaran(): HasMany
    {
        return $this->hasMany(JadwalPelajaran::class, 'hari_id');
    }
}