<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AbsensiHarian extends Model
{
    use HasFactory;

    protected $table = 'absensi_harian';

    protected $fillable = [
        'kelas_id',
        'semester_id',
        'guru_masuk_id',
        'guru_keluar_id',
        'tanggal_absensi',
        'waktu_masuk',
        'waktu_keluar',
        'foto_kelas',
        'catatan',
        'catatan_keluar',
    ];

    protected $casts = [
        'kelas_id' => 'integer',
        'semester_id' => 'integer',
        'guru_masuk_id' => 'integer',
        'guru_keluar_id' => 'integer',
        'tanggal_absensi' => 'date',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class, 'semester_id');
    }

    public function guruMasuk(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_masuk_id');
    }

    public function guruKeluar(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_keluar_id');
    }

    public function detailAbsensiSiswa(): HasMany
    {
        return $this->hasMany(DetailAbsensiSiswa::class, 'absensi_harian_id');
    }

    public function detailAbsensiPulang(): HasMany
    {
        return $this->hasMany(DetailAbsensiPulang::class, 'absensi_harian_id');
    }
}