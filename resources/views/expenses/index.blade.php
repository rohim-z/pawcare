@extends('layouts.app')

@section('title', 'Expense & Pengeluaran')

@section('content')
    <!-- header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-3xl md:text-4xl font-extrabold text-paw-darkest tracking-tight">Expense</h1>
            <p class="text-xs md:text-sm text-paw-medium mt-1">Catat dan pantau seluruh biaya pakan, medis, dan perawatan hewanmu.</p>
        </div>
        <a href="{{ route('expenses.create', $selectedPetId ? ['pet_id' => $selectedPetId] : []) }}"
           class="inline-flex items-center gap-2 bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold px-5 py-2.5 rounded-full transition shrink-0 self-start sm:self-auto">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Pengeluaran</span>
        </a>
    </div>

    <!-- notifikasi -->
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
            <p class="text-xs text-paw-medium mt-1 max-w-md mx-auto">Tambahkan profil hewan terlebih dahulu untuk mulai mencatat pengeluaran perawatannya.</p>
            <a href="{{ route('pets.create') }}"
               class="inline-flex items-center gap-2 bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold px-5 py-2.5 rounded-full transition mt-4">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Hewan</span>
            </a>
        </div>
    @else
        <!-- filter -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('expenses.index', array_filter(['category' => $selectedCategory])) }}"
                   class="inline-flex items-center px-5 py-2.5 rounded-full text-xs font-semibold transition {{ !$selectedPetId ? 'bg-paw-dark text-white shadow-sm' : 'bg-white text-paw-darkest border border-paw-medium/40 hover:border-paw-medium' }}">
                    Semua hewan
                </a>

                @foreach($pets as $pet)
                    <a href="{{ route('expenses.index', array_filter(['pet_id' => $pet->id, 'category' => $selectedCategory])) }}"
                       class="inline-flex items-center gap-2 pl-2 pr-4 py-1.5 rounded-full text-xs font-semibold transition {{ $selectedPetId == $pet->id ? 'bg-paw-dark text-white shadow-sm' : 'bg-white text-paw-darkest border border-paw-medium/40 hover:border-paw-medium' }}">
                        <img src="{{ $pet->photo ? asset('storage/' . $pet->photo) : asset('images/catanddog.png') }}"
                             alt="{{ $pet->name }}"
                             class="w-6 h-6 rounded-full object-cover bg-paw-light">
                        <span>{{ $pet->name }}</span>
                    </a>
                @endforeach
            </div>

            <div class="flex flex-wrap items-center gap-2 self-start md:self-auto">
                <a href="{{ route('expenses.index', array_filter(['pet_id' => $selectedPetId])) }}"
                   class="inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold transition {{ !$selectedCategory ? 'bg-paw-dark text-white shadow-sm' : 'bg-white text-paw-darkest border border-paw-medium/40 hover:border-paw-medium' }}">
                    Semua
                </a>

                @foreach($categories as $category)
                    <a href="{{ route('expenses.index', array_filter(['pet_id' => $selectedPetId, 'category' => $category])) }}"
                       class="inline-flex items-center px-4 py-2 rounded-full text-xs font-semibold transition {{ $selectedCategory === $category ? 'bg-paw-dark text-white shadow-sm' : 'bg-white text-paw-darkest border border-paw-medium/40 hover:border-paw-medium' }}">
                        {{ $category }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- ringkasan -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-paw-sage rounded-2xl border border-paw-medium p-5">
                <p class="text-xs font-medium text-paw-darkest">Total pengeluaran</p>
                <p class="font-heading text-2xl font-extrabold text-paw-darkest mt-1">
                    Rp {{ number_format($totalExpense, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-paw-dark mt-1">
                    Akumulasi seluruh biaya tercatat
                </p>
            </div>

            <div class="bg-paw-sage rounded-2xl border border-paw-medium p-5">
                <p class="text-xs font-medium text-paw-darkest">Pengeluaran bulan ini</p>
                <p class="font-heading text-2xl font-extrabold text-paw-darkest mt-1">
                    Rp {{ number_format($thisMonthExpense, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-paw-dark mt-1">
                    Periode {{ now()->translatedFormat('F Y') }}
                </p>
            </div>

            <div class="bg-paw-sage rounded-2xl border border-paw-medium p-5">
                <p class="text-xs font-medium text-paw-darkest">Total transaksi</p>
                <p class="font-heading text-2xl font-extrabold text-paw-darkest mt-1">
                    {{ $expenses->count() }} Transaksi
                </p>
                <p class="text-[11px] text-paw-dark mt-1">
                    {{ $selectedCategory ? 'Kategori ' . $selectedCategory : 'Semua kategori pengeluaran' }}
                </p>
            </div>
        </div>

        <!-- donut chart -->
        @if($categoryBreakdown->isNotEmpty())
            <div class="bg-white rounded-3xl border border-paw-medium p-5 md:p-6 shadow-sm mb-7">
                <div class="mb-5">
                    <h2 class="font-heading text-base md:text-lg font-extrabold text-paw-darkest">
                        Ringkasan Kategori Pengeluaran
                    </h2>
                    <p class="text-xs text-paw-medium">
                        Proporsi biaya berdasarkan jenis kebutuhan {{ $selectedPetId ? $pets->firstWhere('id', $selectedPetId)?->name : 'semua hewan' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-6 lg:gap-8">
                    <div class="lg:col-span-5 flex items-center justify-center">
                        <div class="relative w-52 h-52 sm:w-56 sm:h-56">
                            <canvas id="expenseDonutChart"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center px-4">
                                <span class="text-[11px] font-medium text-paw-medium">Total</span>
                                <span class="font-heading text-base sm:text-lg font-extrabold text-paw-darkest leading-tight mt-0.5">
                                    Rp {{ number_format($totalExpense, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-7 space-y-4">
                        @foreach($categoryBreakdown as $item)
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="w-3 h-3 rounded-full shrink-0" style="background-color: {{ $item['color'] }};"></span>
                                        <span class="text-xs sm:text-sm font-bold text-paw-darkest truncate">
                                            {{ $item['category'] }}
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-2.5 shrink-0">
                                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-paw-light text-paw-darkest">
                                            {{ $item['percentage'] }}%
                                        </span>
                                        <span class="font-heading text-xs sm:text-sm font-extrabold text-paw-darkest w-28 text-right">
                                            Rp {{ number_format($item['amount'], 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="w-full h-2 rounded-full bg-paw-light overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-500"
                                         style="width: {{ max($item['percentage'], 2) }}%; background-color: {{ $item['color'] }};"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        @if($expenses->isEmpty())
            <div class="bg-paw-cream rounded-2xl border border-paw-medium p-10 text-center">
                <div class="w-12 h-12 rounded-2xl bg-paw-light text-paw-medium flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="wallet" class="w-6 h-6"></i>
                </div>
                <h2 class="font-heading text-base font-bold text-paw-darkest">Belum ada catatan pengeluaran</h2>
                <p class="text-xs text-paw-medium mt-1 max-w-md mx-auto">Mulai catat pembelian pakan, pasir, grooming, atau biaya dokter hewan di sini.</p>
                <a href="{{ route('expenses.create', $selectedPetId ? ['pet_id' => $selectedPetId] : []) }}"
                   class="inline-flex items-center gap-2 bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold px-5 py-2.5 rounded-full transition mt-4">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Catat Pengeluaran Pertama</span>
                </a>
            </div>
        @else
            <!-- daftar transaksi -->
            <div class="space-y-7">
                @foreach($groupedExpenses as $monthYear => $items)
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-baseline gap-2">
                                <h2 class="font-heading text-sm font-extrabold text-paw-darkest">{{ $monthYear }}</h2>
                                <span class="text-[11px] font-medium text-paw-medium">{{ $items->count() }} transaksi</span>
                            </div>
                            <span class="text-xs font-bold text-paw-dark">
                                Subtotal: Rp {{ number_format($items->sum('amount'), 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="space-y-3.5">
                            @foreach($items as $expense)
                                @php
                                    $iconName = match($expense->category) {
                                        'Pakan' => 'shopping-bag',
                                        'Medis & Vaksin' => 'stethoscope',
                                        'Grooming' => 'scissors',
                                        'Perlengkapan' => 'package',
                                        default => 'wallet',
                                    };
                                @endphp

                                <div class="bg-white rounded-3xl border border-paw-medium p-5 shadow-sm flex items-start gap-4">
                                    <!-- ikon -->
                                    <div class="w-12 h-12 rounded-2xl bg-paw-sage/60 text-paw-darkest flex items-center justify-center shrink-0">
                                        <i data-lucide="{{ $iconName }}" class="w-5 h-5"></i>
                                    </div>

                                    <!-- isi kartu -->
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                            <div>
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <h3 class="font-heading text-base md:text-lg font-extrabold text-paw-darkest leading-tight">
                                                        {{ $expense->title }}
                                                    </h3>
                                                    <span class="text-[11px] font-bold bg-paw-sage/70 text-paw-darkest px-2.5 py-0.5 rounded-full">
                                                        {{ $expense->pet->name }}
                                                    </span>
                                                    <span class="text-[11px] font-semibold bg-paw-light text-paw-medium px-2.5 py-0.5 rounded-full">
                                                        {{ $expense->category }}
                                                    </span>
                                                </div>

                                                <div class="flex flex-wrap items-center gap-1.5 text-xs text-paw-medium mt-1">
                                                    <span class="font-extrabold text-paw-dark">
                                                        Rp {{ number_format($expense->amount, 0, ',', '.') }}
                                                    </span>
                                                    <span>•</span>
                                                    <span>{{ $expense->expense_date->translatedFormat('d M Y') }}</span>
                                                </div>
                                            </div>

                                            <!-- tombol aksi -->
                                            <div class="flex items-center gap-2 shrink-0">
                                                <a href="{{ route('expenses.edit', $expense->id) }}"
                                                   class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold transition">
                                                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                                    <span>Edit</span>
                                                </a>

                                                <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus pengeluaran ini?')">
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

                                        <!-- catatan -->
                                        @if($expense->notes)
                                            <div class="mt-2.5 w-full bg-paw-light/85 rounded-lg px-3.5 py-2 text-xs text-paw-darkest">
                                                {{ $expense->notes }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @endif
@endsection

@push('scripts')
    @if(isset($categoryBreakdown) && $categoryBreakdown->isNotEmpty())
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const donutCtx = document.getElementById('expenseDonutChart').getContext('2d');
            const breakdownData = @json($categoryBreakdown);

            new Chart(donutCtx, {
                type: 'doughnut',
                data: {
                    labels: breakdownData.map(item => item.category),
                    datasets: [{
                        data: breakdownData.map(item => item.amount),
                        backgroundColor: breakdownData.map(item => item.color),
                        borderColor: '#FFFFFF',
                        borderWidth: 3,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    cutout: '68%',
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#051F20',
                            titleColor: '#DAF1DE',
                            bodyColor: '#FFFFFF',
                            padding: 12,
                            cornerRadius: 12,
                            displayColors: true,
                            usePointStyle: true,
                            callbacks: {
                                label: function (context) {
                                    const value = context.parsed || 0;
                                    const pct = breakdownData[context.dataIndex]?.percentage ?? 0;
                                    return ' Rp ' + value.toLocaleString('id-ID') + ' (' + pct + '%)';
                                }
                            }
                        }
                    }
                }
            });
        </script>
    @endif
@endpush