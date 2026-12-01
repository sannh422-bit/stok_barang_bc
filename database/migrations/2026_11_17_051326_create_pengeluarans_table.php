
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengeluarans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('barang_masuk_id')
                ->nullable()
                ->constrained('barang_masuks')
                ->cascadeOnUpdate()
                ->cascadeOnDelete()
                ->unique();

            $table->string('jenis_pengeluaran', 50);
            $table->string('nama_pengeluaran');
            $table->decimal('nominal', 15, 2);
            $table->date('tanggal');
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengeluarans');
    }
};
