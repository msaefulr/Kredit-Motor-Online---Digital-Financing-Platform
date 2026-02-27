<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Angsuran;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AngsuranBayarController extends Controller
{
    public function store(Request $request, Angsuran $angsuran)
    {
        $data = $request->validate([
            'bukti_bayar' => ['required','file','mimes:jpg,jpeg,png,webp,pdf','max:4096'],
            'keterangan' => ['nullable','string','max:500'],
        ]);

        // pastikan angsuran ini milik pelanggan login
        $email = $request->user()->email;
        $pelanggan = Pelanggan::where('email', $email)->firstOrFail();

        $angsuran->load('kredit.pengajuanKredit');

        if (
            !$angsuran->kredit ||
            !$angsuran->kredit->pengajuanKredit ||
            $angsuran->kredit->pengajuanKredit->id_pelanggan !== $pelanggan->id
        ) {
            abort(403, 'Akses ditolak.');
        }

        // hanya boleh upload kalau belum lunas
        if ($angsuran->status_angsuran === 'Lunas') {
            return back()->withErrors(['bukti_bayar' => 'Angsuran ini sudah Lunas.'])->withInput();
        }

        // hapus bukti lama jika ada (biar gak numpuk)
        if ($angsuran->url_bukti_bayar) {
            Storage::disk('public')->delete($angsuran->url_bukti_bayar);
        }

        $path = $request->file('bukti_bayar')->store('angsuran/bukti', 'public');

        $angsuran->update([
            'url_bukti_bayar' => $path,
            'keterangan' => $data['keterangan'] ?? null,
            'status_angsuran' => 'Menunggu Konfirmasi',
            'tgl_bayar' => now()->toDateString(),
        ]);

        return redirect()->route('pelanggan.kredit.show', $angsuran->kredit_id ?? $angsuran->id_kredit)
            ->with('success', 'Bukti bayar berhasil diupload. Menunggu konfirmasi admin.');
    }
}