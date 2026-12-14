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
        Schema::create('eksemplar_buku', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buku_id')
                ->constrained('books')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('rak_id')
                ->constrained('rak_buku')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('kode_barcode', 100)->unique();
            $table->enum('kondisi', ['bagus', 'rusak', 'hilang']);
            $table->enum('status', ['tersedia', 'dipinjam', 'perawatan']);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eksemplar_bukus');
    }
};
