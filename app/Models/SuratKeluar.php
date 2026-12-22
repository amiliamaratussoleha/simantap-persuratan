<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    protected $table = 'surat_keluar';

    protected $fillable = [
    'users_id',
    'perihal',
    'isi_surat',
    'status',
    'status_persetujuan',
    'diproses_oleh',
    'tanggal_diproses',
    'catatan_persetujuan'
    ];

    // Pengguna yang mengirim surat
    public function pengirim()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    // Daftar penerima surat
    public function kepada()
    {
        return $this->hasMany(SuratKeluarKepada::class, 'surat_id');
    }

    // Daftar lampiran surat
    public function lampiran()
    {
        return $this->hasMany(SuratKeluarLampiran::class, 'surat_id');
    }

    public function petugasPemroses()
{
    return $this->belongsTo(User::class, 'diproses_oleh');
}
}

