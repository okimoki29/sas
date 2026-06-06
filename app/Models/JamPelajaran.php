<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JamPelajaran extends Model
{
    use HasFactory;

    protected $table = 'jam_pelajaran';

    protected $fillable = [
        'nomor_jam',
        'jam_mulai',
        'jam_selesai',
        'is_aktif',
    ];

    protected $casts = [
        'nomor_jam' => 'integer',
        'is_aktif' => 'boolean',
    ];

    public function jadwalPelajaran(): HasMany
    {
        return $this->hasMany(JadwalPelajaran::class, 'jam_pelajaran_id');
    }
}