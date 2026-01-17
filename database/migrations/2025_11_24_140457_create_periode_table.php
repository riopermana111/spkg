<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('periode', function (Blueprint $table) {
            $table->id();

            $table->string('nama');           // misal: "2024/2025 Ganjil"
            $table->string('tahun_ajaran');   // misal: "2024/2025"

            $table->enum('semester', ['ganjil', 'genap']); // cuma 2 ini
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();

            $table->boolean('is_aktif')->default(false); // periode aktif buat kuesioner

            $table->timestamps();

            $table->unique(['tahun_ajaran', 'semester']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periode');
    }
};