@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
  <div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold">Detail Angsuran</h1>
    <a class="text-blue-600 font-semibold" href="{{ route('admin.angsuran.index') }}">← Kembali</a>
  </div>

  @if(session('success'))
    <div class="mt-4 p-3 rounded-xl bg-green-100 text-green-800">{{ session('success') }}</div>
  @endif

  <div class="mt-6 grid md:grid-cols-2 gap-4">
    <div class="bg-white rounded-2xl shadow p-6">
      <h2 class="font-bold">Info</h2>
      <div class="mt-3 text-sm text-gray-700 space-y-1">
        <div><b>Pelanggan:</b> {{ $angsuran->kredit?->pengajuanKredit?->pelanggan?->nama_pelanggan }}</div>
        <div><b>Email:</b> {{ $angsuran->kredit?->pengajuanKredit?->pelanggan?->email }}</div>
        <div><b>Motor:</b> {{ $angsuran->kredit?->pengajuanKredit?->motor?->nama_motor }}</div>
        <div><b>Angsuran Ke:</b> {{ $angsuran->angsuran_ke }}</div>
        <div><b>Jatuh Tempo:</b> {{ $angsuran->tgl_jatuh_tempo }}</div>
        <div><b>Total:</b> Rp {{ number_format($angsuran->total_bayar,0,',','.') }}</div>
        <div><b>Status:</b> {{ $angsuran->status_angsuran }}</div>
        <div><b>Tgl Bayar:</b> {{ $angsuran->tgl_bayar ?? '-' }}</div>
      </div>
    </div>

    <div class="bg-white rounded-2xl shadow p-6">
      <h2 class="font-bold">Bukti Bayar</h2>
      <div class="mt-3 text-sm">
        @if($angsuran->url_bukti_bayar)
          <a target="_blank" class="text-blue-600 font-semibold" href="{{ Storage::url($angsuran->url_bukti_bayar) }}">
            Lihat Bukti
          </a>
          <div class="text-xs text-gray-500 mt-2 break-all">{{ $angsuran->url_bukti_bayar }}</div>
        @else
          <div class="text-gray-500">Belum ada bukti.</div>
        @endif
      </div>

      <div class="mt-4 text-sm text-gray-700">
        <b>Keterangan:</b>
        <div class="mt-1">{{ $angsuran->keterangan ?? '-' }}</div>
      </div>
    </div>

    <div class="md:col-span-2 bg-white rounded-2xl shadow p-6">
      <h2 class="font-bold">Aksi Admin</h2>
      <p class="text-sm text-gray-600 mt-1">Approve akan mengurangi sisa kredit. Reject hanya mengubah status angsuran.</p>

      <div class="mt-4 flex flex-wrap gap-3">
        <form method="POST" action="{{ route('admin.angsuran.approve', $angsuran) }}">
          @csrf
          @method('PUT')
          <input name="keterangan" class="w-80 max-w-full rounded-xl border-gray-200" placeholder="keterangan approve (opsional)">
          <button class="ml-2 px-4 py-2 rounded-xl bg-black text-white font-semibold"
            onclick="return confirm('Approve pembayaran ini?')">
            Approve
          </button>
        </form>

        <form method="POST" action="{{ route('admin.angsuran.reject', $angsuran) }}">
          @csrf
          @method('PUT')
          <input name="keterangan" class="w-80 max-w-full rounded-xl border-gray-200" placeholder="alasan reject (opsional)">
          <button class="ml-2 px-4 py-2 rounded-xl bg-red-600 text-white font-semibold"
            onclick="return confirm('Reject pembayaran ini?')">
            Reject
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection