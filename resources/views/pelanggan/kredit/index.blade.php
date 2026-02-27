@extends('layouts.app')

@section('header_title', 'Status Kredit Anda')

@section('content')
  <div class="flex flex-col">
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
      <div>
        <h1 class="text-3xl font-black text-gray-900 tracking-tight">Kredit Saya.</h1>
        <p class="text-gray-500 font-semibold mt-1">Daftar kontrak pembiayaan aktif dan riwayat pengajuan Anda.</p>
      </div>
      <a href="{{ route('pengajuan-kredit.create') }}">
        <x-button variant="primary" class="flex items-center gap-2">
          <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
          </svg>
          Ajukan Kredit Baru
        </x-button>
      </a>
    </div>

    <x-table>
      <x-slot name="header">
        <th class="px-6 py-4">Status & Unit</th>
        <th class="px-6 py-4">Tanggal Mulai</th>
        <th class="px-6 py-4">Sisa Kewajiban</th>
        <th class="px-6 py-4">Progres</th>
        <th class="px-6 py-4 text-right">Manajemen</th>
      </x-slot>

      @forelse($items as $k)
        <tr class="hover:bg-gray-50/80 transition-all group">
          <td class="px-6 py-5 whitespace-nowrap">
            <div class="flex flex-col">
              <span class="font-black text-gray-900">{{ $k->pengajuanKredit?->motor?->nama_motor }}</span>
              <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-1">
                {{ $k->pengajuanKredit?->motor?->jenis?->merk }} • {{ $k->pengajuanKredit?->motor?->jenis?->jenis }}
              </span>
            </div>
          </td>
          <td class="px-6 py-5 whitespace-nowrap">
            <span
              class="text-gray-500 font-bold text-xs uppercase">{{ Carbon\Carbon::parse($k->tgl_mulai_kredit)->format('d M Y') }}</span>
          </td>
          <td class="px-6 py-5 whitespace-nowrap">
            <span class="font-black text-gray-900">Rp {{ number_format($k->sisa_kredit, 0, ',', '.') }}</span>
          </td>
          <td class="px-6 py-5 whitespace-nowrap">
            @php
              $statusType = match ($k->status_kredit) {
                'Lunas' => 'success',
                'Aktif' => 'info',
                'Menunggu' => 'warning',
                default => 'default'
              };
            @endphp
            <x-badge :type="$statusType">{{ strtoupper($k->status_kredit) }}</x-badge>
          </td>
          <td class="px-6 py-5 whitespace-nowrap text-right">
            <a href="{{ route('pelanggan.kredit.show', $k) }}">
              <x-button variant="secondary"
                class="!py-2 !px-4 !text-[10px] opacity-0 group-hover:opacity-100 transition-opacity">
                Buka Detail
              </x-button>
            </a>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="5" class="px-6 py-20 text-center">
            <div class="flex flex-col items-center">
              <div class="h-16 w-16 bg-gray-50 rounded-3xl flex items-center justify-center text-gray-200 mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
              </div>
              <p class="text-gray-400 font-bold text-sm uppercase tracking-widest">Belum ada kredit aktif.</p>
            </div>
          </td>
        </tr>
      @endforelse

      @if($items->hasPages())
        <x-slot name="footer">
          <td colspan="5" class="px-6 py-4">
            {{ $items->links() }}
          </td>
        </x-slot>
      @endif
    </x-table>
  </div>
@endsection