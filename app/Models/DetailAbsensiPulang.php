<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailAbsensiPulang extends Model
{
    use HasFactory;

    protected $table = 'detail_absensi_pulang';

    protected $fillable = [
        'absensi_harian_id',
        'siswa_id',
        'status_pulang',
        'jam_pulang_awal',
        'catatan',
    ];

    protected $casts = [
        'absensi_harian_id' => 'integer',
        'siswa_id' => 'integer',
    ];

    public function absensiHarian(): BelongsTo
    {
        return $this->belongsTo(AbsensiHarian::class, 'absensi_harian_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}