@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
  <div class="bg-white rounded-2xl shadow p-6">
    <h1 class="text-2xl font-bold">Pengajuan Berhasil 🎉</h1>
    <p class="mt-2 text-gray-600">Pengajuan kamu sudah masuk ke sistem. Admin akan memproses statusnya.</p>

    <div class="mt-6 space-y-2">
      <div><b>ID Pengajuan:</b> {{ $pengajuanKredit->id }}</div>
      <div><b>Status:</b> {{ $pengajuanKredit->status_pengajuan }}</div>
      <div><b>Tanggal:</b> {{ $pengajuanKredit->tgl_pengajuan_kredit }}</div>
    </div>

    <div class="mt-6">
      <a class="px-4 py-2 rounded-xl bg-gray-200" href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
    </div>
  </div>
</div>
@endsection