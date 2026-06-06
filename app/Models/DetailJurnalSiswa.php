<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailJurnalSiswa extends Model
{
    use HasFactory;

    protected $table = 'detail_jurnal_siswa';

    protected $fillable = [
        'jurnal_mengajar_id',
        'siswa_id',
        'status_keikutsertaan',
        'keterangan',
    ];

    public function jurnalMengajar(): BelongsTo
    {
        return $this->belongsTo(JurnalMengajar::class, 'jurnal_mengajar_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}