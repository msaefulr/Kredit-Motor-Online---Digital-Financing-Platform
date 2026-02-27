@extends('layouts.app')

@section('header_title', 'Laporan Kredit')

@section('content')
    <div class="flex flex-col">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Laporan Kredit Keseluruhan</h1>
            <p class="text-sm text-gray-500 mt-1">Laporan data kredit pelanggan (Read-Only).</p>
        </div>

        <!-- Filters -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-8">
            <form action="{{ route('ceo.report') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="status" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Status
                        Kredit</label>
                    <select name="status" id="status"
                        class="w-full rounded-xl border-gray-200 focus:ring-black focus:border-black transition duration-150">
                        <option value="">Semua Status</option>
                        <option value="Dicicil" {{ request('status') === 'Dicicil' ? 'selected' : '' }}>Dicicil</option>
                        <option value="Macet" {{ request('status') === 'Macet' ? 'selected' : '' }}>Macet</option>
                        <option value="Lunas" {{ request('status') === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                    </select>
                </div>
                <div>
                    <label for="start_date"
                        class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Mulai Tanggal</label>
                    <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}"
                        class="w-full rounded-xl border-gray-200 focus:ring-black focus:border-black transition duration-150">
                </div>
                <div>
                    <label for="end_date" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Sampai
                        Tanggal</label>
                    <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}"
                        class="w-full rounded-xl border-gray-200 focus:ring-black focus:border-black transition duration-150">
                </div>
                <div class="flex items-end space-x-2">
                    <button type="submit"
                        class="flex-1 bg-black text-white px-4 py-2 rounded-xl font-bold text-sm hover:bg-gray-800 transition duration-150">
                        Filter
                    </button>
                    <a href="{{ route('ceo.report') }}"
                        class="bg-gray-100 text-gray-600 px-4 py-2 rounded-xl font-bold text-sm hover:bg-gray-200 transition duration-150">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white overflow-hidden shadow-sm rounded-2xl border border-gray-100">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">ID
                                Kredit</th>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Pelanggan</th>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Motor
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Total
                                Kredit</th>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Sisa
                            </th>
                            <th scope="col"
                                class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Status
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 text-sm">
                        @forelse ($kredits as $kredit)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-900">#{{ $kredit->id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-semibold text-gray-900">
                                        {{ $kredit->pengajuanKredit->pelanggan->user->name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                                    {{ $kredit->pengajuanKredit->motor->nama_motor }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap font-medium">
                                    Rp {{ number_format($kredit->total_pinjaman, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-indigo-600 font-bold">
                                    Rp {{ number_format($kredit->sisa_kredit, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <x-status-badge :status="$kredit->status_kredit" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500 italic">
                                    Tidak ada data kredit yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($kredits->hasPages())
                <div class="p-4 border-t">
                    {{ $kredits->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection