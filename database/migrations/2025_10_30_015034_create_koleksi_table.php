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
        Schema::create('koleksi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_koleksi');
            $table->string('judul_koleksi');
            $table->enum('jenis_koleksi',['Buku Langka','Naskah Kuno','Foto Lama','Karya Ilmiah','Koleksi Digital','Dokumen Lokal']);
            $table->string('pengarang');
            $table->enum('kondisi',['rusak','dipinjam','tersedia']);
            

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('koleksi');
    }
};
