<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kuesioner_pertanyaan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('periode_id')
                ->constrained('periode')
                ->cascadeOnDelete();

            $table->string('kode')->nullable();     // opsional: "Q1", "Q2"
            $table->text('teks_pertanyaan');        // isi pertanyaan
            $table->unsignedInteger('urutan')->default(1); // buat sorting tampil

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kuesioner_pertanyaan');
    }
};
