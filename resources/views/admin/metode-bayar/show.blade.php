@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">
  <div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold">Detail Metode Bayar</h1>
    <a class="text-blue-600 font-semibold" href="{{ route('admin.metode-bayar.index') }}">← Kembali</a>
  </div>

  <div class="mt-6 bg-white rounded-2xl shadow p-6">
    <div><b>Metode:</b> {{ $item->metode_pembayaran }}</div>
    <div class="mt-2"><b>Tempat Bayar:</b> {{ $item->tempat_bayar }}</div>
    <div class="mt-2"><b>No Rekening:</b> {{ $item->no_rekening }}</div>

    <div class="mt-4">
      <b>Logo:</b>
      @if($item->url_logo)
        <div class="mt-2"><img src="{{ Storage::url($item->url_logo) }}" style="max-height:120px"></div>
      @else
        <div class="text-gray-500">-</div>
      @endif
    </div>
  </div>
</div>
@endsection