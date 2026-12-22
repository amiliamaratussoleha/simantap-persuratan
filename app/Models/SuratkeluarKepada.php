<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratKeluarKepada extends Model
{
    protected $table = 'surat_keluar_kepada';

    protected $fillable = [
        'surat_id',
        'users_id',
        'sudah_dibaca',
        'dibaca_pada',
        'token',
    ];

    // Data surat
    public function surat()
    {
        return $this->belongsTo(SuratKeluar::class, 'surat_id');
    }

    // Pengguna penerima
    public function penerima()
    {
        return $this->belongsTo(User::class, 'users_id');
    }
}

