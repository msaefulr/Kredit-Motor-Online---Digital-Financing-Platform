<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Models\PengajuanKredit;
use App\Models\Angsuran;
use Illuminate\Http\Request;

class MarketingDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => PengajuanKredit::count(),
            'menunggu' => PengajuanKredit::where('status_pengajuan', 'Menunggu')->count(),
            'diproses' => PengajuanKredit::where('status_pengajuan', 'Diproses')->count(),
            'bermasalah' => PengajuanKredit::where('status_pengajuan', 'Bermasalah')->count(),
            'dibatalkan' => PengajuanKredit::where('status_pengajuan', 'Dibatalkan Penjual')->count(),
            'diterima' => PengajuanKredit::where('status_pengajuan', 'Diterima')->count(),
        ];

        $angsuranStats = [
            'menunggu' => Angsuran::where('status_angsuran', 'Menunggu Konfirmasi')->count(),
        ];

        return view('marketing.dashboard', compact('stats', 'angsuranStats'));
    }
}
