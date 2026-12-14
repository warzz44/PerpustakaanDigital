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
        Schema::create('detail_pengembalian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengembalian_id')
                ->constrained('pengembalian')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('detail_peminjaman_id')
                ->constrained('detail_peminjaman')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->enum('status_penyelesaian', [
                'dikembalikan baik',
                'dikembalikan rusak',
                'dinyatakan hilang',
            ]);
            $table->text('catatan_kondisi')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pengembalians');
    }
};
