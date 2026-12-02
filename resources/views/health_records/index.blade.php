@extends('layouts.app')

@section('title', 'Health Records')

@section('content')
    <!-- header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="font-heading text-3xl md:text-4xl font-extrabold text-paw-darkest tracking-tight">Health Records</h1>
            <p class="text-xs md:text-sm text-paw-medium mt-1">Catat riwayat vaksinasi, pemeriksaan dokter, dan kondisi kesehatan hewanmu.</p>
        </div>
        <a href="{{ route('health-records.create') }}"
           class="inline-flex items-center gap-2 bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold px-5 py-2.5 rounded-full transition shrink-0 self-start sm:self-auto">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Rekam Medis</span>
        </a>
    </div>

    <!-- notifikasi -->
    @if(session('success'))
        <div class="mb-5 px-4 py-3 rounded-xl bg-paw-sage/50 border border-paw-medium text-paw-darkest text-xs font-medium flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-paw-dark hover:text-paw-darkest">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    @endif

    <!-- filter -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-7">
        <!-- pil hewan -->
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('health-records.index', array_filter(['record_type' => request('record_type')])) }}"
               class="inline-flex items-center px-5 py-2.5 rounded-full text-xs font-semibold transition {{ !request('pet_id') ? 'bg-paw-dark text-white shadow-sm' : 'bg-white text-paw-darkest border border-paw-medium/40 hover:border-paw-medium' }}">
                Semua hewan
            </a>

            @foreach($pets as $pet)
                <a href="{{ route('health-records.index', array_filter(['pet_id' => $pet->id, 'record_type' => request('record_type')])) }}"
                   class="inline-flex items-center gap-2 pl-2 pr-4 py-1.5 rounded-full text-xs font-semibold transition {{ request('pet_id') == $pet->id ? 'bg-paw-dark text-white shadow-sm' : 'bg-white text-paw-darkest border border-paw-medium/40 hover:border-paw-medium' }}">
                    <img src="{{ $pet->photo ? asset('storage/' . $pet->photo) : asset('images/catanddog.png') }}"
                         alt="{{ $pet->name }}"
                         class="w-6 h-6 rounded-full object-cover bg-paw-light">
                    <span>{{ $pet->name }}</span>
                </a>
            @endforeach
        </div>

        <!-- dropdown jenis tindakan -->
        @php
            $actionTypes = [
                'Vaksinasi',
                'Pemeriksaan Umum',
                'Obat Cacing & Kutu',
                'Sterilisasi / Operasi',
                'Perawatan Gigi',
                'Lainnya',
            ];
            $activeType = request('record_type');
        @endphp

        <div class="relative self-start md:self-auto" id="recordTypeDropdown">
            <button type="button"
                    id="recordTypeBtn"
                    aria-expanded="false"
                    class="inline-flex items-center justify-between gap-3 pl-5 pr-4 py-2.5 rounded-full text-xs font-semibold transition border shadow-sm bg-white text-paw-darkest border-paw-medium/40 hover:border-paw-medium">
                <span>{{ $activeType ?: 'Semua jenis tindakan' }}</span>
                <i data-lucide="chevron-down" id="recordTypeChevron" class="w-4 h-4 transition-transform duration-200 text-paw-darkest"></i>
            </button>

            <div id="recordTypeMenu"
                 class="hidden absolute right-0 mt-2 w-56 bg-white rounded-2xl border border-paw-medium/50 shadow-lg p-1.5 z-30">
                <a href="{{ route('health-records.index', array_filter(['pet_id' => request('pet_id')])) }}"
                   class="flex items-center justify-between px-3.5 py-2 rounded-xl text-xs transition {{ !$activeType ? 'bg-paw-sage/55 font-bold text-paw-darkest' : 'font-medium text-paw-darkest hover:bg-paw-light/80' }}">
                    <span>Semua jenis tindakan</span>
                    @if(!$activeType)
                        <i data-lucide="check" class="w-3.5 h-3.5 text-paw-dark"></i>
                    @endif
                </a>

                @foreach($actionTypes as $type)
                    @php $isSelected = $activeType === $type; @endphp
                    <a href="{{ route('health-records.index', array_filter(['pet_id' => request('pet_id'), 'record_type' => $type])) }}"
                       class="flex items-center justify-between px-3.5 py-2 rounded-xl text-xs transition {{ $isSelected ? 'bg-paw-sage/55 font-bold text-paw-darkest' : 'font-medium text-paw-darkest hover:bg-paw-light/80' }}">
                        <span>{{ $type }}</span>
                        @if($isSelected)
                            <i data-lucide="check" class="w-3.5 h-3.5 text-paw-dark"></i>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    @if($records->isEmpty())
        <!-- kosong -->
        <div class="bg-paw-cream rounded-2xl border border-paw-medium p-10 text-center">
            <div class="w-12 h-12 rounded-2xl bg-paw-light text-paw-medium flex items-center justify-center mx-auto mb-3">
                <i data-lucide="file-text" class="w-6 h-6"></i>
            </div>
            <h2 class="font-heading text-base font-bold text-paw-darkest">Belum ada rekam medis</h2>
            <p class="text-xs text-paw-medium mt-1 max-w-md mx-auto">Simpan catatan vaksinasi, obat cacing, atau riwayat konsultasi dokter hewan agar mudah dipantau kapan saja.</p>
            <a href="{{ route('health-records.create') }}"
               class="inline-flex items-center gap-2 bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold px-5 py-2.5 rounded-full transition mt-4">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Rekam Medis Pertama</span>
            </a>
        </div>
    @else
        @php
            $groupedRecords = $records->groupBy(function ($item) {
                return \Carbon\Carbon::parse($item->record_date)->translatedFormat('F Y');
            });
        @endphp

        <!-- daftar per bulan -->
        <div class="space-y-6">
            @foreach($groupedRecords as $monthYear => $monthRecords)
                <div>
                    <!-- header bulan -->
                    <div class="flex items-baseline gap-2 mb-3">
                        <h2 class="font-heading text-sm font-extrabold text-paw-darkest">
                            {{ $monthYear }}
                        </h2>
                        <span class="text-[11px] font-medium text-paw-medium">
                            {{ $monthRecords->count() }} catatan
                        </span>
                    </div>

                    <!-- daftar kartu -->
                    <div class="space-y-3.5">
                        @foreach($monthRecords as $record)
                            <div class="bg-white rounded-3xl border border-paw-medium p-5 shadow-sm flex items-center gap-4">
                                <!-- foto hewan -->
                                <img src="{{ $record->pet->photo ? asset('storage/' . $record->pet->photo) : asset('images/catanddog.png') }}"
                                     alt="{{ $record->pet->name }}"
                                     class="w-[88px] h-[88px] rounded-2xl object-cover bg-paw-light shrink-0">

                                <!-- isi kartu -->
                                <div class="flex-1 min-w-0">
                                    <!-- baris atas: judul & tombol aksi -->
                                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2.5">
                                                <h3 class="font-heading text-base md:text-lg font-extrabold text-paw-darkest leading-tight">
                                                    {{ $record->title }}
                                                </h3>
                                                <span class="text-[11px] font-semibold bg-paw-light text-paw-medium px-3 py-0.5 rounded-full">
                                                    {{ $record->record_type }}
                                                </span>
                                            </div>

                                            <div class="flex flex-wrap items-center gap-1.5 text-xs text-paw-medium mt-1">
                                                <span class="font-bold text-paw-darkest">{{ $record->pet->name }}</span>
                                                <span>•</span>
                                                <span>{{ \Carbon\Carbon::parse($record->record_date)->translatedFormat('d M Y') }}</span>
                                                @if($record->vet_name)
                                                    <span>•</span>
                                                    <span>{{ $record->vet_name }}</span>
                                                @endif
                                            </div>
                                        </div>

                                        <!-- tombol edit & hapus -->
                                        <div class="flex items-center gap-2 shrink-0">
                                            <a href="{{ route('health-records.edit', $record->id) }}"
                                               class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold transition">
                                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                                <span>Edit</span>
                                            </a>

                                            <form action="{{ route('health-records.destroy', $record->id) }}" method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus rekam medis ini?')">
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

                                    <!-- kotak catatan full width -->
                                    @if($record->diagnosis_or_notes)
                                        <div class="mt-2.5 w-full bg-paw-light/85 rounded-lg px-3.5 py-2 text-xs text-paw-darkest">
                                            {{ $record->diagnosis_or_notes }}
                                        </div>
                                    @endif

                                    <!-- kontrol berikutnya -->
                                    @if($record->next_visit_date)
                                        <p class="text-[11px] font-medium text-paw-medium mt-2">
                                            Kontrol berikutnya: <span class="font-bold text-paw-darkest">{{ \Carbon\Carbon::parse($record->next_visit_date)->translatedFormat('d M Y') }}</span>
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        const dropdownWrapper = document.getElementById('recordTypeDropdown');
        const dropdownBtn = document.getElementById('recordTypeBtn');
        const dropdownMenu = document.getElementById('recordTypeMenu');
        const dropdownChevron = document.getElementById('recordTypeChevron');

        if (dropdownBtn && dropdownMenu) {
            dropdownBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isHidden = dropdownMenu.classList.contains('hidden');
                dropdownMenu.classList.toggle('hidden', !isHidden);
                dropdownBtn.setAttribute('aria-expanded', String(isHidden));
                if (dropdownChevron) {
                    dropdownChevron.classList.toggle('rotate-180', isHidden);
                }
            });

            document.addEventListener('click', function (e) {
                if (dropdownWrapper && !dropdownWrapper.contains(e.target)) {
                    dropdownMenu.classList.add('hidden');
                    dropdownBtn.setAttribute('aria-expanded', 'false');
                    if (dropdownChevron) {
                        dropdownChevron.classList.remove('rotate-180');
                    }
                }
            });
        }
    </script>
@endpush