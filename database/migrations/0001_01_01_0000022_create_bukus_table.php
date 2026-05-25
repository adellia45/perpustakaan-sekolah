<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukus', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('penulis');
            $table->string('penerbit');
            $table->year('tahun');
            $table->string('isbn')->unique();
            $table->integer('jumlah')->default(1);
            $table->integer('jumlah_tersedia')->default(1);
            $table->foreignId('kategori_id')->constrained()->onDelete('cascade');
            $table->string('cover')->default('no-cover.jpg');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};