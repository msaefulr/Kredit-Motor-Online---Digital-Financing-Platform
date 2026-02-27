@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">
  <h1 class="text-2xl font-bold">Tambah Motor</h1>

  <div class="mt-6 bg-white rounded shadow p-6">
    <form method="POST" action="{{ route('admin.motor.store') }}" enctype="multipart/form-data">
      @csrf

      <div class="mb-4">
        <label class="block text-sm text-gray-600">Nama Motor</label>
        <input class="mt-1 w-full rounded border-gray-200" name="nama_motor" value="{{ old('nama_motor') }}">
        @error('nama_motor') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-4">
        <label class="block text-sm text-gray-600">Jenis Motor</label>
        <select class="mt-1 w-full rounded border-gray-200" name="id_jenis">
          <option value="">Pilih</option>
          @foreach($jenisMotors as $j)
            <option value="{{ $j->id }}" @selected(old('id_jenis')==$j->id)>
              {{ $j->merk }} - {{ $j->jenis }}
            </option>
          @endforeach
        </select>
        @error('id_jenis') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="grid md:grid-cols-2 gap-4">
        <div class="mb-4">
          <label class="block text-sm text-gray-600">Harga Jual</label>
          <input type="number" class="mt-1 w-full rounded border-gray-200" name="harga_jual" value="{{ old('harga_jual') }}">
          @error('harga_jual') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
          <label class="block text-sm text-gray-600">Stok</label>
          <input type="number" class="mt-1 w-full rounded border-gray-200" name="stok" value="{{ old('stok') }}">
          @error('stok') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="mb-4">
        <label class="block text-sm text-gray-600">Deskripsi</label>
        <textarea class="mt-1 w-full rounded border-gray-200" name="deskripsi_motor" rows="4">{{ old('deskripsi_motor') }}</textarea>
        @error('deskripsi_motor') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="grid md:grid-cols-3 gap-4">
        <div class="mb-4">
          <label class="block text-sm text-gray-600">Warna</label>
          <input class="mt-1 w-full rounded border-gray-200" name="warna" value="{{ old('warna') }}">
          @error('warna') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
          <label class="block text-sm text-gray-600">Kapasitas Mesin</label>
          <input class="mt-1 w-full rounded border-gray-200" name="kapasitas_mesin" value="{{ old('kapasitas_mesin') }}">
          @error('kapasitas_mesin') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
          <label class="block text-sm text-gray-600">Tahun Produksi</label>
          <input class="mt-1 w-full rounded border-gray-200" name="tahun_produksi" value="{{ old('tahun_produksi') }}">
          @error('tahun_produksi') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="grid md:grid-cols-3 gap-4">
        <div class="mb-4">
          <label class="block text-sm text-gray-600">Foto 1</label>
          <input type="file" class="mt-1 w-full" name="foto1" accept="image/*">
          @error('foto1') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
          <label class="block text-sm text-gray-600">Foto 2</label>
          <input type="file" class="mt-1 w-full" name="foto2" accept="image/*">
          @error('foto2') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-6">
          <label class="block text-sm text-gray-600">Foto 3</label>
          <input type="file" class="mt-1 w-full" name="foto3" accept="image/*">
          @error('foto3') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
        </div>
      </div>

      <button class="px-4 py-2 rounded bg-black text-white">Simpan</button>
      <a class="ml-2 px-4 py-2 rounded bg-gray-200" href="{{ route('admin.motor.index') }}">Batal</a>
    </form>
  </div>
</div>
@endsection