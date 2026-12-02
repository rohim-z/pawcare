@extends('layouts.app')

@section('title', 'Edit Rekam Medis')

@section('content')
    <!-- Link Kembali -->
    <a href="{{ route('health-records.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-paw-medium hover:text-paw-darkest mb-3">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Kembali ke Health Records</span>
    </a>

    <!-- Header Halaman -->
    <div class="mb-7">
        <h1 class="font-heading text-2xl md:text-3xl font-extrabold text-paw-darkest">Edit rekam medis</h1>
        <p class="text-xs md:text-sm text-paw-medium mt-1">Perbarui detail riwayat pemeriksaan atau tindakan kesehatan hewanmu.</p>
    </div>

    @if($errors->any())
        <div class="mb-6 px-4 py-3 rounded-xl bg-red-50 border border-red-300 text-red-700 text-xs">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $selectedPetId = old('pet_id', $healthRecord->pet_id);
        $initialPet = $pets->firstWhere('id', $selectedPetId) ?? $healthRecord->pet;
        $recordTypes = ['Vaksinasi', 'Pemeriksaan Umum', 'Obat Cacing & Kutu', 'Sterilisasi / Operasi', 'Perawatan Gigi', 'Lainnya'];
        $selectedType = old('record_type', $healthRecord->record_type);
    @endphp

    <form action="{{ route('health-records.update', $healthRecord->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="flex flex-col lg:flex-row items-start gap-8">
            <div class="w-full sm:w-64 shrink-0">
                <div class="aspect-square w-full rounded-3xl border border-paw-medium bg-paw-sage/75 overflow-hidden flex items-center justify-center">
                    <img id="preview-pet-photo"
                         src="{{ $initialPet && $initialPet->photo ? asset('storage/' . $initialPet->photo) : asset('images/catanddog.png') }}"
                         alt="Preview Hewan"
                         class="w-full h-full object-cover">
                </div>

                <h2 id="preview-pet-name" class="font-heading text-xl font-extrabold text-paw-darkest mt-4">
                    {{ $initialPet?->name ?? 'Pilih hewan' }}
                </h2>
                <p id="preview-pet-meta" class="text-xs font-medium text-paw-medium mt-0.5">
                    {{ $initialPet ? $initialPet->species . ($initialPet->breed ? ' • ' . $initialPet->breed : '') : '' }}
                </p>
            </div>

            <div class="flex-1 w-full space-y-5">
                <div>
                    <label class="block text-xs font-bold text-paw-darkest mb-2">
                        Hewan peliharaan <span class="text-red-500">*</span>
                    </label>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach($pets as $pet)
                            @php
                                $photoUrl = $pet->photo ? asset('storage/' . $pet->photo) : asset('images/catanddog.png');
                                $metaText = $pet->species . ($pet->breed ? ' • ' . $pet->breed : '');
                            @endphp
                            <label class="cursor-pointer">
                                <input type="radio"
                                       name="pet_id"
                                       value="{{ $pet->id }}"
                                       data-name="{{ $pet->name }}"
                                       data-meta="{{ $metaText }}"
                                       data-photo="{{ $photoUrl }}"
                                       class="sr-only peer pet-radio"
                                       {{ $selectedPetId == $pet->id ? 'checked' : '' }}
                                       required>
                                <span class="inline-flex items-center gap-2 pl-2 pr-4 py-1.5 rounded-full text-xs font-semibold bg-white text-paw-darkest border border-paw-medium/30 peer-checked:bg-paw-dark peer-checked:text-white peer-checked:border-paw-dark transition">
                                    <img src="{{ $photoUrl }}" alt="{{ $pet->name }}" class="w-5 h-5 rounded-full object-cover bg-paw-light">
                                    <span>{{ $pet->name }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                    <div class="sm:col-span-7">
                        <label for="title" class="block text-xs font-bold text-paw-darkest mb-2">
                            Judul tindakan / keluhan <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="title"
                               name="title"
                               value="{{ old('title', $healthRecord->title) }}"
                               placeholder="Contoh: Vaksin rabies tahunan"
                               required
                               class="w-full px-4 py-2.5 rounded-xl bg-white border border-paw-medium/30 text-xs text-paw-darkest placeholder:text-paw-medium/60 focus:outline-none focus:border-paw-dark">
                    </div>

                    <div class="sm:col-span-5">
                        <label class="block text-xs font-bold text-paw-darkest mb-2">
                            Jenis tindakan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative" id="editRecordTypeDropdown">
                            <input type="hidden" id="record_type" name="record_type" value="{{ $selectedType }}" required>

                            <button type="button"
                                    id="editRecordTypeBtn"
                                    aria-expanded="false"
                                    class="w-full inline-flex items-center justify-between gap-2 pl-4 pr-3.5 py-2.5 rounded-xl bg-white border border-paw-medium/30 hover:border-paw-medium focus:border-paw-dark focus:outline-none text-xs font-medium text-paw-darkest transition">
                                <span id="editRecordTypeLabel" class="truncate">{{ $selectedType ?: 'Pilih jenis tindakan' }}</span>
                                <i data-lucide="chevron-down" id="editRecordTypeChevron" class="w-4 h-4 text-paw-darkest shrink-0 transition-transform duration-200"></i>
                            </button>

                            <div id="editRecordTypeMenu"
                                 class="hidden absolute left-0 right-0 mt-1.5 bg-white rounded-2xl border border-paw-medium/50 shadow-lg p-1.5 z-30">
                                @foreach($recordTypes as $type)
                                    @php $isSelected = $selectedType === $type; @endphp
                                    <button type="button"
                                            data-value="{{ $type }}"
                                            class="edit-record-type-option w-full flex items-center justify-between px-3.5 py-2 rounded-xl text-xs text-left transition {{ $isSelected ? 'bg-paw-sage/55 font-bold text-paw-darkest' : 'font-medium text-paw-darkest hover:bg-paw-light/80' }}">
                                        <span>{{ $type }}</span>
                                        <i data-lucide="check" class="option-check w-3.5 h-3.5 text-paw-dark {{ $isSelected ? '' : 'hidden' }}"></i>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                    <div class="sm:col-span-6">
                        <label for="vet_name" class="block text-xs font-bold text-paw-darkest mb-2">
                            Dokter / klinik hewan
                        </label>
                        <input type="text"
                               id="vet_name"
                               name="vet_name"
                               value="{{ old('vet_name', $healthRecord->vet_name) }}"
                               placeholder="Contoh: Klinik Kocheng"
                               class="w-full px-4 py-2.5 rounded-xl bg-white border border-paw-medium/30 text-xs text-paw-darkest placeholder:text-paw-medium/60 focus:outline-none focus:border-paw-dark">
                    </div>

                    <div class="sm:col-span-3">
                        <label for="record_date" class="block text-xs font-bold text-paw-darkest mb-2">
                            Tanggal tindakan <span class="text-red-500">*</span>
                        </label>
                        <input type="date"
                               id="record_date"
                               name="record_date"
                               value="{{ old('record_date', \Carbon\Carbon::parse($healthRecord->record_date)->format('Y-m-d')) }}"
                               required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-paw-medium/30 text-xs text-paw-darkest focus:outline-none focus:border-paw-dark">
                    </div>

                    <div class="sm:col-span-3">
                        <label for="next_visit_date" class="block text-xs font-bold text-paw-darkest mb-2">
                            Kontrol berikutnya
                        </label>
                        <input type="date"
                               id="next_visit_date"
                               name="next_visit_date"
                               value="{{ old('next_visit_date', $healthRecord->next_visit_date ? \Carbon\Carbon::parse($healthRecord->next_visit_date)->format('Y-m-d') : '') }}"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-paw-medium/30 text-xs text-paw-darkest focus:outline-none focus:border-paw-dark">
                    </div>
                </div>

                <div>
                    <label for="diagnosis_or_notes" class="block text-xs font-bold text-paw-darkest mb-2">
                        Diagnosis / catatan dokter
                    </label>
                    <textarea id="diagnosis_or_notes"
                              name="diagnosis_or_notes"
                              rows="4"
                              placeholder="Contoh: Kondisi sehat, nafsu makan baik, lanjutkan vitamin rutin"
                              class="w-full px-4 py-3 rounded-xl bg-white border border-paw-medium/30 text-xs text-paw-darkest placeholder:text-paw-medium/60 focus:outline-none focus:border-paw-dark">{{ old('diagnosis_or_notes', $healthRecord->diagnosis_or_notes) }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('health-records.index') }}"
                       class="px-6 py-2.5 rounded-full bg-white border border-paw-medium/30 hover:border-paw-medium text-paw-darkest text-xs font-semibold transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-full bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold transition">
                        Perbarui rekam medis
                    </button>
                </div>
            </div>
        </div>
    </form>

    <script>
        document.querySelectorAll('.pet-radio').forEach((radio) => {
            radio.addEventListener('change', function () {
                document.getElementById('preview-pet-photo').src = this.dataset.photo;
                document.getElementById('preview-pet-name').textContent = this.dataset.name;
                document.getElementById('preview-pet-meta').textContent = this.dataset.meta;
            });
        });

        const editTypeWrapper = document.getElementById('editRecordTypeDropdown');
        const editTypeBtn = document.getElementById('editRecordTypeBtn');
        const editTypeMenu = document.getElementById('editRecordTypeMenu');
        const editTypeChevron = document.getElementById('editRecordTypeChevron');
        const editTypeInput = document.getElementById('record_type');
        const editTypeLabel = document.getElementById('editRecordTypeLabel');

        if (editTypeBtn && editTypeMenu) {
            editTypeBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isHidden = editTypeMenu.classList.contains('hidden');
                editTypeMenu.classList.toggle('hidden', !isHidden);
                editTypeBtn.setAttribute('aria-expanded', String(isHidden));
                editTypeChevron.classList.toggle('rotate-180', isHidden);
            });

            document.querySelectorAll('.edit-record-type-option').forEach((option) => {
                option.addEventListener('click', function () {
                    const value = this.dataset.value;
                    editTypeInput.value = value;
                    editTypeLabel.textContent = value;

                    document.querySelectorAll('.edit-record-type-option').forEach((opt) => {
                        const isMatch = opt.dataset.value === value;
                        opt.classList.toggle('bg-paw-sage/55', isMatch);
                        opt.classList.toggle('font-bold', isMatch);
                        opt.classList.toggle('font-medium', !isMatch);
                        opt.classList.toggle('hover:bg-paw-light/80', !isMatch);
                        const checkIcon = opt.querySelector('.option-check');
                        if (checkIcon) checkIcon.classList.toggle('hidden', !isMatch);
                    });

                    editTypeMenu.classList.add('hidden');
                    editTypeBtn.setAttribute('aria-expanded', 'false');
                    editTypeChevron.classList.remove('rotate-180');
                });
            });

            document.addEventListener('click', function (e) {
                if (editTypeWrapper && !editTypeWrapper.contains(e.target)) {
                    editTypeMenu.classList.add('hidden');
                    editTypeBtn.setAttribute('aria-expanded', 'false');
                    editTypeChevron.classList.remove('rotate-180');
                }
            });
        }
    </script>
@endsection