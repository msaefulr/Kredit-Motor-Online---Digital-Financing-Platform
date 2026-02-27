@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">
  <div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold">Detail Jenis Cicilan</h1>
    <a class="text-blue-600 font-semibold" href="{{ route('admin.jenis-cicilan.index') }}">← Kembali</a>
  </div>

  <div class="mt-6 bg-white rounded-2xl shadow p-6">
    <div><b>Lama:</b> {{ $item->lama_cicilan }} bulan</div>
    <div class="mt-2"><b>Margin Kredit:</b> {{ $item->margin_kredit }}%</div>
  </div>
</div>
@endsection