@php use Illuminate\Support\Facades\Storage; @endphp
@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">
  <div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold">Jenis Motor</h1>
    <a class="px-4 py-2 rounded bg-black text-white" href="{{ route('admin.jenis-motor.create') }}">+ Tambah</a>
  </div>

  @if(session('success'))
    <div class="mt-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
  @endif

  <div class="mt-6 bg-white rounded shadow overflow-hidden">
    <table class="w-full">
      <thead class="bg-gray-50">
        <tr>
          <th class="text-left p-3">Merk</th>
          <th class="text-left p-3">Jenis</th>
          <th class="text-left p-3">Gambar</th>
          <th class="text-left p-3">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($items as $it)
          <tr class="border-t">
            <td class="p-3">{{ $it->merk }}</td>
            <td class="p-3">{{ $it->jenis }}</td>
            <td class="p-3">
              @if($it->image_url)
                <img src="{{ Storage::url($it->image_url) }}" style="height:50px">
              @else
                <span class="text-gray-500 text-sm">-</span>
              @endif
            </td>
            <td class="p-3">
              <a class="text-blue-600 font-semibold" href="{{ route('admin.jenis-motor.show', $it) }}">Detail</a>
              <a class="ml-2 text-orange-600 font-semibold" href="{{ route('admin.jenis-motor.edit', $it) }}">Edit</a>
              <form class="inline" method="POST" action="{{ route('admin.jenis-motor.destroy', $it) }}">
                @csrf
                @method('DELETE')
                <button class="ml-2 text-red-600 font-semibold" onclick="return confirm('Hapus?')">Hapus</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $items->links() }}</div>
</div>
@endsection