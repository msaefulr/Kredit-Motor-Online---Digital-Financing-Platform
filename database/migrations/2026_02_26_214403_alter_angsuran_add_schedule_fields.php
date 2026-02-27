<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('angsuran', function (Blueprint $table) {
            // jadwal jatuh tempo
            $table->date('tgl_jatuh_tempo')->after('id_kredit');

            // tgl_bayar tadinya wajib -> jadwal belum tentu dibayar
            $table->date('tgl_bayar')->nullable()->change();

            // status pembayaran angsuran
            $table->enum('status_angsuran', ['Belum Bayar', 'Menunggu Konfirmasi', 'Lunas', 'Ditolak'])
                ->default('Belum Bayar')
                ->after('total_bayar');

            // bukti bayar (upload)
            $table->string('url_bukti_bayar')->nullable()->after('status_angsuran');
        });
    }

    public function down(): void
    {
        Schema::table('angsuran', function (Blueprint $table) {
            $table->dropColumn('tgl_jatuh_tempo');
            $table->dropColumn('status_angsuran');
            $table->dropColumn('url_bukti_bayar');

            // kembalikan tgl_bayar jadi wajib
            $table->date('tgl_bayar')->nullable(false)->change();
        });
    }
};