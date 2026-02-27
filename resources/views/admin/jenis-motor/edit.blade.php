@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
  <h1 class="text-2xl font-bold">Edit Jenis Motor</h1>

  <div class="mt-6 bg-white rounded shadow p-6">
    <form method="POST" action="{{ route('admin.jenis-motor.update', $item) }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-4">
        <label class="block text-sm text-gray-600">Merk</label>
        <input class="mt-1 w-full rounded border-gray-200" name="merk" value="{{ old('merk', $item->merk) }}">
        @error('merk') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-4">
        <label class="block text-sm text-gray-600">Jenis</label>
        <select class="mt-1 w-full rounded border-gray-200" name="jenis">
          @foreach($jenisOptions as $opt)
            <option value="{{ $opt }}" @selected(old('jenis', $item->jenis)===$opt)>{{ $opt }}</option>
          @endforeach
        </select>
        @error('jenis') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-4">
        <label class="block text-sm text-gray-600">Deskripsi</label>
        <input class="mt-1 w-full rounded border-gray-200" name="deskripsi_jenis" value="{{ old('deskripsi_jenis', $item->deskripsi_jenis) }}">
        @error('deskripsi_jenis') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label class="block text-sm text-gray-600">Gambar Sekarang</label>
        @if($item->image_url)
          <img src="{{ Storage::url($item->image_url) }}" style="height:70px">
        @else
          <div class="text-sm text-gray-500">-</div>
        @endif
      </div>

      <div class="mb-6">
        <label class="block text-sm text-gray-600">Ganti Gambar (Upload)</label>
        <input class="mt-1 w-full" type="file" name="image_url" accept="image/*">
        @error('image_url') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <button class="px-4 py-2 rounded bg-black text-white">Update</button>
      <a class="ml-2 px-4 py-2 rounded bg-gray-200" href="{{ route('admin.jenis-motor.index') }}">Batal</a>
    </form>
  </div>
</div>
@endsection