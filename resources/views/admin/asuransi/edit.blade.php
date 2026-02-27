@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
  <h1 class="text-2xl font-bold">Edit Asuransi</h1>

  <div class="mt-6 bg-white rounded-2xl shadow p-6">
    <form method="POST" action="{{ route('admin.asuransi.update', $item) }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-4">
        <label class="block text-sm text-gray-600">Nama Perusahaan Asuransi</label>
        <input class="mt-1 w-full rounded-xl border-gray-200" name="nama_perusahaan_asuransi" value="{{ old('nama_perusahaan_asuransi', $item->nama_perusahaan_asuransi) }}">
        @error('nama_perusahaan_asuransi') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-4">
        <label class="block text-sm text-gray-600">Nama Asuransi</label>
        <input class="mt-1 w-full rounded-xl border-gray-200" name="nama_asuransi" value="{{ old('nama_asuransi', $item->nama_asuransi) }}">
        @error('nama_asuransi') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-4">
        <label class="block text-sm text-gray-600">Margin Asuransi (%)</label>
        <input type="number" step="0.01" class="mt-1 w-full rounded-xl border-gray-200" name="margin_asuransi" value="{{ old('margin_asuransi', $item->margin_asuransi) }}">
        @error('margin_asuransi') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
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
      <a class="ml-2 px-4 py-2 rounded-xl bg-gray-200" href="{{ route('admin.asuransi.index') }}">Batal</a>
    </form>
  </div>
</div>
@endsection