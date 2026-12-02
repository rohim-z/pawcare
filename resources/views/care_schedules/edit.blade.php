@extends('layouts.app')

@section('title', 'Edit Jadwal Perawatan')

@section('content')
    <!-- Link Kembali -->
    <a href="{{ route('care-schedules.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-paw-medium hover:text-paw-darkest mb-3">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Kembali ke Care Schedule</span>
    </a>

    <!-- Header Halaman -->
    <div class="mb-7">
        <h1 class="font-heading text-2xl md:text-3xl font-extrabold text-paw-darkest">Edit jadwal perawatan</h1>
        <p class="text-xs md:text-sm text-paw-medium mt-1">Perbarui detail waktu, kategori, atau catatan jadwal perawatan hewanmu.</p>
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
        $selectedPetId = old('pet_id', $careSchedule->pet_id);
        $initialPet = $pets->firstWhere('id', $selectedPetId) ?? $careSchedule->pet;
        $categories = ['Grooming & Mandi', 'Vitamin & Suplemen', 'Obat Rutin', 'Kontrol Dokter', 'Vaksinasi', 'Lainnya'];
        $selectedCategory = old('category', $careSchedule->category);
        $statusOptions = [
            'pending' => 'Belum selesai',
            'completed' => 'Selesai',
        ];
        $selectedStatus = old('status', $careSchedule->status ?? 'pending');
        $formattedTime = old('scheduled_time', $careSchedule->scheduled_time ? substr($careSchedule->scheduled_time, 0, 5) : '');
    @endphp

    <form action="{{ route('care-schedules.update', $careSchedule->id) }}" method="POST">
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
                    {{ $initialPet ? $initialPet->species . ($initialPet->breed ? ' • ' . $initialPet->breed : '') : 'Belum ada hewan dipilih' }}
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
                            Nama kegiatan / jadwal <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="title"
                               name="title"
                               value="{{ old('title', $careSchedule->title) }}"
                               placeholder="Contoh: Mandi & potong kuku"
                               required
                               class="w-full px-4 py-2.5 rounded-xl bg-white border border-paw-medium/30 text-xs text-paw-darkest placeholder:text-paw-medium/60 focus:outline-none focus:border-paw-dark">
                    </div>

                    <div class="sm:col-span-5">
                        <label class="block text-xs font-bold text-paw-darkest mb-2">
                            Kategori perawatan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative paw-dropdown">
                            <input type="hidden" name="category" value="{{ $selectedCategory }}" class="paw-dropdown-input" required>

                            <button type="button"
                                    aria-expanded="false"
                                    class="paw-dropdown-btn w-full inline-flex items-center justify-between gap-2 pl-4 pr-3.5 py-2.5 rounded-xl bg-white border border-paw-medium/30 hover:border-paw-medium focus:border-paw-dark focus:outline-none text-xs font-medium text-paw-darkest transition">
                                <span class="paw-dropdown-label truncate">{{ $selectedCategory ?: 'Pilih kategori' }}</span>
                                <i data-lucide="chevron-down" class="paw-dropdown-chevron w-4 h-4 text-paw-darkest shrink-0 transition-transform duration-200"></i>
                            </button>

                            <div class="paw-dropdown-menu hidden absolute left-0 right-0 mt-1.5 bg-white rounded-2xl border border-paw-medium/50 shadow-lg p-1.5 z-30">
                                @foreach($categories as $cat)
                                    @php $isSelected = $selectedCategory === $cat; @endphp
                                    <button type="button"
                                            data-value="{{ $cat }}"
                                            data-label="{{ $cat }}"
                                            class="paw-dropdown-option w-full flex items-center justify-between px-3.5 py-2 rounded-xl text-xs text-left transition {{ $isSelected ? 'bg-paw-sage/55 font-bold text-paw-darkest' : 'font-medium text-paw-darkest hover:bg-paw-light/80' }}">
                                        <span>{{ $cat }}</span>
                                        <i data-lucide="check" class="option-check w-3.5 h-3.5 text-paw-dark {{ $isSelected ? '' : 'hidden' }}"></i>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                    <div class="sm:col-span-4">
                        <label for="scheduled_date" class="block text-xs font-bold text-paw-darkest mb-2">
                            Tanggal jadwal <span class="text-red-500">*</span>
                        </label>
                        <input type="date"
                               id="scheduled_date"
                               name="scheduled_date"
                               value="{{ old('scheduled_date', \Carbon\Carbon::parse($careSchedule->scheduled_date)->format('Y-m-d')) }}"
                               required
                               class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-paw-medium/30 text-xs text-paw-darkest focus:outline-none focus:border-paw-dark">
                    </div>

                    <div class="sm:col-span-4">
                        <label for="scheduled_time" class="block text-xs font-bold text-paw-darkest mb-2">
                            Jam (opsional)
                        </label>
                        <input type="time"
                               id="scheduled_time"
                               name="scheduled_time"
                               lang="id-ID"
                               value="{{ $formattedTime }}"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-paw-medium/30 text-xs text-paw-darkest focus:outline-none focus:border-paw-dark">
                    </div>

                    <div class="sm:col-span-4">
                        <label class="block text-xs font-bold text-paw-darkest mb-2">
                            Status jadwal
                        </label>
                        <div class="relative paw-dropdown">
                            <input type="hidden" name="status" value="{{ $selectedStatus }}" class="paw-dropdown-input">

                            <button type="button"
                                    aria-expanded="false"
                                    class="paw-dropdown-btn w-full inline-flex items-center justify-between gap-2 pl-4 pr-3.5 py-2.5 rounded-xl bg-white border border-paw-medium/30 hover:border-paw-medium focus:border-paw-dark focus:outline-none text-xs font-medium text-paw-darkest transition">
                                <span class="paw-dropdown-label truncate">{{ $statusOptions[$selectedStatus] ?? 'Belum selesai' }}</span>
                                <i data-lucide="chevron-down" class="paw-dropdown-chevron w-4 h-4 text-paw-darkest shrink-0 transition-transform duration-200"></i>
                            </button>

                            <div class="paw-dropdown-menu hidden absolute left-0 right-0 mt-1.5 bg-white rounded-2xl border border-paw-medium/50 shadow-lg p-1.5 z-30">
                                @foreach($statusOptions as $val => $label)
                                    @php $isSelected = $selectedStatus === $val; @endphp
                                    <button type="button"
                                            data-value="{{ $val }}"
                                            data-label="{{ $label }}"
                                            class="paw-dropdown-option w-full flex items-center justify-between px-3.5 py-2 rounded-xl text-xs text-left transition {{ $isSelected ? 'bg-paw-sage/55 font-bold text-paw-darkest' : 'font-medium text-paw-darkest hover:bg-paw-light/80' }}">
                                        <span>{{ $label }}</span>
                                        <i data-lucide="check" class="option-check w-3.5 h-3.5 text-paw-dark {{ $isSelected ? '' : 'hidden' }}"></i>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="notes" class="block text-xs font-bold text-paw-darkest mb-2">
                        Catatan tambahan
                    </label>
                    <textarea id="notes"
                              name="notes"
                              rows="4"
                              placeholder="Contoh: Gunakan sampo khusus kulit sensitif, keringkan sampai benar-benar kering"
                              class="w-full px-4 py-3 rounded-xl bg-white border border-paw-medium/30 text-xs text-paw-darkest placeholder:text-paw-medium/60 focus:outline-none focus:border-paw-dark">{{ old('notes', $careSchedule->notes) }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('care-schedules.index') }}"
                       class="px-6 py-2.5 rounded-full bg-white border border-paw-medium/30 hover:border-paw-medium text-paw-darkest text-xs font-semibold transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-full bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold transition">
                        Simpan perubahan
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

        const dropdowns = document.querySelectorAll('.paw-dropdown');

        dropdowns.forEach((dropdown) => {
            const btn = dropdown.querySelector('.paw-dropdown-btn');
            const menu = dropdown.querySelector('.paw-dropdown-menu');
            const chevron = dropdown.querySelector('.paw-dropdown-chevron');
            const input = dropdown.querySelector('.paw-dropdown-input');
            const labelEl = dropdown.querySelector('.paw-dropdown-label');
            const options = dropdown.querySelectorAll('.paw-dropdown-option');

            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isHidden = menu.classList.contains('hidden');

                dropdowns.forEach((other) => {
                    if (other !== dropdown) {
                        other.querySelector('.paw-dropdown-menu').classList.add('hidden');
                        other.querySelector('.paw-dropdown-btn').setAttribute('aria-expanded', 'false');
                        other.querySelector('.paw-dropdown-chevron').classList.remove('rotate-180');
                    }
                });

                menu.classList.toggle('hidden', !isHidden);
                btn.setAttribute('aria-expanded', String(isHidden));
                chevron.classList.toggle('rotate-180', isHidden);
            });

            options.forEach((option) => {
                option.addEventListener('click', function () {
                    const value = this.dataset.value;
                    const text = this.dataset.label;

                    input.value = value;
                    labelEl.textContent = text;

                    options.forEach((opt) => {
                        const isMatch = opt.dataset.value === value;
                        opt.classList.toggle('bg-paw-sage/55', isMatch);
                        opt.classList.toggle('font-bold', isMatch);
                        opt.classList.toggle('font-medium', !isMatch);
                        opt.classList.toggle('hover:bg-paw-light/80', !isMatch);
                        const checkIcon = opt.querySelector('.option-check');
                        if (checkIcon) checkIcon.classList.toggle('hidden', !isMatch);
                    });

                    menu.classList.add('hidden');
                    btn.setAttribute('aria-expanded', 'false');
                    chevron.classList.remove('rotate-180');
                });
            });
        });

        document.addEventListener('click', function (e) {
            dropdowns.forEach((dropdown) => {
                if (!dropdown.contains(e.target)) {
                    dropdown.querySelector('.paw-dropdown-menu').classList.add('hidden');
                    dropdown.querySelector('.paw-dropdown-btn').setAttribute('aria-expanded', 'false');
                    dropdown.querySelector('.paw-dropdown-chevron').classList.remove('rotate-180');
                }
            });
        });
    </script>
@endsection