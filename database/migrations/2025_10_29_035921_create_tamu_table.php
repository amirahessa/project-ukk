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
        Schema::create('tamu', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pengunjung');
            $table->string('kelas');
            $table->date('tanggal_kunjungan');
            $table->enum('keperluan',['Membaca Buku','Mengerjakan Tugas','Meminjam Buku','Mengembalikan Buku','Diskusi','Lainnya']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tamu');
    }
};
