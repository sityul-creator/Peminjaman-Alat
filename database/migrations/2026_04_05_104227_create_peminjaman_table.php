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
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('alat_id')->constrained('alat')->onDelete('cascade');
    $table->integer('jumlah');
    $table->date('tanggal_pinjam');
    $table->timestamps();
    $table->date('tanggal_kembali');
    $table->string('status')->default('dipinjam');
    $table->date('tanggal_dikembalikan')->nullable();
    $table->integer('denda')->default(0);
    $table->string('kondisi_barang')->nullable();
    $table->text('catatan')->nullable();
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
