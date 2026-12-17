<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('karyawan', function (Blueprint $table) {
            $table->id();
            $table->string('nip', 20)->unique();
            $table->string('nama', 100);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->date('tanggal_lahir');
            $table->string('no_hp', 20)->nullable();
            $table->string('email', 100)->unique();
            $table->text('alamat')->nullable();
            $table->date('tanggal_masuk');
            $table->enum('status_kerja', ['Tetap', 'Kontrak', 'Harian']);
            $table->foreignId('departemen_id')->constrained('departemen')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('jabatan_id')->constrained('jabatan')
                  ->cascadeOnUpdate()->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('karyawan');
    }
};