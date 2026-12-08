<?php

namespace Tests\Concerns;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

trait BuildsSqliteTestSchema
{
    protected function buildSqliteSchema(): void
    {
        Schema::dropAllTables();

        Schema::create('master_unit_kerjas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_unit');
            $table->text('deskripsi')->nullable();
            $table->string('jenis_lembur')->default('dibayar');
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nik')->unique();
            $table->string('username')->nullable()->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('nomor_whatsapp')->nullable();
            $table->string('role')->default('staf');
            $table->unsignedBigInteger('unit_kerja_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('foto_profil')->nullable();
            $table->integer('saldo_awal_lembur_menit')->default(0);
            $table->text('keterangan_saldo_lembur')->nullable();
            $table->timestamp('updated_saldo_lembur_at')->nullable();
            $table->unsignedBigInteger('updated_saldo_lembur_by')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->morphs('tokenable');
            $table->text('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('pengaturan_aplikasis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_instansi')->default('RSKB Ropanasuri');
            $table->string('tagline')->nullable();
            $table->string('logo')->nullable();
            $table->string('splash_bg')->nullable();
            $table->string('splash_bg_color')->nullable();
            $table->string('latitude')->default('-0.9471');
            $table->string('longitude')->default('100.3511');
            $table->integer('radius_meter')->default(100);
            $table->timestamps();
        });

        Schema::create('pengaturan_payrolls', function (Blueprint $table) {
            $table->id();
            $table->decimal('potongan_terlambat_per_menit', 10, 2)->default(0);
            $table->decimal('uang_lembur_per_jam', 10, 2)->default(0);
            $table->integer('tanggal_cut_off_mulai')->default(24);
            $table->integer('tanggal_cut_off_selesai')->default(23);
            $table->timestamps();
        });

        Schema::create('master_shifts', function (Blueprint $table) {
            $table->id();
            $table->string('nama_shift');
            $table->string('jam_masuk');
            $table->string('jam_pulang');
            $table->integer('toleransi_terlambat_menit')->default(5);
            $table->unsignedBigInteger('unit_kerja_id')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('master_moduls', function (Blueprint $table) {
            $table->id();
            $table->string('kode_modul', 50)->unique();
            $table->string('nama_modul', 100);
            $table->timestamps();
        });

        Schema::create('akses_users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('modul_id');
            $table->timestamps();
        });

        Schema::create('libur_nasionals', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->unique();
            $table->string('nama');
            $table->string('jenis', 20)->default('nasional');
            $table->timestamps();
        });

        Schema::create('jadwal_rosters', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('shift_id')->nullable();
            $table->date('tanggal_dinas');
            $table->integer('sesi')->default(1);
            $table->string('custom_nama_shift')->nullable();
            $table->string('custom_jam_masuk')->nullable();
            $table->string('custom_jam_pulang')->nullable();
            $table->timestamps();
        });

        Schema::create('log_absensis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('roster_id')->nullable();
            $table->date('tanggal_dinas')->nullable();
            $table->dateTime('waktu_masuk')->nullable();
            $table->dateTime('waktu_pulang')->nullable();
            $table->decimal('latitude_masuk', 10, 8)->nullable();
            $table->decimal('longitude_masuk', 11, 8)->nullable();
            $table->decimal('latitude_pulang', 10, 8)->nullable();
            $table->decimal('longitude_pulang', 11, 8)->nullable();
            $table->string('foto_masuk')->nullable();
            $table->string('foto_pulang')->nullable();
            $table->string('ip_address_masuk')->nullable();
            $table->string('ip_address_pulang')->nullable();
            $table->string('jenis_absen')->nullable();
            $table->integer('menit_terlambat')->default(0);
            $table->string('status_kehadiran')->nullable();
            $table->integer('durasi_kerja')->nullable();
            $table->timestamps();
        });

        Schema::create('log_lemburs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('jenis_lembur')->nullable();
            $table->dateTime('waktu_mulai_lembur')->nullable();
            $table->dateTime('waktu_selesai_lembur')->nullable();
            $table->decimal('total_jam_lembur', 8, 2)->nullable();
            $table->string('status_validasi')->default('Pending');
            $table->text('keterangan')->nullable();
            $table->text('alasan_lembur')->nullable();
            $table->decimal('latitude_masuk', 10, 8)->nullable();
            $table->decimal('longitude_masuk', 11, 8)->nullable();
            $table->decimal('latitude_keluar', 10, 8)->nullable();
            $table->decimal('longitude_keluar', 11, 8)->nullable();
            $table->string('foto_masuk')->nullable();
            $table->string('foto_keluar')->nullable();
            $table->decimal('accuracy_masuk', 8, 2)->nullable();
            $table->boolean('is_mock_masuk')->default(false);
            $table->unsignedBigInteger('divalidasi_oleh')->nullable();
            $table->timestamp('divalidasi_pada')->nullable();
            $table->string('catatan_validasi')->nullable();
            $table->timestamps();
        });

        Schema::create('pengambilan_lemburs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->date('tanggal_dinas');
            $table->string('tipe_pengambilan');
            $table->integer('durasi_menit');
            $table->text('keterangan')->nullable();
            $table->string('status_validasi')->default('Pending');
            $table->unsignedBigInteger('divalidasi_oleh')->nullable();
            $table->timestamp('divalidasi_pada')->nullable();
            $table->string('catatan_validasi')->nullable();
            $table->timestamps();
        });

        Schema::create('unit_kerja_users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('master_unit_kerja_id');
            $table->timestamps();
        });
    }
}
