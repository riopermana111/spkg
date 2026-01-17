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
        // TABEL USERS (AKUN LOGIN)
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // nama akun (bisa nama lengkap)
            $table->string('name');

            // username untuk login (bisa diisi NIS/NIP atau username custom)
            $table->string('login_id')->unique();

            // role: admin, siswa, guru, kepsek
            $table->string('role')->default('siswa')->index();

            // password login
            $table->string('password');

            // status akun
            $table->boolean('is_active')->default(true);

            $table->rememberToken();
            $table->timestamps();
        });

        // TABEL SISWA
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('nis')->unique();
            $table->string('nama_lengkap');
            $table->string('jenis_kelamin')->nullable(); // 'L' / 'P'
            $table->string('kelas')->nullable();         // sementara string, nanti bisa bikin tabel kelas sendiri

            $table->text('alamat')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('no_hp')->nullable();

            $table->timestamps();
        });

        // TABEL GURU
        Schema::create('guru', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('nip')->unique();
            $table->string('nama_lengkap');
            $table->string('jenis_kelamin')->nullable();
            $table->json('pengampu_mata_pelajaran')->nullable();  // JSON

            $table->text('alamat')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('no_hp')->nullable();

            $table->timestamps();
        });



        // TABEL ADMIN
        Schema::create('admin', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('nama_lengkap');
            $table->string('jabatan')->nullable(); // contoh: 'Operator', 'Staf TU'

            $table->timestamps();
        });

        // TABEL KEPSEK
        // Schema::create('kepsek', function (Blueprint $table) {
        //     $table->id();
        //     $table->foreignId('user_id')
        //         ->constrained('users')
        //         ->cascadeOnDelete();

        //     $table->string('nama_lengkap');
        //     $table->string('nip')->nullable();
        //     $table->string('periode_jabatan')->nullable(); // contoh: '2024–2028'

        //     $table->timestamps();
        // });

        // OPTIONAL: kalau kamu nggak pakai reset password via email, tabel ini sebenarnya bisa di-skip
        // Schema::create('password_reset_tokens', function (Blueprint $table) {
        //     // karena kita pakai username, bukan email
        //     $table->string('username')->primary();
        //     $table->string('token');
        //     $table->timestamp('created_at')->nullable();
        // });

        // TABEL SESSIONS (default dari Laravel)
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // drop yang pakai foreign key dulu
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('kepsek');
        Schema::dropIfExists('admin');
        Schema::dropIfExists('guru');
        Schema::dropIfExists('siswa');
        Schema::dropIfExists('users');
    }
};
