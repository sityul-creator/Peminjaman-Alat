<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('alat_id')->constrained('alat');

            $table->integer('jumlah');

            // 🔥 TAMBAHAN BARU (WAJIB BUAT FITUR KAMU)
            $table->integer('jumlah_baik')->default(0);
            $table->integer('jumlah_rusak')->default(0);

            // 🔥 TAMBAHAN INI (JANGAN SAMPE KETINGGALAN)
            $table->integer('jumlah_kembali')->nullable();
            $table->integer('jumlah_hilang')->default(0);

            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');

            $table->timestamp('tanggal_dikembalikan')->nullable();
            $table->timestamp('tanggal_real_kembali')->nullable();

            $table->integer('denda')->default(0);

            // hasil final dari petugas
            $table->string('kondisi_barang')->nullable();

            // laporan dari peminjam
            $table->string('catatan_peminjam')->nullable();

            $table->text('catatan')->nullable();

            // status alur
            $table->string('status')->default('pending');
            // pending → dipinjam → proses_kembali → selesai / ditolak

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
