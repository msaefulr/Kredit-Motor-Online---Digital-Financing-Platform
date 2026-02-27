@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
  <h1 class="text-2xl font-bold">Tambah Jenis Motor</h1>

  <div class="mt-6 bg-white rounded shadow p-6">
    <form method="POST" action="{{ route('admin.jenis-motor.store') }}" enctype="multipart/form-data">
      @csrf

      <div class="mb-4">
        <label class="block text-sm text-gray-600">Merk</label>
        <input class="mt-1 w-full rounded border-gray-200" name="merk" value="{{ old('merk') }}">
        @error('merk') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-4">
        <label class="block text-sm text-gray-600">Jenis</label>
        <select class="mt-1 w-full rounded border-gray-200" name="jenis">
          <option value="">Pilih jenis</option>
          @foreach($jenisOptions as $opt)
            <option value="{{ $opt }}" @selected(old('jenis')===$opt)>{{ $opt }}</option>
          @endforeach
        </select>
        @error('jenis') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-4">
        <label class="block text-sm text-gray-600">Deskripsi</label>
        <input class="mt-1 w-full rounded border-gray-200" name="deskripsi_jenis" value="{{ old('deskripsi_jenis') }}">
        @error('deskripsi_jenis') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-6">
        <label class="block text-sm text-gray-600">Gambar (Upload)</label>
        <input class="mt-1 w-full" type="file" name="image_url" accept="image/*">
        @error('image_url') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <button class="px-4 py-2 rounded bg-black text-white">Simpan</button>
      <a class="ml-2 px-4 py-2 rounded bg-gray-200" href="{{ route('admin.jenis-motor.index') }}">Batal</a>
    </form>
  </div>
</div>
@endsection