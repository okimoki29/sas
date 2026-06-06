<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';

    protected $fillable = [
        'nip',
        'nuptk',
        'nama_guru',
        'jenis_kelamin',
        'no_hp',
        'email',
        'alamat',
        'is_aktif',
    ];

    protected $casts = [
        'is_aktif' => 'boolean',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'guru_id');
    }

    public function jadwalPelajaran(): HasMany
    {
        return $this->hasMany(JadwalPelajaran::class, 'guru_id');
    }

    public function absensiMasuk(): HasMany
    {
        return $this->hasMany(AbsensiHarian::class, 'guru_masuk_id');
    }

    public function absensiKeluar(): HasMany
    {
        return $this->hasMany(AbsensiHarian::class, 'guru_keluar_id');
    }

    public function jurnalMengajar(): HasMany
    {
        return $this->hasMany(JurnalMengajar::class, 'guru_id');
    }
}