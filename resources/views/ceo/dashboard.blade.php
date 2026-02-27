@extends('layouts.app')

@section('header_title', 'CEO Dashboard & Analytics')

@section('content')
    <div class="flex flex-col">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Ikhtisar Performa Bisnis</h1>
            <p class="text-sm text-gray-500 mt-1">Data statistik kredit dan omzet perusahaan.</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-xs font-bold text-indigo-600 uppercase tracking-widest mb-1">Total Omzet</p>
                <p class="text-3xl font-bold text-gray-900">Rp {{ number_format($stats['omzet'], 0, ',', '.') }}</p>
                <p class="text-[10px] text-gray-400 mt-2">* Dari total angsuran status Lunas</p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <p class="text-xs font-bold text-indigo-600 uppercase tracking-widest mb-1">Outstanding Kredit</p>
                <p class="text-3xl font-bold text-gray-900">Rp {{ number_format($stats['sisa_kredit'], 0, ',', '.') }}</p>
                <p class="text-[10px] text-gray-400 mt-2">* Sisa kredit aktif (status Dicicil)</p>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Status Kredit</p>
                        <div class="flex space-x-4 mt-2">
                            <div>
                                <p class="text-lg font-bold text-green-600">{{ $stats['lunas'] }}</p>
                                <p class="text-[10px] text-gray-400 uppercase">Lunas</p>
                            </div>
                            <div>
                                <p class="text-lg font-bold text-blue-600">{{ $stats['dicicil'] }}</p>
                                <p class="text-[10px] text-gray-400 uppercase">Dicicil</p>
                            </div>
                            <div>
                                <p class="text-lg font-bold text-red-600">{{ $stats['macet'] }}</p>
                                <p class="text-[10px] text-gray-400 uppercase">Macet</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart -->
        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 mb-8">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Grafik Pengajuan per Bulan</h3>
            <div style="height: 300px;">
                <canvas id="pengajuanChart"></canvas>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('pengajuanChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($chartData->pluck('month')) !!},
                datasets: [{
                    label: 'Jumlah Pengajuan',
                    data: {!! json_encode($chartData->pluck('count')) !!},
                    borderColor: '#000000',
                    backgroundColor: 'rgba(0, 0, 0, 0.05)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#000000',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false,
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
@endpush