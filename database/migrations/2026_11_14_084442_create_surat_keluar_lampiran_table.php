
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_keluar_lampiran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('surat_id')
                  ->constrained('surat_keluar')
                  ->cascadeOnDelete();

            $table->string('lampiran');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_keluar_lampiran');
    }
};
