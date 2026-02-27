@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-10">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Detail Kredit</h1>
            <a class="text-blue-600 font-semibold" href="{{ route('pelanggan.kredit.index') }}">← Kembali</a>
        </div>

        @if(session('success'))
            <div class="mt-4 p-3 rounded-xl bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif

        <div class="mt-6 grid md:grid-cols-2 gap-4">
            <div class="bg-white rounded-2xl shadow p-6">
                <h2 class="font-bold text-lg">Ringkasan</h2>
                <div class="mt-3 text-sm text-gray-700 space-y-1">
                    <div><b>Motor:</b> {{ $kredit->pengajuanKredit?->motor?->nama_motor }}</div>
                    <div><b>Mulai:</b> {{ $kredit->tgl_mulai_kredit }}</div>
                    <div><b>Status:</b> {{ $kredit->status_kredit }}</div>
                    <div><b>Sisa Kredit:</b> Rp {{ number_format($kredit->sisa_kredit, 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow p-6">
                <h2 class="font-bold text-lg">Info Pengajuan</h2>
                <div class="mt-3 text-sm text-gray-700 space-y-1">
                    <div><b>Tenor:</b> {{ $kredit->pengajuanKredit?->jenisCicilan?->lama_cicilan }} bulan</div>
                    <div><b>Cicilan/bln:</b> Rp
                        {{ number_format($kredit->pengajuanKredit?->cicilan_perbulan, 0, ',', '.') }}</div>
                    <div><b>Asuransi:</b> {{ $kredit->pengajuanKredit?->asuransi?->nama_asuransi }}</div>
                </div>
            </div>

            <div class="md:col-span-2 bg-white rounded-2xl shadow p-6">
                <h2 class="font-bold text-lg">Angsuran</h2>
                <p class="text-sm text-gray-600 mt-1">Upload bukti bayar untuk angsuran yang belum lunas.</p>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left p-3">Ke</th>
                                <th class="text-left p-3">Jatuh Tempo</th>
                                <th class="text-left p-3">Total</th>
                                <th class="text-left p-3">Status</th>
                                <th class="text-left p-3">Bukti</th>
                                <th class="text-left p-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kredit->angsurans as $a)
                                <tr class="border-t">
                                    <td class="p-3 text-sm">{{ $a->angsuran_ke }}</td>
                                    <td class="p-3 text-sm">{{ $a->tgl_jatuh_tempo }}</td>
                                    <td class="p-3 text-sm">Rp {{ number_format($a->total_bayar, 0, ',', '.') }}</td>
                                    <td class="p-3 text-sm">
                                        <span class="px-3 py-1 rounded-full bg-gray-100">{{ $a->status_angsuran }}</span>
                                    </td>
                                    <td class="p-3 text-sm">
                                        @if($a->url_bukti_bayar)
                                            <a target="_blank" class="text-blue-600 font-semibold"
                                                href="{{ Storage::url($a->url_bukti_bayar) }}">Lihat</a>
                                        @else
                                            <span class="text-gray-500">-</span>
                                        @endif
                                    </td>
                                    <td class="p-3 text-sm">
                                        @if($a->status_angsuran !== 'Lunas')
                                            <form method="POST" action="{{ route('pelanggan.angsuran.bayar', $a) }}"
                                                enctype="multipart/form-data">
                                                @csrf
                                                <input type="file" name="bukti_bayar" accept="image/*,application/pdf" required
                                                    class="text-sm">
                                                <input type="text" name="keterangan"
                                                    class="mt-2 w-full rounded-xl border-gray-200 text-sm"
                                                    placeholder="keterangan (opsional)">
                                                <button class="mt-2 px-3 py-2 rounded-xl bg-black text-white font-semibold text-sm">
                                                    Upload Bukti
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-500">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @error('bukti_bayar')
                    <div class="mt-3 text-red-600 text-sm">{{ $message }}</div>
                @enderror
                @if($a->status_angsuran === 'Lunas')
                    <a class="text-green-600 font-semibold" href="{{ route('pelanggan.angsuran.invoice', $a) }}">
                        Download Invoice
                    </a>
                @endif
            </div>
        </div>
    </div>
@endsection