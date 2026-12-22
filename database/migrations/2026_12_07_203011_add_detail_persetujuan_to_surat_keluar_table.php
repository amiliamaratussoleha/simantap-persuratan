<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_keluar', function (Blueprint $table) {
            $table->foreignId('diproses_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('tanggal_diproses')->nullable();

            $table->text('catatan_persetujuan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('surat_keluar', function (Blueprint $table) {
            $table->dropForeign(['diproses_oleh']);
            $table->dropColumn([
                'diproses_oleh',
                'tanggal_diproses',
                'catatan_persetujuan'
            ]);
        });
    }
};