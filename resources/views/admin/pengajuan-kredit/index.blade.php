@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">
  <div class="flex items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl font-bold">Pengajuan Kredit</h1>
      <p class="text-sm text-gray-600 mt-1">List pengajuan dari pelanggan (cek dokumen & update status).</p>
    </div>
  </div>

  <div class="mt-4 bg-white rounded-2xl shadow p-4">
    <form class="grid md:grid-cols-3 gap-3">
      <div>
        <label class="text-sm text-gray-600">Status</label>
        <select name="status" class="mt-1 w-full rounded-xl border-gray-200">
          <option value="">Semua</option>
          @foreach($statusOptions as $opt)
            <option value="{{ $opt }}" @selected($status===$opt)>{{ $opt }}</option>
          @endforeach
        </select>
      </div>

      <div class="md:col-span-2">
        <label class="text-sm text-gray-600">Cari (nama/email/hp/motor)</label>
        <div class="mt-1 flex gap-2">
          <input name="q" value="{{ $q }}" class="w-full rounded-xl border-gray-200" placeholder="contoh: fadhil / scoopy / 08..." />
          <button class="px-4 rounded-xl bg-black text-white font-semibold">Filter</button>
        </div>
      </div>
    </form>
  </div>

  @if(session('success'))
    <div class="mt-4 p-3 rounded-xl bg-green-100 text-green-800">{{ session('success') }}</div>
  @endif

  <div class="mt-6 bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full">
      <thead class="bg-gray-50">
        <tr>
          <th class="text-left p-3 text-sm font-semibold">Tanggal</th>
          <th class="text-left p-3 text-sm font-semibold">Pelanggan</th>
          <th class="text-left p-3 text-sm font-semibold">Motor</th>
          <th class="text-left p-3 text-sm font-semibold">Tenor</th>
          <th class="text-left p-3 text-sm font-semibold">Status</th>
          <th class="text-left p-3 text-sm font-semibold">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $p)
          <tr class="border-t">
            <td class="p-3 text-sm">{{ \Carbon\Carbon::parse($p->tgl_pengajuan_kredit)->format('d M Y') }}</td>
            <td class="p-3">
              <div class="font-semibold">{{ $p->pelanggan?->nama_pelanggan }}</div>
              <div class="text-sm text-gray-600">{{ $p->pelanggan?->email }} • {{ $p->pelanggan?->no_telp }}</div>
            </td>
            <td class="p-3">
              <div class="font-semibold">{{ $p->motor?->nama_motor }}</div>
              <div class="text-sm text-gray-600">{{ $p->motor?->jenis?->merk }} - {{ $p->motor?->jenis?->jenis }}</div>
            </td>
            <td class="p-3 text-sm">{{ $p->jenisCicilan?->lama_cicilan }} bln</td>
            <td class="p-3 text-sm">
              <span class="px-3 py-1 rounded-full bg-gray-100">{{ $p->status_pengajuan }}</span>
            </td>
            <td class="p-3 text-sm">
              <a class="text-blue-600 font-semibold" href="{{ route('admin.pengajuan-kredit.show', $p) }}">Detail</a>
            </td>
          </tr>
        @empty
          <tr><td class="p-4 text-gray-600" colspan="6">Belum ada data.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">
    {{ $items->links() }}
  </div>
</div>
@endsection