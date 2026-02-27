@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">
  <h1 class="text-2xl font-bold">Angsuran</h1>
  <p class="text-sm text-gray-600 mt-1">Approve / Reject pembayaran angsuran pelanggan.</p>

  @if(session('success'))
    <div class="mt-4 p-3 rounded-xl bg-green-100 text-green-800">{{ session('success') }}</div>
  @endif

  <div class="mt-4 bg-white rounded-2xl shadow p-4">
    <form class="flex gap-2 items-end">
      <div class="flex-1">
        <label class="text-sm text-gray-600">Filter Status</label>
        <select name="status" class="mt-1 w-full rounded-xl border-gray-200">
          <option value="">Semua</option>
          @foreach($statusOptions as $opt)
            <option value="{{ $opt }}" @selected($status===$opt)>{{ $opt }}</option>
          @endforeach
        </select>
      </div>
      <button class="px-4 py-2 rounded-xl bg-black text-white font-semibold">Filter</button>
    </form>
  </div>

  <div class="mt-6 bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full">
      <thead class="bg-gray-50">
        <tr>
          <th class="text-left p-3">Pelanggan</th>
          <th class="text-left p-3">Angsuran Ke</th>
          <th class="text-left p-3">Jatuh Tempo</th>
          <th class="text-left p-3">Total</th>
          <th class="text-left p-3">Status</th>
          <th class="text-left p-3">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $a)
          <tr class="border-t">
            <td class="p-3">
              <div class="font-semibold">{{ $a->kredit?->pengajuanKredit?->pelanggan?->nama_pelanggan }}</div>
              <div class="text-sm text-gray-600">{{ $a->kredit?->pengajuanKredit?->pelanggan?->email }}</div>
            </td>
            <td class="p-3 text-sm">{{ $a->angsuran_ke }}</td>
            <td class="p-3 text-sm">{{ $a->tgl_jatuh_tempo }}</td>
            <td class="p-3 text-sm">Rp {{ number_format($a->total_bayar, 0, ',', '.') }}</td>
            <td class="p-3 text-sm"><span class="px-3 py-1 rounded-full bg-gray-100">{{ $a->status_angsuran }}</span></td>
            <td class="p-3 text-sm">
              <a class="text-blue-600 font-semibold" href="{{ route('admin.angsuran.show', $a) }}">Detail</a>
            </td>
          </tr>
        @empty
          <tr><td class="p-4 text-gray-500" colspan="6">Belum ada data.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $items->links() }}</div>
</div>
@endsection