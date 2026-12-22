<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        Schema::create('pegawai', function (Blueprint $table) {
            $table->id();

            $table->string('nip')->unique();

            // Relasi ke tabel users
            $table->foreignId('users_id')->constrained('users');

            // Relasi ke tabel jabatan
            $table->foreignId('jabatan_id')
              ->constrained('jabatan')
              ->restrictOnDelete();

            $table->text('alamat');

            $table->enum('j_kel', ['L', 'P']);

            $table->string('no_telp', 20);

            $table->timestamps();

            // Satu akun hanya boleh terhubung ke satu data pegawai
            $table->unique('users_id');
        });
    
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
