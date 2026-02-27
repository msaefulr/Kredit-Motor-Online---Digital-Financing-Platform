<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Models\Angsuran;
use Illuminate\Http\Request;

class MarketingAngsuranController extends Controller
{
    public function monitoring()
    {
        $angsurans = Angsuran::with(['kredit.pengajuanKredit.pelanggan.user'])
            ->whereIn('status_angsuran', ['Menunggu Konfirmasi', 'Ditolak'])
            ->latest()
            ->paginate(10);

        return view('marketing.angsuran.monitoring', compact('angsurans'));
    }
}
