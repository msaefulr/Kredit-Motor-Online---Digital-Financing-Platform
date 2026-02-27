<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Angsuran;
use App\Models\Kredit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AngsuranAdminController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $items = Angsuran::query()
            ->with(['kredit.pengajuanKredit.pelanggan', 'kredit.pengajuanKredit.motor'])
            ->when($status, fn($q) => $q->where('status_angsuran', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statusOptions = ['Belum Bayar', 'Menunggu Konfirmasi', 'Lunas', 'Ditolak'];

        return view('admin.angsuran.index', compact('items', 'statusOptions', 'status'));
    }

    public function show(Angsuran $angsuran)
    {
        $angsuran->load([
            'kredit',
            'kredit.pengajuanKredit',
            'kredit.pengajuanKredit.pelanggan',
            'kredit.pengajuanKredit.motor.jenis',
        ]);

        return view('admin.angsuran.show', compact('angsuran'));
    }

    public function approve(Request $request, Angsuran $angsuran)
    {
        $data = $request->validate([
            'keterangan' => ['nullable','string','max:500'],
        ]);

        DB::transaction(function () use ($angsuran, $data) {
            $angsuran->refresh();
            $angsuran->load('kredit');

            // jangan double approve
            if ($angsuran->status_angsuran === 'Lunas') {
                return;
            }

            // hanya boleh approve kalau bukti ada & status menunggu
            if ($angsuran->status_angsuran !== 'Menunggu Konfirmasi') {
                return;
            }

            $angsuran->update([
                'status_angsuran' => 'Lunas',
                'keterangan' => $data['keterangan'] ?? $angsuran->keterangan,
            ]);

            $kredit = $angsuran->kredit;
            if (!$kredit) return;

            // Kurangi sisa_kredit (nominal)
            $sisaBaru = (float) $kredit->sisa_kredit - (float) $angsuran->total_bayar;
            if ($sisaBaru < 0) $sisaBaru = 0;

            $kreditUpdate = [
                'sisa_kredit' => $sisaBaru,
            ];

            if ($sisaBaru <= 0) {
                $kreditUpdate['status_kredit'] = 'Lunas';
                $kreditUpdate['keterangan_status_kredit'] = 'Kredit lunas (otomatis).';
                $kreditUpdate['tgl_selesai_kredit'] = now()->toDateString();
            } else {
                $kreditUpdate['status_kredit'] = 'Dicicil';
            }

            $kredit->update($kreditUpdate);
        });

        return redirect()->route('admin.angsuran.show', $angsuran)->with('success', 'Angsuran di-approve & kredit diperbarui.');
    }

    public function reject(Request $request, Angsuran $angsuran)
    {
        $data = $request->validate([
            'keterangan' => ['nullable','string','max:500'],
        ]);

        // reject tidak mengubah sisa_kredit
        if ($angsuran->status_angsuran === 'Lunas') {
            return back()->withErrors(['keterangan' => 'Angsuran sudah Lunas, tidak bisa ditolak.']);
        }

        $angsuran->update([
            'status_angsuran' => 'Ditolak',
            'keterangan' => $data['keterangan'] ?? $angsuran->keterangan,
        ]);

        return redirect()->route('admin.angsuran.show', $angsuran)->with('success', 'Angsuran ditolak.');
    }
}