<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class jabatanModel extends Model
{
    //
    protected $table = 'jabatan';

    protected $fillable = [
        'nama_jabatan',
    ];

    // Relasi ke tabel pegawai
    public function pegawai()
    {
        return $this->hasMany(pegawaiModel::class, 'jabatan_id');
    }
}
