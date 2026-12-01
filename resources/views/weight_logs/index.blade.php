@extends('layouts.app')

@section('title', 'Growth & Berat Badan')

@section('content')
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-3xl md:text-4xl font-extrabold text-paw-darkest tracking-tight">Growth</h1>
            <p class="text-xs md:text-sm text-paw-medium mt-1">Pantau grafik pertumbuhan dan riwayat perubahan berat badan hewanmu.</p>
        </div>
        <a href="{{ route('weight-logs.create', ['pet_id' => $selectedPet?->id]) }}"
           class="inline-flex items-center gap-2 bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold px-5 py-2.5 rounded-full transition shrink-0 self-start sm:self-auto">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Catat Berat Badan</span>
        </a>
    </div>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="mb-5 px-4 py-3 rounded-xl bg-paw-sage/50 border border-paw-medium text-paw-darkest text-xs font-medium flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-paw-dark hover:text-paw-darkest">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    @endif

    @if($pets->isEmpty())
        <div class="bg-paw-cream rounded-2xl border border-paw-medium p-10 text-center">
            <div class="w-12 h-12 rounded-2xl bg-paw-light text-paw-medium flex items-center justify-center mx-auto mb-3">
                <i data-lucide="paw-print" class="w-6 h-6"></i>
            </div>
            <h2 class="font-heading text-base font-bold text-paw-darkest">Belum ada hewan peliharaan</h2>
            <p class="text-xs text-paw-medium mt-1 max-w-md mx-auto">Tambahkan profil hewan terlebih dahulu untuk mulai memantau grafik pertumbuhannya.</p>
            <a href="{{ route('pets.create') }}"
               class="inline-flex items-center gap-2 bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold px-5 py-2.5 rounded-full transition mt-4">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Hewan</span>
            </a>
        </div>
    @else
        <!-- Pil Pilih Hewan -->
        <div class="flex flex-wrap items-center gap-2.5 mb-7">
            @foreach($pets as $pet)
                <a href="{{ route('weight-logs.index', ['pet_id' => $pet->id]) }}"
                   class="inline-flex items-center gap-2 pl-2 pr-4 py-1.5 rounded-full text-xs font-semibold transition {{ $selectedPet && $selectedPet->id === $pet->id ? 'bg-paw-dark text-white shadow-sm' : 'bg-white text-paw-darkest border border-paw-medium/40 hover:border-paw-medium' }}">
                    <img src="{{ $pet->photo ? asset('storage/' . $pet->photo) : asset('images/catanddog.png') }}"
                         alt="{{ $pet->name }}"
                         class="w-6 h-6 rounded-full object-cover bg-paw-light">
                    <span>{{ $pet->name }}</span>
                </a>
            @endforeach
        </div>

        @php
            $latestWeight = $logs->first()?->weight;
            $previousWeight = $logs->skip(1)->first()?->weight;
            $diffWeight = ($latestWeight !== null && $previousWeight !== null)
                ? round($latestWeight - $previousWeight, 2)
                : null;
        @endphp

        <!-- 3 Kartu Ringkasan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-paw-sage rounded-2xl border border-paw-medium p-5">
                <p class="text-xs font-medium text-paw-darkest">Berat saat ini ({{ $selectedPet->name }})</p>
                <p class="font-heading text-2xl font-extrabold text-paw-darkest mt-1">
                    {{ $latestWeight !== null ? number_format($latestWeight, 1, ',', '.') . ' kg' : '- kg' }}
                </p>
                <p class="text-[11px] text-paw-dark mt-1">
                    {{ $logs->first() ? 'Diperbarui ' . $logs->first()->recorded_date->translatedFormat('d M Y') : 'Belum ada data berat' }}
                </p>
            </div>

            <div class="bg-paw-sage rounded-2xl border border-paw-medium p-5">
                <p class="text-xs font-medium text-paw-darkest">Perubahan terakhir</p>
                <p class="font-heading text-2xl font-extrabold text-paw-darkest mt-1">
                    @if($diffWeight === null)
                        -
                    @elseif($diffWeight > 0)
                        +{{ number_format($diffWeight, 1, ',', '.') }} kg
                    @elseif($diffWeight < 0)
                        {{ number_format($diffWeight, 1, ',', '.') }} kg
                    @else
                        0,0 kg (Stabil)
                    @endif
                </p>
                <p class="text-[11px] text-paw-dark mt-1">
                    Dibandingkan pencatatan sebelumnya
                </p>
            </div>

            <div class="bg-paw-sage rounded-2xl border border-paw-medium p-5">
                <p class="text-xs font-medium text-paw-darkest">Total pencatatan</p>
                <p class="font-heading text-2xl font-extrabold text-paw-darkest mt-1">
                    {{ $logs->count() }} Log
                </p>
                <p class="text-[11px] text-paw-dark mt-1">
                    Riwayat penimbangan {{ $selectedPet->name }}
                </p>
            </div>
        </div>

        @if($logs->isEmpty())
            <div class="bg-paw-cream rounded-2xl border border-paw-medium p-10 text-center">
                <div class="w-12 h-12 rounded-2xl bg-paw-light text-paw-medium flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="trending-up" class="w-6 h-6"></i>
                </div>
                <h2 class="font-heading text-base font-bold text-paw-darkest">Belum ada log berat badan untuk {{ $selectedPet->name }}</h2>
                <p class="text-xs text-paw-medium mt-1 max-w-md mx-auto">Mulai catat berat badan secara rutin untuk melihat grafik perkembangan {{ $selectedPet->name }}.</p>
                <a href="{{ route('weight-logs.create', ['pet_id' => $selectedPet->id]) }}"
                   class="inline-flex items-center gap-2 bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold px-5 py-2.5 rounded-full transition mt-4">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Catat Berat Pertama</span>
                </a>
            </div>
        @else
            <!-- Kartu Grafik Pertumbuhan -->
            <div class="bg-white rounded-3xl border border-paw-medium p-5 md:p-6 shadow-sm mb-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="font-heading text-base md:text-lg font-extrabold text-paw-darkest">
                            Grafik Berat Badan {{ $selectedPet->name }}
                        </h2>
                        <p class="text-xs text-paw-medium">Perkembangan berat badan dalam satuan kilogram (kg)</p>
                    </div>
                </div>

                <div class="h-64 w-full">
                    <canvas id="weightChart"></canvas>
                </div>
            </div>

            <!-- Daftar Riwayat Log -->
            <div>
                <div class="flex items-baseline gap-2 mb-3">
                    <h2 class="font-heading text-sm font-extrabold text-paw-darkest">Riwayat Penimbangan</h2>
                    <span class="text-[11px] font-medium text-paw-medium">{{ $logs->count() }} catatan</span>
                </div>

                <div class="space-y-3">
                    @foreach($logs as $index => $log)
                        @php
                            $prev = $logs->get($index + 1);
                            $delta = $prev ? round($log->weight - $prev->weight, 2) : null;
                        @endphp

                        <div class="bg-white rounded-3xl border border-paw-medium p-4 md:p-5 shadow-sm flex items-start gap-3.5">
                            <div class="w-11 h-11 rounded-2xl bg-paw-sage/60 text-paw-darkest flex items-center justify-center shrink-0">
                                <i data-lucide="scale" class="w-5 h-5"></i>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2.5">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2.5">
                                            <h3 class="font-heading text-base md:text-lg font-extrabold text-paw-darkest">
                                                {{ number_format($log->weight, 2, ',', '.') }} kg
                                            </h3>

                                            @if($delta !== null)
                                                @if($delta > 0)
                                                    <span class="text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-0.5 rounded-full">
                                                        +{{ number_format($delta, 2, ',', '.') }} kg
                                                    </span>
                                                @elseif($delta < 0)
                                                    <span class="text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200 px-2.5 py-0.5 rounded-full">
                                                        {{ number_format($delta, 2, ',', '.') }} kg
                                                    </span>
                                                @else
                                                    <span class="text-[11px] font-semibold bg-paw-light text-paw-medium px-2.5 py-0.5 rounded-full">
                                                        Stabil
                                                    </span>
                                                @endif
                                            @endif
                                        </div>

                                        <p class="text-xs text-paw-medium mt-0.5">
                                            {{ $log->recorded_date->translatedFormat('d F Y') }}
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-2 shrink-0">
                                        <a href="{{ route('weight-logs.edit', $log->id) }}"
                                           class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold transition">
                                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                            <span>Edit</span>
                                        </a>

                                        <form action="{{ route('weight-logs.destroy', $log->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus log berat badan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                @if($log->notes)
                                    <div class="mt-2.5 w-full bg-paw-light/85 rounded-lg px-3.5 py-2 text-xs text-paw-darkest">
                                        {{ $log->notes }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    @endif
@endsection

@push('scripts')
    @if(isset($logs) && $logs->isNotEmpty())
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('weightChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        label: 'Berat Badan (kg)',
                        data: @json($chartData),
                        borderColor: '#163832',
                        backgroundColor: 'rgba(142, 182, 155, 0.28)',
                        borderWidth: 3,
                        pointBackgroundColor: '#051F20',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        fill: true,
                        tension: 0.35
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#051F20',
                            padding: 10,
                            cornerRadius: 10,
                            callbacks: {
                                label: function (context) {
                                    return ' ' + context.parsed.y + ' kg';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#235347', font: { size: 11 } }
                        },
                        y: {
                            beginAtZero: false,
                            grid: { color: 'rgba(35, 83, 71, 0.1)' },
                            ticks: {
                                color: '#235347',
                                font: { size: 11 },
                                callback: function (value) {
                                    return value + ' kg';
                                }
                            }
                        }
                    }
                }
            });
        </script>
    @endif
@endpush