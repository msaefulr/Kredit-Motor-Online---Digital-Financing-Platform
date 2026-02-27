<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('motor', function (Blueprint $table) {
            $table->id();
            $table->string('nama_motor');

            $table->foreignId('id_jenis')
                ->constrained('jenis_motor')
                ->cascadeOnDelete();

            $table->integer('harga_jual');
            $table->text('deskripsi_motor');
            $table->string('warna');
            $table->string('kapasitas_mesin');
            $table->string('tahun_produksi');

            $table->string('foto1')->nullable();
            $table->string('foto2')->nullable();
            $table->string('foto3')->nullable();

            $table->integer('stok');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('motor');
    }
};