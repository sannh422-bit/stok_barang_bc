<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel yang menggunakan fitur Sampah.
     */
    private array $tables = [
        'barangs',
        'kategoris',
        'suppliers',
        'barang_masuks',
        'barang_keluars',
        'barang_rusaks',
        'modals',
        'pemasukans',
        'pengeluarans',
        'users',
    ];

    /**
     * Menambahkan kolom deleted_at.
     */
    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    /**
     * Menghapus kolom deleted_at jika migration di-rollback.
     */
    public function down(): void
    {
        foreach ($this->tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};