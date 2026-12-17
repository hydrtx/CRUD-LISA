<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_karyawan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->unique()
                  ->constrained('karyawan')->cascadeOnDelete();
            $table->string('no_ktp', 16)->unique();
            $table->string('npwp', 20)->nullable();
            $table->string('no_bpjs', 20)->nullable();
            $table->string('nama_bank', 50)->nullable();
            $table->string('no_rekening', 30)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_karyawan');
    }
};