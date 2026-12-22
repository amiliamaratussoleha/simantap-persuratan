<?php

namespace App\Models;

use App\Models\User;    
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class mahasiswaModel extends Model
{
    protected $table = 'mahasiswa';

    protected $fillable = [
        'users_id',
        'nim',
        'alamat',
        'tgl_lahir',
        'tempat_lahir',
        'j_kel',
        'no_telp',
        'foto',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'users_id');
    }
}

