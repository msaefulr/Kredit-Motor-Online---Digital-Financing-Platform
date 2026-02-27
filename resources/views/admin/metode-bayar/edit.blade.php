@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
  <h1 class="text-2xl font-bold">Edit Metode Bayar</h1>

  <div class="mt-6 bg-white rounded-2xl shadow p-6">
    <form method="POST" action="{{ route('admin.metode-bayar.update', $item) }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-4">
        <label class="block text-sm text-gray-600">Metode Pembayaran</label>
        <input class="mt-1 w-full rounded-xl border-gray-200" name="metode_pembayaran" value="{{ old('metode_pembayaran', $item->metode_pembayaran) }}">
        @error('metode_pembayaran') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-4">
        <label class="block text-sm text-gray-600">Tempat Bayar</label>
        <input class="mt-1 w-full rounded-xl border-gray-200" name="tempat_bayar" value="{{ old('tempat_bayar', $item->tempat_bayar) }}">
        @error('tempat_bayar') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-4">
        <label class="block text-sm text-gray-600">No Rekening</label>
        <input class="mt-1 w-full rounded-xl border-gray-200" name="no_rekening" value="{{ old('no_rekening', $item->no_rekening) }}">
        @error('no_rekening') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label class="block text-sm text-gray-600">Logo Sekarang</label>
        @if($item->url_logo)
          <img src="{{ Storage::url($item->url_logo) }}" style="height:50px">
        @else
          <div class="text-sm text-gray-500">-</div>
        @endif
      </div>

      <div class="mb-6">
        <label class="block text-sm text-gray-600">Ganti Logo (Upload)</label>
        <input class="mt-1 w-full" type="file" name="url_logo" accept="image/*">
        @error('url_logo') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <button class="px-4 py-2 rounded-xl bg-black text-white font-semibold">Update</button>
      <a class="ml-2 px-4 py-2 rounded-xl bg-gray-200" href="{{ route('admin.metode-bayar.index') }}">Batal</a>
    </form>
  </div>
</div>
@endsection