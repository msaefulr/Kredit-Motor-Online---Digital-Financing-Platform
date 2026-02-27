<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengiriman', function (Blueprint $table) {
            $table->id();
            $table->string('no_invoice');
            $table->dateTime('tgl_kirim');
            $table->dateTime('tgl_terima')->nullable();

            $table->enum('status_kirim', [
                'Sedang Dikirim',
                'Tiba Di Tujuan'
            ]);

            $table->string('nama_kurir');
            $table->string('telpon_kurir');
            $table->string('bukti_foto')->nullable();
            $table->text('keterangan')->nullable();

            $table->foreignId('id_kredit')
                ->constrained('kredit')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengiriman');
    }
};