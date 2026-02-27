<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Asuransi;
use App\Models\JenisCicilan;
use App\Models\Motor;
use App\Models\Pelanggan;
use App\Models\PengajuanKredit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengajuanKreditController extends Controller
{
    public function create(Request $request)
    {
        $motors = Motor::with('jenis')->orderBy('nama_motor')->get();
        $tenors = JenisCicilan::orderBy('lama_cicilan')->get();
        $asuransis = Asuransi::orderBy('nama_asuransi')->get();

        return view('pelanggan.pengajuan-kredit.create', compact('motors', 'tenors', 'asuransis'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            // data pelanggan (wajib sesuai tabel pelanggan)
            'nama_pelanggan' => ['required','string','max:255'],
            'no_telp' => ['required','string','max:15'],
            'kata_kunci' => ['required','string','max:255'],

            'alamat1' => ['required','string','max:255'],
            'kota1' => ['required','string','max:255'],
            'provinsi1' => ['required','string','max:255'],
            'kodepos1' => ['required','string','max:20'],

            'alamat2' => ['nullable','string','max:255'],
            'kota2' => ['nullable','string','max:255'],
            'provinsi2' => ['nullable','string','max:255'],
            'kodepos2' => ['nullable','string','max:20'],

            'alamat3' => ['nullable','string','max:255'],
            'kota3' => ['nullable','string','max:255'],
            'provinsi3' => ['nullable','string','max:255'],
            'kodepos3' => ['nullable','string','max:20'],

            'foto_pelanggan' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],

            // data pengajuan
            'id_motor' => ['required','exists:motor,id'],
            'dp' => ['required','integer','min:0'],
            'id_jenis_cicilan' => ['required','exists:jenis_cicilan,id'],
            'id_asuransi' => ['required','exists:asuransi,id'],

            // dokumen upload
            'url_ktp' => ['required','file','mimes:jpg,jpeg,png,webp,pdf','max:4096'],
            'url_kk' => ['required','file','mimes:jpg,jpeg,png,webp,pdf','max:4096'],
            'url_npwp' => ['nullable','file','mimes:jpg,jpeg,png,webp,pdf','max:4096'],
            'url_slip_gaji' => ['required','file','mimes:jpg,jpeg,png,webp,pdf','max:4096'],
            'url_foto' => ['required','file','mimes:jpg,jpeg,png,webp','max:4096'],
        ]);

        $userEmail = $request->user()->email;

        // Upsert pelanggan berdasarkan email user login
        $pelangganData = [
            'nama_pelanggan' => $data['nama_pelanggan'],
            'email' => $userEmail,
            'kata_kunci' => $data['kata_kunci'],
            'no_telp' => $data['no_telp'],

            'alamat1' => $data['alamat1'],
            'kota1' => $data['kota1'],
            'provinsi1' => $data['provinsi1'],
            'kodepos1' => $data['kodepos1'],

            'alamat2' => $data['alamat2'] ?? null,
            'kota2' => $data['kota2'] ?? null,
            'provinsi2' => $data['provinsi2'] ?? null,
            'kodepos2' => $data['kodepos2'] ?? null,

            'alamat3' => $data['alamat3'] ?? null,
            'kota3' => $data['kota3'] ?? null,
            'provinsi3' => $data['provinsi3'] ?? null,
            'kodepos3' => $data['kodepos3'] ?? null,
        ];

        if ($request->hasFile('foto_pelanggan')) {
            $pelangganData['foto'] = $request->file('foto_pelanggan')->store('pelanggan/foto', 'public');
        }

        $pelanggan = Pelanggan::updateOrCreate(
            ['email' => $userEmail],
            $pelangganData
        );

        // Ambil data master
        $motor = Motor::findOrFail($data['id_motor']);
        $tenor = JenisCicilan::findOrFail($data['id_jenis_cicilan']);
        $asuransi = Asuransi::findOrFail($data['id_asuransi']);

        // Hitung nilai kredit (simple & konsisten)
        $hargaCash = (int) $motor->harga_jual;
        $dp = (int) $data['dp'];

        if ($dp > $hargaCash) {
            return back()->withErrors(['dp' => 'DP tidak boleh lebih besar dari harga cash.'])->withInput();
        }

        $pokok = $hargaCash - $dp; // sisa yang dicicil
        $marginKredit = (float) $tenor->margin_kredit; // %
        $marginAsuransi = (float) $asuransi->margin_asuransi; // %

        $totalKreditTanpaAsuransi = $pokok + ($pokok * ($marginKredit / 100));
        $totalAsuransi = $pokok * ($marginAsuransi / 100);

        $lama = (int) $tenor->lama_cicilan;
        $biayaAsuransiPerBulan = $lama > 0 ? ($totalAsuransi / $lama) : 0;
        $angsuranPokokPerBulan = $lama > 0 ? ($totalKreditTanpaAsuransi / $lama) : 0;

        $hargaKredit = $totalKreditTanpaAsuransi + $totalAsuransi;
        $cicilanPerBulan = $angsuranPokokPerBulan + $biayaAsuransiPerBulan;

        // Upload dokumen (PATH disimpan)
        $paths = [];
        foreach (['url_ktp','url_kk','url_npwp','url_slip_gaji','url_foto'] as $f) {
            if ($request->hasFile($f)) {
                $paths[$f] = $request->file($f)->store("pengajuan_kredit/{$f}", 'public');
            } else {
                $paths[$f] = null;
            }
        }

        $pengajuan = PengajuanKredit::create([
            'tgl_pengajuan_kredit' => now()->toDateString(),
            'id_pelanggan' => $pelanggan->id,
            'id_motor' => $motor->id,

            'harga_cash' => $hargaCash,
            'dp' => $dp,

            'id_jenis_cicilan' => $tenor->id,
            'harga_kredit' => $hargaKredit,

            'id_asuransi' => $asuransi->id,
            'biaya_asuransi_perbulan' => $biayaAsuransiPerBulan,
            'cicilan_perbulan' => $cicilanPerBulan,

            'url_ktp' => $paths['url_ktp'],
            'url_kk' => $paths['url_kk'],
            'url_npwp' => $paths['url_npwp'],
            'url_slip_gaji' => $paths['url_slip_gaji'],
            'url_foto' => $paths['url_foto'],

            'status_pengajuan' => 'Menunggu Konfirmasi',
            'keterangan_status_pengajuan' => 'Pengajuan diterima sistem. Menunggu konfirmasi admin.',
        ]);

        return redirect()->route('pengajuan-kredit.success', $pengajuan);
    }

    public function success(PengajuanKredit $pengajuanKredit)
    {
        return view('pelanggan.pengajuan-kredit.success', compact('pengajuanKredit'));
    }
}