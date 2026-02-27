@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">
  <div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold">Detail Jenis Motor</h1>
    <a class="text-blue-600 font-semibold" href="{{ route('admin.jenis-motor.index') }}">← Kembali</a>
  </div>

  <div class="mt-6 bg-white rounded shadow p-6">
    <div><b>Merk:</b> {{ $item->merk }}</div>
    <div class="mt-2"><b>Jenis:</b> {{ $item->jenis }}</div>
    <div class="mt-2"><b>Deskripsi:</b> {{ $item->deskripsi_jenis }}</div>

    <div class="mt-4">
      <b>Gambar:</b>
      @if($item->image_url)
        <div class="mt-2">
          <img src="{{ Storage::url($item->image_url) }}" style="max-height:200px">
        </div>
      @else
        <div class="text-gray-500">-</div>
      @endif
    </div>
  </div>
</div>
@endsection