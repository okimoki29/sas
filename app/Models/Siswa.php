<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = [
        'kelas_id',
        'nis',
        'kode_akses',
        'token_akses',
        'nisn',
        'nama_siswa',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'nama_ayah',
        'nama_ibu',
        'no_hp_wali',
        'is_aktif',
    ];

    protected $casts = [
        'kelas_id' => 'integer',
        'tanggal_lahir' => 'date',
        'is_aktif' => 'boolean',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function detailAbsensiSiswa(): HasMany
    {
        return $this->hasMany(DetailAbsensiSiswa::class, 'siswa_id');
    }

    public function detailAbsensiPulang(): HasMany
    {
        return $this->hasMany(DetailAbsensiPulang::class, 'siswa_id');
    }

    public function detailJurnalSiswa(): HasMany
    {
        return $this->hasMany(DetailJurnalSiswa::class, 'siswa_id');
    }
}