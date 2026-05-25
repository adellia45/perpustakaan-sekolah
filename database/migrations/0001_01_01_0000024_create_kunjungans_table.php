<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('tanggal_masuk');
            $table->time('waktu_masuk');
            $table->enum('alasan_masuk', [
                'Membaca Buku',
                'Meminjam Buku',
                'Mengembalikan Buku',
                'Mengerjakan Tugas',
                'Belajar Kelompok',
                'Lainnya'
            ]);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungans');
    }
};