@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
  <h1 class="text-2xl font-bold">Tambah Metode Bayar</h1>

  <div class="mt-6 bg-white rounded-2xl shadow p-6">
    <form method="POST" action="{{ route('admin.metode-bayar.store') }}" enctype="multipart/form-data">
      @csrf

      <div class="mb-4">
        <label class="block text-sm text-gray-600">Metode Pembayaran</label>
        <input class="mt-1 w-full rounded-xl border-gray-200" name="metode_pembayaran" value="{{ old('metode_pembayaran') }}">
        @error('metode_pembayaran') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-4">
        <label class="block text-sm text-gray-600">Tempat Bayar</label>
        <input class="mt-1 w-full rounded-xl border-gray-200" name="tempat_bayar" value="{{ old('tempat_bayar') }}">
        @error('tempat_bayar') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-4">
        <label class="block text-sm text-gray-600">No Rekening</label>
        <input class="mt-1 w-full rounded-xl border-gray-200" name="no_rekening" value="{{ old('no_rekening') }}">
        @error('no_rekening') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-6">
        <label class="block text-sm text-gray-600">Logo (Upload)</label>
        <input class="mt-1 w-full" type="file" name="url_logo" accept="image/*">
        @error('url_logo') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <button class="px-4 py-2 rounded-xl bg-black text-white font-semibold">Simpan</button>
      <a class="ml-2 px-4 py-2 rounded-xl bg-gray-200" href="{{ route('admin.metode-bayar.index') }}">Batal</a>
    </form>
  </div>
</div>
@endsection