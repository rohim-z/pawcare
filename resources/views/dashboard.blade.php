@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $namaBulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $hariIniTeks = $namaHari[now()->dayOfWeek] . ', ' . now()->day . ' ' . $namaBulan[now()->month] . ' ' . now()->year;
        $bulanTahunTeks = $namaBulan[now()->month] . ' ' . now()->year;
        $bulanSajaTeks = $namaBulan[now()->month];
        $jadwalBelumSelesai = $reminderSchedules->where('status', '!=', 'completed')->count();
    @endphp

    <!-- Header Sapaan -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-3xl md:text-4xl font-extrabold text-paw-darkest tracking-tight">
                Halo, {{ explode(' ', Auth::user()->name ?? 'User')[0] }}
            </h1>
            <p class="text-xs md:text-sm text-paw-medium mt-1">
                {{ $hariIniTeks }} &bull;
                {{ $jadwalBelumSelesai > 0
                    ? 'Ada ' . $jadwalBelumSelesai . ' jadwal perawatan yang perlu dicek.'
                    : 'Semua jadwal perawatan sudah terkendali.' }}
            </p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('pets.create') }}"
            class="inline-flex items-center gap-2 bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold px-5 py-2.5 rounded-full transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Hewan</span>
            </a>
        </div>
    </div>

    <!-- Profil Hewan Peliharaan -->
    <div class="mb-6">
        @if($pets->isEmpty())
            <div class="bg-white rounded-3xl border border-paw-medium p-6 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-sm">
                <div>
                    <h2 class="font-heading text-base font-extrabold text-paw-darkest">Belum ada hewan peliharaan</h2>
                    <p class="text-xs text-paw-medium mt-0.5">Tambahkan profil kucing atau anjing pertamamu untuk mulai mencatat perawatan.</p>
                </div>
                <a href="{{ route('pets.create') }}"
                   class="inline-flex items-center gap-2 bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold px-5 py-2.5 rounded-full transition shrink-0">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Tambah Hewan</span>
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach($pets as $pet)
                    @php
                        $currentWeight = $latestWeights[$pet->id] ?? $pet->weight;
                    @endphp
                    <a href="{{ route('pets.show', $pet->id) }}"
                       class="bg-white rounded-3xl border border-paw-medium p-4 flex items-center gap-4 hover:border-paw-dark transition shadow-sm group">
                        <img src="{{ $pet->photo ? asset('storage/' . $pet->photo) : asset('images/catanddog.png') }}"
                             alt="{{ $pet->name }}"
                             class="w-16 h-16 rounded-full object-cover border border-paw-medium bg-paw-light shrink-0">
                        <div class="min-w-0 flex-1">
                            <h2 class="font-heading text-base font-extrabold text-paw-darkest truncate group-hover:text-paw-dark transition">
                                {{ $pet->name }}
                            </h2>
                            <p class="text-xs text-paw-medium truncate">
                                {{ $pet->species ?? 'Hewan' }}{{ $pet->breed ? ', ' . $pet->breed : '' }}
                            </p>
                            <div class="flex flex-wrap items-center gap-2 mt-2">
                                <span class="text-[11px] font-semibold bg-paw-sage/60 text-paw-darkest px-2.5 py-0.5 rounded-full">
                                    {{ $currentWeight ? number_format((float) $currentWeight, 1) . ' kg' : '- kg' }}
                                </span>
                                @if($pet->gender)
                                    <span class="text-[11px] font-medium bg-paw-light text-paw-dark px-2.5 py-0.5 rounded-full">
                                        {{ $pet->gender }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-paw-medium group-hover:text-paw-darkest shrink-0"></i>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Kartu Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
        <div class="bg-paw-sage rounded-3xl border border-paw-medium p-5">
            <p class="text-xs font-semibold text-paw-darkest">Vaksin berikutnya</p>
            <p class="font-heading text-2xl font-extrabold text-paw-darkest mt-1.5">
                {{ $nextVaccine ? $nextVaccine->scheduled_date->translatedFormat('d M') : '-' }}
            </p>
            <p class="text-[11px] text-paw-dark mt-1 truncate">
                {{ $nextVaccine ? $nextVaccine->title . ' (' . ($nextVaccine->pet->name ?? '-') . ')' : 'Belum ada jadwal vaksin' }}
            </p>
        </div>

        <div class="bg-paw-sage rounded-3xl border border-paw-medium p-5">
            <p class="text-xs font-semibold text-paw-darkest">Grooming berikutnya</p>
            <p class="font-heading text-2xl font-extrabold text-paw-darkest mt-1.5">
                {{ $nextGrooming ? $nextGrooming->scheduled_date->translatedFormat('d M') : '-' }}
            </p>
            <p class="text-[11px] text-paw-dark mt-1 truncate">
                {{ $nextGrooming ? $nextGrooming->title . ' (' . ($nextGrooming->pet->name ?? '-') . ')' : 'Belum ada jadwal grooming' }}
            </p>
        </div>

        <div class="bg-paw-sage rounded-3xl border border-paw-medium p-5">
            <p class="text-xs font-semibold text-paw-darkest">Jadwal minggu ini</p>
            <p class="font-heading text-2xl font-extrabold text-paw-darkest mt-1.5">
                {{ $thisWeekSchedules->count() }}
            </p>
            <p class="text-[11px] text-paw-dark mt-1">
                {{ $thisWeekCompletedCount }} dari {{ $thisWeekSchedules->count() }} sudah selesai
            </p>
        </div>

        <div class="bg-paw-sage rounded-3xl border border-paw-medium p-5">
            <p class="text-xs font-semibold text-paw-darkest">Pengeluaran {{ $bulanSajaTeks }}</p>
            <p class="font-heading text-2xl font-extrabold text-paw-darkest mt-1.5 truncate">
                Rp {{ number_format($monthlyExpense, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-paw-dark mt-1">
                {{ $monthlyExpenseCount > 0 ? $monthlyExpenseCount . ' transaksi bulan ini' : 'Belum ada transaksi' }}
            </p>
        </div>
    </div>

    <!-- Pengingat Jadwal & Kalender -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6">
        <div class="bg-white rounded-3xl border border-paw-medium p-6 flex flex-col shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="font-heading text-base md:text-lg font-extrabold text-paw-darkest">Pengingat dan jadwal</h2>
                    <p class="text-[11px] text-paw-medium">Centang lingkaran jika perawatan sudah selesai</p>
                </div>
                <a href="{{ route('care-schedules.index') }}" class="text-xs font-semibold text-paw-dark hover:text-paw-darkest">
                    Lihat semua
                </a>
            </div>

            @if($reminderSchedules->isEmpty())
                <div class="flex-1 flex flex-col items-center justify-center text-center py-10 px-4 rounded-2xl border border-paw-medium/40 bg-paw-light/40">
                    <p class="text-xs font-semibold text-paw-darkest">Belum ada jadwal perawatan</p>
                    <p class="text-[11px] text-paw-medium mt-1">Jadwal vaksin, grooming, atau obat akan muncul di sini setelah dibuat.</p>
                </div>
            @else
                <div class="space-y-2.5 flex-1">
                    @foreach($reminderSchedules as $item)
                        @php
                            $isDone = $item->status === 'completed';
                            $isOverdue = !$isDone && $item->scheduled_date->lt(today());
                        @endphp
                        <div class="flex items-center justify-between gap-3 p-3 rounded-2xl border {{ $isDone ? 'bg-paw-light/40 border-paw-light' : 'bg-paw-light/70 border-paw-medium/40' }}">
                            <div class="flex items-center gap-3 min-w-0">
                                <form action="{{ route('care-schedules.toggle', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="Tandai selesai"
                                            class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition shrink-0 {{ $isDone ? 'bg-paw-dark border-paw-dark text-white' : 'border-paw-dark bg-white hover:bg-paw-sage/50' }}">
                                        @if($isDone)
                                            <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                        @endif
                                    </button>
                                </form>

                                <img src="{{ $item->pet && $item->pet->photo ? asset('storage/' . $item->pet->photo) : asset('images/catanddog.png') }}"
                                     alt="{{ $item->pet->name ?? 'Hewan' }}"
                                     class="w-9 h-9 rounded-full object-cover border border-paw-medium bg-white shrink-0">

                                <div class="min-w-0">
                                    <p class="text-xs font-bold truncate {{ $isDone ? 'line-through text-paw-medium' : 'text-paw-darkest' }}">
                                        {{ $item->title }}
                                    </p>
                                    <p class="text-[11px] text-paw-medium truncate">
                                        {{ $item->pet->name ?? '-' }} &bull; {{ $item->category }}
                                    </p>
                                </div>
                            </div>

                            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full shrink-0 {{ $isDone ? 'bg-paw-light text-paw-medium' : ($isOverdue ? 'bg-red-100 text-red-700' : 'bg-paw-sage/70 text-paw-darkest') }}">
                                {{ $item->scheduled_date->isToday() ? 'Hari Ini' : $item->scheduled_date->translatedFormat('d M') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="bg-white rounded-3xl border border-paw-medium p-6 flex flex-col justify-between shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-heading text-base md:text-lg font-extrabold text-paw-darkest">{{ $bulanTahunTeks }}</h2>
                <span class="text-[11px] font-semibold bg-paw-sage/60 text-paw-darkest px-3 py-1 rounded-full">
                    {{ $thisMonthSchedules->count() }} kegiatan bulan ini
                </span>
            </div>

            <div class="grid grid-cols-7 text-center text-[11px] font-bold text-paw-medium mb-2">
                <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
            </div>

            @php
                $startOfMonth = now()->startOfMonth();
                $daysInMonth = now()->daysInMonth;
                $startDayOfWeek = $startOfMonth->dayOfWeekIso;
                $today = now()->day;
            @endphp

            <div class="grid grid-cols-7 gap-y-2 text-center text-xs font-semibold text-paw-darkest my-auto">
                @for($i = 1; $i < $startDayOfWeek; $i++)
                    <span></span>
                @endfor

                @for($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $hasEvent = in_array($day, $scheduledDays);
                    @endphp
                    <div class="py-1 flex flex-col items-center justify-center">
                        @if($day == $today)
                            <span class="w-8 h-8 rounded-full bg-paw-dark text-white flex items-center justify-center font-bold shadow-sm">
                                {{ $day }}
                            </span>
                        @elseif($hasEvent)
                            <span class="w-8 h-8 rounded-full bg-paw-sage/70 text-paw-darkest flex items-center justify-center font-bold">
                                {{ $day }}
                            </span>
                        @else
                            <span class="w-8 h-8 flex items-center justify-center text-paw-darkest">
                                {{ $day }}
                            </span>
                        @endif
                    </div>
                @endfor
            </div>

            <div class="mt-4 pt-3 border-t border-paw-light flex items-center justify-end gap-4 text-[11px] text-paw-medium">
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-paw-dark"></span> Hari ini
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-paw-sage"></span> Ada jadwal
                </span>
            </div>
        </div>
    </div>

    <!-- Grafik Berat Badan & Pengeluaran -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <div class="bg-white rounded-3xl border border-paw-medium p-6 flex flex-col justify-between shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="font-heading text-base md:text-lg font-extrabold text-paw-darkest">Grafik Berat Badan</h2>
                    <p class="text-[11px] text-paw-medium">Perkembangan berat badan dalam satuan kilogram (kg)</p>
                </div>
                <a href="{{ route('weight-logs.index') }}" class="text-xs font-semibold text-paw-dark hover:text-paw-darkest shrink-0">
                    Detail
                </a>
            </div>

            @if(empty($weightDatasets))
                <div class="h-52 rounded-2xl border border-paw-medium/40 bg-paw-light/40 flex flex-col items-center justify-center text-center p-4">
                    <p class="text-xs font-semibold text-paw-darkest">Belum ada log berat badan</p>
                    <p class="text-[11px] text-paw-medium mt-1">Mulai catat berat badan di menu Growth untuk melihat grafik pertumbuhannya.</p>
                </div>
            @else
                <div class="h-56 w-full">
                    <canvas id="dashboardWeightChart"></canvas>
                </div>
            @endif
        </div>

        <div class="bg-white rounded-3xl border border-paw-medium p-6 flex flex-col justify-between shadow-sm">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="font-heading text-base md:text-lg font-extrabold text-paw-darkest">Pengeluaran bulan ini</h2>
                        <p class="text-[11px] text-paw-medium">Rincian per kategori, {{ $bulanSajaTeks }}</p>
                    </div>
                    <a href="{{ route('expenses.index') }}" class="text-xs font-semibold text-paw-dark hover:text-paw-darkest">
                        Detail
                    </a>
                </div>

                <div class="space-y-3.5">
                    @foreach($expenseByCategory as $row)
                        <div>
                            <div class="flex justify-between text-xs font-medium text-paw-darkest mb-1">
                                <span>{{ $row['category'] }}</span>
                                <span class="font-bold">Rp {{ number_format($row['amount'], 0, ',', '.') }}</span>
                            </div>
                            <div class="w-full h-2.5 bg-paw-light rounded-full overflow-hidden">
                                <div class="h-full bg-paw-dark rounded-full transition-all duration-300"
                                     style="width: {{ $row['percentage'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-4 mt-5 border-t border-paw-light flex items-center justify-between">
                <span class="text-xs font-semibold text-paw-medium">Total {{ $bulanSajaTeks }}</span>
                <span class="font-heading text-lg font-extrabold text-paw-darkest">
                    Rp {{ number_format($monthlyExpense, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @if(!empty($weightDatasets))
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const weightCtx = document.getElementById('dashboardWeightChart');
            if (weightCtx) {
                new Chart(weightCtx, {
                    type: 'line',
                    data: {
                        labels: @json($weightLabels),
                        datasets: @json($weightDatasets)
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: {{ count($weightDatasets) > 1 ? 'true' : 'false' }},
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    boxWidth: 8,
                                    color: '#051F20',
                                    font: { size: 11, weight: '600' }
                                }
                            },
                            tooltip: {
                                backgroundColor: '#051F20',
                                padding: 10,
                                cornerRadius: 10,
                                callbacks: {
                                    label: function (context) {
                                        return ' ' + context.dataset.label + ': ' + context.parsed.y + ' kg';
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
            }
        </script>
    @endif
@endpush