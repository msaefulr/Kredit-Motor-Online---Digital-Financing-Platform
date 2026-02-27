@extends('layouts.app')

@section('header_title', 'Monitoring Angsuran')

@section('content')
    <div class="flex flex-col">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Monitoring Angsuran</h1>
            <p class="text-sm text-gray-500 mt-1">Pantau status konfirmasi pembayaran dari pelanggan.</p>
        </div>

        <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Pelanggan</th>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Angsuran Ke</th>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Total
                                Bayar</th>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Bukti
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($angsurans as $angsuran)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-gray-900">
                                        {{ $angsuran->kredit->pengajuanKredit->pelanggan->user->name }}</div>
                                    <div class="text-xs text-gray-500">
                                        {{ $angsuran->kredit->pengajuanKredit->motor->nama_motor }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 font-medium">
                                    {{ $angsuran->angsuran_ke }} / {{ $angsuran->kredit->pengajuanKredit->jenisCicilan->tenor }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-bold">
                                    Rp {{ number_format($angsuran->total_bayar, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-status-badge :status="$angsuran->status_angsuran" />
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    @if($angsuran->bukti_bayar)
                                        <a href="{{ asset('storage/' . $angsuran->bukti_bayar) }}" target="_blank"
                                            class="text-xs text-black font-bold uppercase underline">Lihat Bukti</a>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Belum Upload</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500 italic">
                                    Tidak ada angsuran yang memerlukan monitoring saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($angsurans->hasPages())
                <div class="p-4 border-t">
                    {{ $angsurans->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection