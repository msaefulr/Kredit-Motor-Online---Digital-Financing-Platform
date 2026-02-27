<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('kredit', function (Blueprint $table) {
            // id_metode_bayar tadinya wajib -> kita bikin nullable supaya bisa auto-generate kredit saat "Diterima"
            $table->foreignId('id_metode_bayar')->nullable()->change();

            // tgl_selesai_kredit juga seringnya belum final (misal kredit macet/ubah tenor),
            // tapi kalau kamu mau tetap wajib, boleh dihapus baris ini.
            $table->date('tgl_selesai_kredit')->nullable()->change();

            // sisa_kredit biar enak: default 0 kalau tidak diisi (opsional)
            // kalau mau, uncomment:
            // $table->double('sisa_kredit')->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('kredit', function (Blueprint $table) {
            $table->foreignId('id_metode_bayar')->nullable(false)->change();
            $table->date('tgl_selesai_kredit')->nullable(false)->change();
        });
    }
};