<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratKeluarLampiran extends Model
{
    protected $table = 'surat_keluar_lampiran';

    protected $fillable = [
        'surat_id',
        'lampiran',
    ];

    // Relasi ke surat
    public function surat()
    {
        return $this->belongsTo(SuratKeluar::class, 'surat_id');
    }
}

