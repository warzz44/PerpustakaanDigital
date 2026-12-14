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
        Schema::create('denda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('detail_pengembalian_id')
                ->constrained('detail_pengembalian')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->enum('jenis_denda', ['terlambat', 'rusak', 'hilang']);
            $table->decimal('jumlah_dibayar', 10, 2)->default(0.00);
            $table->integer('nominal_total');
            $table->enum('status_pembayaran', ['belum lunas', 'sebagian', 'lunas'])->default('belum lunas');
            $table->timestamp('tgl_pembayaran')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dendas');
    }
};
