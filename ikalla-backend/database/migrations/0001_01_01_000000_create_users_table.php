<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Users (Multi-Role: admin, pejabat, anggota)
        Schema::create('users', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['admin', 'pejabat', 'anggota'])->default('anggota');
            $table->string('jabatan_organisasi')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // 2. Tabel Master Tahun Angkatan (1986 - 2026+)
        Schema::create('angkatans', function (Blueprint $table) {
            $table->smallInteger('tahun')->primary();
            $table->string('ketua_angkatan')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // 3. Tabel Alumnis (Identitas, Kontak, Pekerjaan, KTA)
        Schema::create('alumnis', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('nomor_anggota')->unique();
            $table->string('nama_lengkap');
            $table->smallInteger('tahun_angkatan')->index();
            $table->foreign('tahun_angkatan')->references('tahun')->on('angkatans')->onDelete('cascade');
            $table->string('konsentrasi_jurusan')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('pekerjaan')->nullable();
            $table->string('instansi_perusahaan')->nullable();
            $table->text('alamat_domisili')->nullable();
            $table->string('kota_domisili')->nullable()->index();
            $table->string('foto')->nullable();
            $table->enum('status_verifikasi', ['pending', 'aktif', 'nonaktif'])->default('pending');
            $table->timestamps();
        });

        // Ubah dari Schema::create('jobs', ...) menjadi:
        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('alumni_id')->constrained('alumnis')->onDelete('cascade');
            $table->string('judul_pekerjaan');
            $table->string('nama_perusahaan');
            $table->string('lokasi');
            $table->enum('tipe_pekerjaan', ['Full-time', 'Part-time', 'Kontrak', 'Proyek']);
            $table->text('deskripsi');
            $table->string('kontak_lamaran');
            $table->date('batas_lamaran')->nullable();
            $table->timestamps();
        });

        // 5. Tabel Agenda & Reuni Akbar
        Schema::create('agendas', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('judul_acara');
            $table->text('deskripsi');
            $table->dateTime('waktu_mulai');
            $table->string('lokasi');
            $table->string('link_pendaftaran')->nullable();
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignUlid('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agendas');
        Schema::dropIfExists('job_vacancies');
        Schema::dropIfExists('alumnis');
        Schema::dropIfExists('angkatans');
        Schema::dropIfExists('users');
        Schema::dropIfExists('sessions');
    }
};