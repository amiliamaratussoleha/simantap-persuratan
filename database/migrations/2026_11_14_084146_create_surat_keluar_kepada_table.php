
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_keluar_kepada', function (Blueprint $table) {
            $table->id();

            $table->foreignId('surat_id')
                  ->constrained('surat_keluar')
                  ->cascadeOnDelete();

            $table->foreignId('users_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->unique(['surat_id', 'users_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_keluar_kepada');
    }
};
