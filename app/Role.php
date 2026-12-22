<?php

namespace App;

enum Role: string
{
    case Admin = 'admin';
    case Mahasiswa = 'mahasiswa';
    case Petugas = 'petugas';
    case Dosen = 'dosen';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Mahasiswa => 'Mahasiswa',
            self::Petugas => 'Petugas Persuratan',
            self::Dosen => 'Dosen',
        };
    }
}