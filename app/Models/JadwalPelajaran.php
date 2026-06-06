<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalPelajaran extends Model
{
    use HasFactory;

    protected $table = 'jadwal_pelajaran';

    protected $fillable = [
        'kelas_id',
        'hari_id',
        'jam_pelajaran_id',
        'jenis_jadwal',
        'guru_id',
        'mata_pelajaran_id',
        'is_aktif',
    ];

    protected $casts = [
        'kelas_id' => 'integer',
        'hari_id' => 'integer',
        'jam_pelajaran_id' => 'integer',
        'guru_id' => 'integer',
        'mata_pelajaran_id' => 'integer',
        'is_aktif' => 'boolean',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function hari(): BelongsTo
    {
        return $this->belongsTo(Hari::class, 'hari_id');
    }

    public function jamPelajaran(): BelongsTo
    {
        return $this->belongsTo(JamPelajaran::class, 'jam_pelajaran_id');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function jurnalMengajar(): HasMany
    {
        return $this->hasMany(JurnalMengajar::class, 'jadwal_pelajaran_id');
    }
}