<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('karyawan_sertifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawan')->cascadeOnDelete();
            $table->foreignId('sertifikasi_id')->constrained('sertifikasi')->cascadeOnDelete();
            $table->string('no_sertifikat', 50);
            $table->date('tanggal_terbit');
            $table->date('tanggal_kadaluarsa')->nullable();
            $table->timestamps();
            $table->unique(['karyawan_id', 'sertifikasi_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karyawan_sertifikasi');
    }
};