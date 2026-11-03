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
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->id('id_kegiatan');
            $table->string('nama_kegiatan', 200);
            $table->text('deskripsi')->nullable();
            $table->string('kategori', 100)->nullable()->default('Seminar/Workshop');
            $table->date('tanggal_kegiatan');
            $table->time('waktu_mulai');
            $table->time('waktu_selesai');
            $table->string('lokasi_nama', 150)->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->integer('radius_meter')->default(100);
            $table->integer('kuota_peserta')->default(200);
            $table->string('qr_token', 255)->unique();
            $table->string('totp_secret', 64)->nullable();
            $table->boolean('is_dinamis')->default(true);
            $table->foreignId('id_panitia')->constrained('users')->onDelete('cascade');
            $table->enum('status_kegiatan', ['aktif', 'selesai', 'dibatalkan'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kegiatan');
    }
};

