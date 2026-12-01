<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemasukans', function (Blueprint $table) {
            $table->id();

            // Relasi ke transaksi barang keluar (otomatis dari penjualan)
            $table->foreignId('barang_keluar_id')
                ->nullable()
                ->constrained('barang_keluars')
                ->cascadeOnUpdate()
                ->cascadeOnDelete()
                ->unique();

            $table->string('jenis_pemasukan', 50);
            $table->string('nama_pemasukan');
            $table->decimal('nominal', 15, 2);
            $table->date('tanggal');
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemasukans');
    }
};
