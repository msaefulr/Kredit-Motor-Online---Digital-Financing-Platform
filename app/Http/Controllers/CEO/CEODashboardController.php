<?php

namespace App\Http\Controllers\CEO;

use App\Http\Controllers\Controller;
use App\Models\Kredit;
use App\Models\Angsuran;
use App\Models\PengajuanKredit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CEODashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'dicicil' => Kredit::where('status_kredit', 'Dicicil')->count(),
            'macet' => Kredit::where('status_kredit', 'Macet')->count(),
            'lunas' => Kredit::where('status_kredit', 'Lunas')->count(),
            'omzet' => Angsuran::where('status_angsuran', 'Lunas')->sum('total_bayar'),
            'sisa_kredit' => Kredit::where('status_kredit', 'Dicicil')->sum('sisa_kredit'),
        ];

        // Chart data: Pengajuan per bulan (12 bulan terakhir)
        $chartData = PengajuanKredit::select(
            DB::raw('count(*) as count'),
            DB::raw("DATE_FORMAT(created_at, '%M %Y') as month"),
            DB::raw('max(created_at) as date')
        )
            ->groupBy('month')
            ->orderBy('date', 'asc')
            ->limit(12)
            ->get();

        return view('ceo.dashboard', compact('stats', 'chartData'));
    }

    public function report(Request $request)
    {
        $query = Kredit::with(['pengajuanKredit.pelanggan.user', 'pengajuanKredit.motor'])->latest();

        if ($request->filled('status')) {
            $query->where('status_kredit', $request->status);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_kredit', [$request->start_date, $request->end_date]);
        }

        $kredits = $query->paginate(10)->withQueryString();

        return view('ceo.report', compact('kredits'));
    }
}
