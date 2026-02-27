@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
  <h1 class="text-2xl font-bold">Edit Jenis Cicilan</h1>

  <div class="mt-6 bg-white rounded-2xl shadow p-6">
    <form method="POST" action="{{ route('admin.jenis-cicilan.update', $item) }}">
      @csrf
      @method('PUT')

      <div class="mb-4">
        <label class="block text-sm text-gray-600">Lama Cicilan (bulan)</label>
        <input type="number" class="mt-1 w-full rounded-xl border-gray-200" name="lama_cicilan" value="{{ old('lama_cicilan', $item->lama_cicilan) }}">
        @error('lama_cicilan') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="mb-6">
        <label class="block text-sm text-gray-600">Margin Kredit (%)</label>
        <input type="number" step="0.01" class="mt-1 w-full rounded-xl border-gray-200" name="margin_kredit" value="{{ old('margin_kredit', $item->margin_kredit) }}">
        @error('margin_kredit') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
      </div>

      <button class="px-4 py-2 rounded-xl bg-black text-white font-semibold">Update</button>
      <a class="ml-2 px-4 py-2 rounded-xl bg-gray-200" href="{{ route('admin.jenis-cicilan.index') }}">Batal</a>
    </form>
  </div>
</div>
@endsection