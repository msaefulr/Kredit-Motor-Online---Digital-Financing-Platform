@extends('layouts.app')

@section('header_title', 'Pipeline Pengajuan')

@section('content')
    <div class="flex flex-col">
        <div class="mb-10">
            <h1 class="text-3xl font-black text-gray-900 tracking-tight">Monitoring Pengajuan.</h1>
            <p class="text-gray-500 font-semibold mt-1">Pantau dan kelola seluruh pengajuan kredit yang masuk ke sistem.</p>
        </div>

        <!-- Smart Filters -->
        <x-card class="mb-10 !bg-gray-50/50 border-none shadow-none">
            <form action="{{ route('marketing.pengajuan.index') }}" method="GET"
                class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
                <div class="md:col-span-3">
                    <label for="status"
                        class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 px-1">Filter
                        Status</label>
                    <select name="status" id="status"
                        class="w-full h-12 px-4 rounded-xl border-gray-100 bg-white text-gray-900 font-bold focus:ring-black focus:border-black transition-all">
                        <option value="">Semua Status</option>
                        <option value="Menunggu" {{ request('status') === 'Menunggu' ? 'selected' : '' }}>Menunggu Verifikasi
                        </option>
                        <option value="Diproses" {{ request('status') === 'Diproses' ? 'selected' : '' }}>Sedang Diproses
                        </option>
                        <option value="Bermasalah" {{ request('status') === 'Bermasalah' ? 'selected' : '' }}>Terdapat Masalah
                        </option>
                        <option value="Diterima" {{ request('status') === 'Diterima' ? 'selected' : '' }}>Telah Diterima
                        </option>
                    </select>
                </div>
                <div class="md:col-span-6">
                    <label for="search"
                        class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3 px-1">Cari
                        Pelanggan</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                        placeholder="Nama atau alamat email pelanggan..."
                        class="w-full h-12 px-4 rounded-xl border-gray-100 bg-white text-gray-900 font-semibold focus:ring-black focus:border-black transition-all">
                </div>
                <div class="md:col-span-3 flex gap-3">
                    <x-button type="submit" variant="primary" class="flex-1 h-12 !rounded-xl">
                        Terapkan
                    </x-button>
                    <a href="{{ route('marketing.pengajuan.index') }}"
                        class="flex-1 h-12 px-4 bg-white border border-gray-100 text-gray-400 font-bold text-xs uppercase tracking-widest rounded-xl hover:bg-gray-50 flex items-center justify-center transition-all">
                        Reset
                    </a>
                </div>
            </form>
        </x-card>

        <x-table>
            <x-slot name="header">
                <th class="px-6 py-4">Nasabah</th>
                <th class="px-6 py-4">Tanggal Masuk</th>
                <th class="px-6 py-4">Status</th>
                <th class="px-6 py-4 text-right">Aksi</th>
            </x-slot>

            @forelse ($pengajuans as $pengajuan)
                <tr class="hover:bg-gray-50/80 transition-all group">
                    <td class="px-6 py-5 whitespace-nowrap">
                        <div class="flex items-center gap-4">
                            <div
                                class="h-10 w-10 rounded-xl bg-gray-50 border border-gray-100 flex items-center justify-center text-gray-400 font-black text-xs uppercase">
                                {{ substr($pengajuan->pelanggan->user->name, 0, 1) }}
                            </div>
                            <div class="flex flex-col">
                                <span
                                    class="font-black text-gray-900 leading-tight">{{ $pengajuan->pelanggan->user->name }}</span>
                                <span
                                    class="text-[10px] font-bold text-gray-400 mt-1">{{ $pengajuan->pelanggan->user->email }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-5 whitespace-nowrap">
                        <span
                            class="text-gray-500 font-bold text-xs uppercase">{{ $pengajuan->created_at->format('d M Y') }}</span>
                        <span class="text-[10px] text-gray-300 block font-bold">{{ $pengajuan->created_at->format('H:i') }}
                            WIB</span>
                    </td>
                    <td class="px-6 py-5 whitespace-nowrap">
                        @php
                            $statusType = match ($pengajuan->status_pengajuan) {
                                'Diterima' => 'success',
                                'Diproses' => 'info',
                                'Menunggu' => 'warning',
                                'Bermasalah', 'Ditolak' => 'danger',
                                default => 'default'
                            };
                        @endphp
                        <x-badge :type="$statusType">{{ strtoupper($pengajuan->status_pengajuan) }}</x-badge>
                    </td>
                    <td class="px-6 py-5 whitespace-nowrap text-right">
                        <a href="{{ route('marketing.pengajuan.show', $pengajuan) }}">
                            <x-button variant="secondary"
                                class="!py-2.5 !px-5 !text-[10px] opacity-0 group-hover:opacity-100 transition-opacity">
                                Verifikasi Data
                            </x-button>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-24 text-center">
                        <div class="flex flex-col items-center">
                            <div
                                class="h-20 w-20 bg-gray-50 rounded-[2rem] flex items-center justify-center text-gray-200 mb-6 border border-gray-100">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <p class="text-gray-400 font-bold text-sm uppercase tracking-widest">Tidak ada pengajuan yang
                                ditemukan.</p>
                        </div>
                    </td>
                </tr>
            @endforelse

            @if($pengajuans->hasPages())
                <x-slot name="footer">
                    <td colspan="4" class="px-6 py-4">
                        {{ $pengajuans->links() }}
                    </td>
                </x-slot>
            @endif
        </x-table>
    </div>
@endsection