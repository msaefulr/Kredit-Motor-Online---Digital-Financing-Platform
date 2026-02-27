<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Kredit;
use App\Models\Pelanggan;
use Illuminate\Http\Request;

class KreditController extends Controller
{
    public function index(Request $request)
    {
        $email = $request->user()->email;

        $pelanggan = Pelanggan::where('email', $email)->first();

        $items = Kredit::query()
            ->with(['pengajuanKredit.motor.jenis', 'pengajuanKredit.jenisCicilan', 'pengajuanKredit.asuransi'])
            ->when($pelanggan, fn($q) => $q->whereHas('pengajuanKredit', fn($qq) => $qq->where('id_pelanggan', $pelanggan->id)))
            ->latest()
            ->paginate(10);

        return view('pelanggan.kredit.index', compact('items', 'pelanggan'));
    }

    public function show(Request $request, Kredit $kredit)
    {
        $email = $request->user()->email;
        $pelanggan = Pelanggan::where('email', $email)->firstOrFail();

        // security: pastikan kredit ini milik pelanggan login
        $kredit->load([
            'pengajuanKredit',
            'pengajuanKredit.motor.jenis',
            'pengajuanKredit.jenisCicilan',
            'pengajuanKredit.asuransi',
            'angsurans' => fn($q) => $q->orderBy('angsuran_ke')
        ]);

        if (!$kredit->pengajuanKredit || $kredit->pengajuanKredit->id_pelanggan !== $pelanggan->id) {
            abort(403, 'Akses ditolak.');
        }

        return view('pelanggan.kredit.show', compact('kredit', 'pelanggan'));
    }
}