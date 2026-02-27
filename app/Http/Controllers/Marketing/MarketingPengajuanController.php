<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Models\PengajuanKredit;
use Illuminate\Http\Request;

class MarketingPengajuanController extends Controller
{
    public function index(Request $request)
    {
        $query = PengajuanKredit::with('pelanggan.user')->latest();

        if ($request->filled('status')) {
            $query->where('status_pengajuan', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('pelanggan.user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $pengajuans = $query->paginate(10)->withQueryString();

        return view('marketing.pengajuan.index', compact('pengajuans'));
    }

    public function show(PengajuanKredit $pengajuanKredit)
    {
        $pengajuanKredit->load(['pelanggan.user', 'motor.jenisMotor', 'jenisCicilan']);
        return view('marketing.pengajuan.show', compact('pengajuanKredit'));
    }

    public function updateStatus(Request $request, PengajuanKredit $pengajuanKredit)
    {
        $allowedStatuses = ['Diproses', 'Bermasalah', 'Dibatalkan Penjual'];

        $request->validate([
            'status_pengajuan' => 'required|in:' . implode(',', $allowedStatuses),
        ], [
            'status_pengajuan.in' => 'Marketing hanya diperbolehkan mengubah status ke: Diproses, Bermasalah, atau Dibatalkan Penjual.'
        ]);

        $pengajuanKredit->update([
            'status_pengajuan' => $request->status_pengajuan,
        ]);

        return redirect()->back()->with('success', 'Status pengajuan berhasil diperbarui.');
    }
}
