@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-2xl font-bold">Jenis Cicilan</h1>
      <p class="text-gray-600 text-sm mt-1">Atur lama cicilan (bulan) dan margin kredit (%).</p>
    </div>
    <a class="px-4 py-2 rounded-xl bg-black text-white font-semibold" href="{{ route('admin.jenis-cicilan.create') }}">+ Tambah</a>
  </div>

  @if(session('success'))
    <div class="mt-4 p-3 rounded-xl bg-green-100 text-green-800">{{ session('success') }}</div>
  @endif

  <div class="mt-6 bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full">
      <thead class="bg-gray-50">
        <tr>
          <th class="text-left p-3">Lama (bulan)</th>
          <th class="text-left p-3">Margin Kredit (%)</th>
          <th class="text-left p-3">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $it)
          <tr class="border-t">
            <td class="p-3">{{ $it->lama_cicilan }}</td>
            <td class="p-3">{{ $it->margin_kredit }}</td>
            <td class="p-3">
              <a class="text-blue-600 font-semibold" href="{{ route('admin.jenis-cicilan.show', $it) }}">Detail</a>
              <a class="ml-2 text-orange-600 font-semibold" href="{{ route('admin.jenis-cicilan.edit', $it) }}">Edit</a>
              <form class="inline" method="POST" action="{{ route('admin.jenis-cicilan.destroy', $it) }}">
                @csrf
                @method('DELETE')
                <button class="ml-2 text-red-600 font-semibold" onclick="return confirm('Hapus?')">Hapus</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="3" class="p-4 text-gray-500">Belum ada data.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $items->links() }}</div>
</div>
@endsection