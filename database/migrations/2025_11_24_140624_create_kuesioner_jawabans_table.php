<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kuesioner_jawaban', function (Blueprint $table) {
            $table->id();

            $table->foreignId('periode_id')
                ->constrained('periode')
                ->cascadeOnDelete();

            $table->foreignId('pertanyaan_id')
                ->constrained('kuesioner_pertanyaan')
                ->cascadeOnDelete();

            // siapa yang menjawab (siswa):
            $table->foreignId('siswa_id')
                ->constrained('siswa')
                ->cascadeOnDelete();

            // opsional: menilai guru tertentu
            $table->foreignId('guru_id')
                ->nullable()
                ->constrained('guru')
                ->nullOnDelete();

            $table->text('jawaban_teks'); // JAWABAN DALAM BENTUK TEKS

            $table->timestamps();

            // supaya 1 siswa hanya 1x jawab tiap pertanyaan pada periode tsb (opsional)
            $table->unique(
                ['periode_id', 'pertanyaan_id', 'siswa_id', 'guru_id'],
                'uniq_kues_jawaban'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kuesioner_jawaban');
    }
};
