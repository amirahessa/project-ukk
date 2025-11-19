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
        Schema::create('data', function (Blueprint $table) {
             $table->id();
            //membuat field->$tabel->tipedata('field',lenght:00)
            $table->string('kode_buku',)->unique();
            $table->string('judul_buku');
            $table->string('pengarang');
            $table->string('penerbit');
            $table->date('tahun_penerbit');
            $table->enum('kategori',['Novel','Pendidikan','Agama','Anak-anak','Bahasa','Kesehatan','keterampilan']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data');
    }
};
