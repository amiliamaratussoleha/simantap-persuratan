<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
        ];
    }

    public function hasRole(Role $role): bool
    {
        return $this->role === $role;
    }

    public function mahasiswa()
    {
        return $this->hasOne(MahasiswaModel::class, 'users_id');
    }

    public function pegawai()
    {
        return $this->hasOne(PegawaiModel::class, 'users_id');
    }

    public function suratKeluar()
    {
        return $this->hasMany(SuratKeluar::class, 'users_id');
    }

    public function suratDiterima()
    {
        return $this->hasMany(SuratKeluarKepada::class, 'users_id');
    }
}
