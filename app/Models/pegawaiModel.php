<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pegawaiModel extends Model
{
    //
    protected $table = 'pegawai';

    protected $fillable = [
        'nip',
        'users_id',
        'jabatan_id',
        'alamat',
        'j_kel',
        'no_telp',
    ];

    // Relasi ke tabel users
    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    // Relasi ke tabel jabatan
    public function jabatan()
    {
        return $this->belongsTo(jabatanModel::class, 'jabatan_id'); 
    }
}
