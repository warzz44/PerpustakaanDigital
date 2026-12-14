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
       Schema::create('ebooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buku_id')
                ->nullable()
                ->constrained('books')
                ->cascadeOnUpdate()
                ->nullOnDelete();
            $table->string('file_ebooks', 255);
            $table->enum('format_file', ['pdf', 'epub', 'mobi']);
            $table->decimal('ukuran file', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eboks');
    }
};
