<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class UserMahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         // Membuat data user
        $user = User::create([
            'name' => 'Amelia Maratus Soleha',
            'email' => 'amiliamaratussoleha@gmail.com',
            'password' => Hash::make('amel012007'),
        ]);

        // Membuat data mahasiswa
        DB::table('mahasiswa')->insert([
            'nim' => '253107050001',
            'nama' => 'Amelia Maratus Soleha',
            'users_id' => $user->id,
            'alamat' => 'Sampang',
            'tgl_lahir' => '2007-11-22',
            'tempat_lahir' => 'Sampang',
            'j_kel' => 'P',
            'no_telp' => '083839296321',
            'foto' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
