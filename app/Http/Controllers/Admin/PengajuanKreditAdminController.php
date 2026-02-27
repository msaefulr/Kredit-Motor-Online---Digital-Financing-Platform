<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanKredit;
use App\Models\Kredit;
use App\Models\Angsuran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengajuanKreditAdminController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $q = $request->query('q');

        $items = PengajuanKredit::query()
            ->with(['pelanggan', 'motor.jenis', 'jenisCicilan', 'asuransi'])
            ->when($status, fn($query) => $query->where('status_pengajuan', $status))
            ->when($q, function ($query) use ($q) {
                $query->whereHas('pelanggan', function ($sub) use ($q) {
                    $sub->where('nama_pelanggan', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('no_telp', 'like', "%{$q}%");
                })->orWhereHas('motor', function ($sub) use ($q) {
                    $sub->where('nama_motor', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statusOptions = [
            'Menunggu Konfirmasi',
            'Diproses',
            'Dibatalkan Pembeli',
            'Dibatalkan Penjual',
            'Bermasalah',
            'Diterima',
        ];

        return view('admin.pengajuan-kredit.index', compact('items', 'statusOptions', 'status', 'q'));
    }

    public function show(PengajuanKredit $pengajuanKredit)
    {
        $pengajuanKredit->load([
            'pelanggan',
            'motor.jenis',
            'jenisCicilan',
            'asuransi',
            'kredit.metodeBayar',
        ]);

        $statusOptions = [
            'Menunggu Konfirmasi',
            'Diproses',
            'Dibatalkan Pembeli',
            'Dibatalkan Penjual',
            'Bermasalah',
            'Diterima',
        ];

        return view('admin.pengajuan-kredit.show', compact('pengajuanKredit', 'statusOptions'));
    }

    public function updateStatus(Request $request, PengajuanKredit $pengajuanKredit)
    {
        $statusOptions = [
            'Menunggu Konfirmasi',
            'Diproses',
            'Dibatalkan Pembeli',
            'Dibatalkan Penjual',
            'Bermasalah',
            'Diterima',
        ];

        $data = $request->validate([
            'status_pengajuan' => ['required', 'in:' . implode(',', $statusOptions)],
            'keterangan_status_pengajuan' => ['nullable', 'string', 'max:255'],
        ]);

        $pengajuanKredit->load(['jenisCicilan']); // penting buat ambil tenor

        $pengajuanKredit->update($data);

        // ================================
        // AUTO GENERATE KREDIT & ANGSURAN
        // ================================
        if ($data['status_pengajuan'] === 'Diterima') {

            // Hindari double generate
            $pengajuanKredit->load('kredit');
            if (!$pengajuanKredit->kredit) {

                $lama = (int) $pengajuanKredit->jenisCicilan->lama_cicilan;
                $cicilanPerBulan = (float) $pengajuanKredit->cicilan_perbulan;

                // tgl mulai = hari ini
                $tglMulai = now()->toDateString();
                // tgl selesai = +lama bulan (nullable di DB, tapi kita isi biar rapi)
                $tglSelesai = now()->addMonths($lama)->toDateString();

                // sisa_kredit: ini bisa 2 versi:
                // (A) sisa cicilan bulan (counter) -> cocoknya integer, tapi kolom lu double
                // (B) sisa nominal hutang -> cocok untuk double (lebih masuk akal)
                // Kita pakai (B): sisa nominal = harga_kredit
                $sisaNominal = (float) $pengajuanKredit->harga_kredit;

                $kredit = Kredit::create([
                    'id_pengajuan_kredit' => $pengajuanKredit->id,
                    'id_metode_bayar' => null, // sudah kita bikin nullable
                    'tgl_mulai_kredit' => $tglMulai,
                    'tgl_selesai_kredit' => $tglSelesai,
                    'sisa_kredit' => $sisaNominal,
                    'status_kredit' => 'Dicicil',
                    'keterangan_status_kredit' => 'Kredit dibuat otomatis saat pengajuan diterima.',
                ]);

                // Generate jadwal angsuran (angsuran_ke 1..lama)
                // default status "Belum Bayar"
                for ($i = 1; $i <= $lama; $i++) {
                    Angsuran::create([
                        'id_kredit' => $kredit->id,
                        'tgl_jatuh_tempo' => now()->addMonths($i)->toDateString(),
                        'tgl_bayar' => null,
                        'angsuran_ke' => $i,
                        'total_bayar' => $cicilanPerBulan,
                        'status_angsuran' => 'Belum Bayar',
                        'url_bukti_bayar' => null,
                        'keterangan' => null,
                    ]);
                }
            }
        }

        return redirect()
            ->route('admin.pengajuan-kredit.show', $pengajuanKredit)
            ->with('success', 'Status pengajuan berhasil diupdate.');
    }
}