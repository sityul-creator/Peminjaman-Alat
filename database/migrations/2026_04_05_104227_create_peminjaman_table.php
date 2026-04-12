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
    Schema::create('peminjaman', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users');
        $table->foreignId('alat_id')->constrained('alat');

        $table->integer('jumlah');
        $table->date('tanggal_pinjam');
        $table->date('tanggal_kembali');

        // 🔥 TAMBAHAN PENTING
        $table->timestamp('tanggal_dikembalikan')->nullable();
        $table->timestamp('tanggal_real_kembali')->nullable(); // ✅ waktu disetujui petugas

        $table->integer('denda')->default(0);

        // kondisi dari sistem (hasil final petugas)
        $table->string('kondisi_barang')->nullable();

        // kondisi dari peminjam (laporan awal)
        $table->string('catatan_peminjam')->nullable(); // ✅ WAJIB

        $table->text('catatan')->nullable();

        // status alur lengkap
        // ✅ PERBAIKAN (HANYA KOMENTAR BIAR JELAS)
            $table->string('status')->default('pending');
            // pending → dipinjam → proses_kembali → selesai / ditolak

            $table->timestamps();
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
