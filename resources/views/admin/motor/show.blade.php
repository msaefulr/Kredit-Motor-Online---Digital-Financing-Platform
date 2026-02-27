@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
  <div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold">Detail Motor</h1>
    <a class="text-blue-600 font-semibold" href="{{ route('admin.motor.index') }}">← Kembali</a>
  </div>

  <div class="mt-6 bg-white rounded shadow p-6">
    <div><b>Nama:</b> {{ $item->nama_motor }}</div>
    <div class="mt-2"><b>Jenis:</b> {{ $item->jenis?->merk }} - {{ $item->jenis?->jenis }}</div>
    <div class="mt-2"><b>Harga:</b> Rp {{ number_format($item->harga_jual,0,',','.') }}</div>
    <div class="mt-2"><b>Stok:</b> {{ $item->stok }}</div>
    <div class="mt-2"><b>Warna:</b> {{ $item->warna }}</div>
    <div class="mt-2"><b>Kapasitas Mesin:</b> {{ $item->kapasitas_mesin }}</div>
    <div class="mt-2"><b>Tahun:</b> {{ $item->tahun_produksi }}</div>

    <div class="mt-4"><b>Deskripsi:</b></div>
    <div class="mt-2 whitespace-pre-line">{{ $item->deskripsi_motor }}</div>

    <div class="mt-6 grid md:grid-cols-3 gap-4">
      <div>
        <b>Foto 1</b>
        @if($item->foto1)<img class="mt-2" src="{{ Storage::url($item->foto1) }}" style="max-height:180px">@else<div class="text-gray-500">-</div>@endif
      </div>
      <div>
        <b>Foto 2</b>
        @if($item->foto2)<img class="mt-2" src="{{ Storage::url($item->foto2) }}" style="max-height:180px">@else<div class="text-gray-500">-</div>@endif
      </div>
      <div>
        <b>Foto 3</b>
        @if($item->foto3)<img class="mt-2" src="{{ Storage::url($item->foto3) }}" style="max-height:180px">@else<div class="text-gray-500">-</div>@endif
      </div>
    </div>
  </div>
</div>
@endsection