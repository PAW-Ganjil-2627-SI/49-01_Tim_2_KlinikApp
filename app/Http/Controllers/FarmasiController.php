<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tb_pasien')) {
            Schema::create('tb_pasien', function (Blueprint $table) {
                $table->id('id_pasien');
                $table->string('no_rm', 50);
                $table->string('nama', 100);
                $table->string('domisili', 150);
                $table->string('kontak', 30);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('obat')) {
            Schema::create('obat', function (Blueprint $table) {
                $table->id();
                $table->string('kode_obat', 50)->nullable();
                $table->string('nama_obat', 100);
                $table->string('kategori', 100)->nullable();
                $table->string('sediaan', 50)->nullable();
                $table->string('pabrikan', 100)->nullable();
            });
        }

        if (!Schema::hasTable('kategori')) {
            Schema::create('kategori', function (Blueprint $table) {
                $table->id();
                $table->string('nama_kategori', 100);
                $table->text('keterangan')->nullable();
            });
        }

        if (!Schema::hasTable('ruangan')) {
            Schema::create('ruangan', function (Blueprint $table) {
                $table->id();
                $table->string('Nomor', 50)->nullable();
                $table->string('Nama_Ruangan', 100)->nullable();
                $table->string('Jenis_Poli', 100)->nullable();
                $table->string('Lokasi_Gedung', 100)->nullable();
            });
        }

        if (!Schema::hasTable('alat_medis')) {
            Schema::create('alat_medis', function (Blueprint $table) {
                $table->id();
                $table->string('nomor', 50)->nullable();
                $table->string('nama_alat', 100)->nullable();
                $table->integer('jumlah')->nullable();
                $table->string('kondisi', 50)->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pasien');
        Schema::dropIfExists('obat');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('ruangan');
        Schema::dropIfExists('alat_medis');
    }
};