@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')

@section('content')
  <div class="max-w-5xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between">
      <h1 class="text-2xl font-bold">Detail Pengajuan</h1>
      <a class="text-blue-600 font-semibold" href="{{ route('admin.pengajuan-kredit.index') }}">← Kembali</a>
    </div>

    @if(session('success'))
      <div class="mt-4 p-3 rounded-xl bg-green-100 text-green-800">{{ session('success') }}</div>
    @endif

    <div class="mt-6 grid md:grid-cols-2 gap-4">

      {{-- PELANGGAN --}}
      <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="font-extrabold text-gray-900">Pelanggan</h2>
        <div class="mt-3 text-sm text-gray-700 space-y-1">
          <div><b>Nama:</b> {{ $pengajuanKredit->pelanggan?->nama_pelanggan }}</div>
          <div><b>Email:</b> {{ $pengajuanKredit->pelanggan?->email }}</div>
          <div><b>No HP:</b> {{ $pengajuanKredit->pelanggan?->no_telp }}</div>
          <div>
            <b>Alamat:</b>
            {{ $pengajuanKredit->pelanggan?->alamat1 }},
            {{ $pengajuanKredit->pelanggan?->kota1 }},
            {{ $pengajuanKredit->pelanggan?->provinsi1 }}
            {{ $pengajuanKredit->pelanggan?->kodepos1 }}
          </div>
        </div>
      </div>

      {{-- INFO PENGAJUAN (bukan record kredit) --}}
      <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="font-extrabold text-gray-900">Pengajuan Kredit</h2>
        <div class="mt-3 text-sm text-gray-700 space-y-1">
          <div><b>Tanggal:</b> {{ \Carbon\Carbon::parse($pengajuanKredit->tgl_pengajuan_kredit)->format('d M Y') }}</div>
          <div><b>Motor:</b> {{ $pengajuanKredit->motor?->nama_motor }}</div>
          <div><b>Harga Cash:</b> Rp {{ number_format($pengajuanKredit->harga_cash, 0, ',', '.') }}</div>
          <div><b>DP:</b> Rp {{ number_format($pengajuanKredit->dp, 0, ',', '.') }}</div>
          <div><b>Tenor:</b> {{ $pengajuanKredit->jenisCicilan?->lama_cicilan }} bulan</div>
          <div><b>Asuransi:</b> {{ $pengajuanKredit->asuransi?->nama_asuransi }}</div>
          <div><b>Harga Kredit:</b> Rp {{ number_format($pengajuanKredit->harga_kredit, 0, ',', '.') }}</div>
          <div><b>Asuransi/bln:</b> Rp {{ number_format($pengajuanKredit->biaya_asuransi_perbulan, 0, ',', '.') }}</div>
          <div><b>Cicilan/bln:</b> Rp {{ number_format($pengajuanKredit->cicilan_perbulan, 0, ',', '.') }}</div>
          <div><b>Status Pengajuan:</b> {{ $pengajuanKredit->status_pengajuan }}</div>
        </div>
      </div>

      {{-- INFO KREDIT (record tabel kredit) --}}
      <div class="md:col-span-2 bg-white rounded-2xl shadow p-6">
        <h2 class="font-extrabold text-gray-900">Info Kredit (Record Kredit)</h2>

        @if(!$pengajuanKredit->kredit)
          <div class="mt-3 text-sm text-gray-600">
            Kredit belum dibuat. Kredit akan otomatis dibuat saat status pengajuan diubah menjadi <b>Diterima</b>.
          </div>
        @else
          <div class="mt-3 grid md:grid-cols-2 gap-4">
            <div class="text-sm text-gray-700 space-y-1">
              <div><b>ID Kredit:</b> {{ $pengajuanKredit->kredit->id }}</div>
              <div><b>Tgl Mulai Kredit:</b> {{ $pengajuanKredit->kredit->tgl_mulai_kredit }}</div>
              <div><b>Tgl Selesai Kredit:</b> {{ $pengajuanKredit->kredit->tgl_selesai_kredit ?? '-' }}</div>
              <div><b>Sisa Kredit (nominal):</b> Rp {{ number_format($pengajuanKredit->kredit->sisa_kredit, 0, ',', '.') }}</div>
              <div><b>Status Kredit:</b> {{ $pengajuanKredit->kredit->status_kredit }}</div>
              <div><b>Keterangan:</b> {{ $pengajuanKredit->kredit->keterangan_status_kredit ?? '-' }}</div>
            </div>

            <div class="border rounded-2xl p-4">
              <h3 class="font-bold text-gray-900">Set Metode Bayar Kredit</h3>
              <p class="text-sm text-gray-600 mt-1">Dipakai untuk instruksi pembayaran (rekening/tujuan bayar).</p>

              <form method="POST" action="{{ route('admin.kredit.update-metode-bayar', $pengajuanKredit->kredit) }}" class="mt-3">
                @csrf
                @method('PUT')

                <select name="id_metode_bayar" class="w-full rounded-xl border-gray-200">
                  <option value="">Pilih metode bayar</option>
                  @foreach(\App\Models\MetodeBayar::orderBy('metode_pembayaran')->get() as $m)
                    <option value="{{ $m->id }}" @selected((string) $pengajuanKredit->kredit->id_metode_bayar === (string) $m->id)>
                      {{ $m->metode_pembayaran }} - {{ $m->tempat_bayar }} ({{ $m->no_rekening }})
                    </option>
                  @endforeach
                </select>

                @error('id_metode_bayar')
                  <div class="text-red-600 text-sm mt-2">{{ $message }}</div>
                @enderror

                <button class="mt-3 px-4 py-2 rounded-xl bg-black text-white font-semibold">
                  Simpan Metode Bayar
                </button>
              </form>

              <div class="mt-3 text-sm text-gray-700">
                <b>Metode bayar aktif:</b>
                @if($pengajuanKredit->kredit->metodeBayar)
                  {{ $pengajuanKredit->kredit->metodeBayar->metode_pembayaran }}
                  - {{ $pengajuanKredit->kredit->metodeBayar->tempat_bayar }}
                  ({{ $pengajuanKredit->kredit->metodeBayar->no_rekening }})
                @else
                  <span class="text-gray-500">Belum dipilih</span>
                @endif
              </div>
            </div>
          </div>
        @endif
      </div>

      {{-- UPDATE STATUS --}}
      <div class="md:col-span-2 bg-white rounded-2xl shadow p-6">
        <h2 class="font-extrabold text-gray-900">Update Status Pengajuan</h2>

        <form class="mt-4" method="POST" action="{{ route('admin.pengajuan-kredit.update-status', $pengajuanKredit) }}">
          @csrf
          @method('PUT')

          <div class="grid md:grid-cols-2 gap-4">
            <div>
              <label class="text-sm text-gray-600">Status</label>
              <select class="mt-1 w-full rounded-xl border-gray-200" name="status_pengajuan">
                @foreach($statusOptions as $opt)
                  <option value="{{ $opt }}" @selected(old('status_pengajuan', $pengajuanKredit->status_pengajuan) === $opt)>
                    {{ $opt }}
                  </option>
                @endforeach
              </select>
              @error('status_pengajuan') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
              <label class="text-sm text-gray-600">Keterangan (opsional)</label>
              <input class="mt-1 w-full rounded-xl border-gray-200" name="keterangan_status_pengajuan"
                value="{{ old('keterangan_status_pengajuan', $pengajuanKredit->keterangan_status_pengajuan) }}">
              @error('keterangan_status_pengajuan') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
            </div>
          </div>

          <button class="mt-4 px-4 py-2 rounded-xl bg-black text-white font-semibold">Simpan Status</button>
        </form>
      </div>

      {{-- DOKUMEN UPLOAD --}}
      <div class="md:col-span-2 bg-white rounded-2xl shadow p-6">
        <h2 class="font-extrabold text-gray-900">Dokumen Upload</h2>

        @php
          $docs = [
            'KTP' => $pengajuanKredit->url_ktp,
            'KK' => $pengajuanKredit->url_kk,
            'NPWP' => $pengajuanKredit->url_npwp,
            'Slip Gaji' => $pengajuanKredit->url_slip_gaji,
            'Foto Diri' => $pengajuanKredit->url_foto,
          ];
        @endphp

        <div class="mt-4 grid md:grid-cols-2 gap-3">
          @foreach($docs as $label => $path)
            <div class="border rounded-xl p-4">
              <div class="font-semibold">{{ $label }}</div>
              @if($path)
                <a class="text-blue-600 font-semibold" target="_blank" href="{{ Storage::url($path) }}">Lihat dokumen</a>
                <div class="text-xs text-gray-500 mt-1 break-all">{{ $path }}</div>
              @else
                <div class="text-sm text-gray-500">Tidak ada</div>
              @endif
            </div>
          @endforeach
        </div>
      </div>

    </div>
  </div>
@endsection