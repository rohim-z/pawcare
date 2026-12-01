@extends('layouts.app')

@section('title', 'Settings')

@section('content')
    <!-- header -->
    <div class="mb-6">
        <h1 class="font-heading text-3xl md:text-4xl font-extrabold text-paw-darkest tracking-tight">Settings</h1>
        <p class="text-xs md:text-sm text-paw-medium mt-1">Kelola informasi profil, foto akun, dan keamanan kata sandimu.</p>
    </div>

    <!-- notifikasi -->
    @if(session('success'))
        <div class="mb-6 px-4 py-3 rounded-2xl bg-paw-sage/60 border border-paw-medium text-paw-darkest text-xs font-semibold flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-2.5">
                <span class="w-6 h-6 rounded-full bg-paw-dark text-white flex items-center justify-center shrink-0">
                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                </span>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-paw-dark hover:text-paw-darkest">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    @endif

    <div class="flex flex-col lg:flex-row items-start gap-6">
        <!-- profil & avatar -->
        <div class="w-full lg:w-[420px] shrink-0 bg-white rounded-3xl border border-paw-medium overflow-hidden shadow-sm">
            <!-- banner gradasi -->
            <div style="background: linear-gradient(135deg, #051F20 0%, #163832 55%, #235347 100%);"
                 class="h-28 relative overflow-hidden">
                <div class="absolute -right-4 -top-4 text-white/10 rotate-12 pointer-events-none">
                    <i data-lucide="paw-print" class="w-28 h-28"></i>
                </div>
            </div>

            <form action="{{ route('settings.profile') }}" method="POST" enctype="multipart/form-data" class="px-6 pb-6 -mt-14 relative">
                @csrf
                @method('PUT')
                <input type="hidden" name="remove_avatar" id="remove_avatar" value="0">
                <input type="file" id="avatar" name="avatar" accept="image/*" class="hidden" onchange="previewAvatar(event)">

                <!-- avatar & info ringkas -->
                <div class="text-center">
                    <div class="relative inline-block group">
                        <div class="w-28 h-28 rounded-full overflow-hidden bg-paw-sage text-paw-darkest font-heading text-3xl font-extrabold flex items-center justify-center border-4 border-white shadow-md mx-auto">
                            <img id="avatarPreview"
                                 src="{{ $user->avatar ? asset('storage/' . $user->avatar) : '' }}"
                                 alt="{{ $user->name }}"
                                 class="w-full h-full object-cover {{ $user->avatar ? '' : 'hidden' }}">
                            <span id="avatarInitial" class="{{ $user->avatar ? 'hidden' : '' }}">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </span>
                        </div>

                        <label for="avatar" title="Ganti Foto Profil"
                               class="cursor-pointer absolute bottom-0.5 right-0.5 w-9 h-9 rounded-full bg-paw-dark hover:bg-paw-darkest text-white flex items-center justify-center border-2 border-white shadow-md transition">
                            <i data-lucide="camera" class="w-4 h-4"></i>
                        </label>
                    </div>

                    <h2 id="previewName" class="font-heading text-xl font-extrabold text-paw-darkest mt-3 truncate">
                        {{ $user->name }}
                    </h2>
                    <p id="previewEmail" class="text-xs text-paw-medium truncate mt-0.5">
                        {{ $user->email }}
                    </p>

                    <div class="mt-2.5 flex items-center justify-center gap-2">
                        <span class="inline-flex items-center gap-1 px-3 py-0.5 rounded-full bg-paw-sage/60 text-paw-darkest text-[11px] font-bold">
                            <i data-lucide="heart" class="w-3 h-3"></i>
                            <span>Pet Owner</span>
                        </span>

                        <button type="button" id="btnRemoveAvatar" onclick="clearAvatar()"
                                class="{{ $user->avatar ? '' : 'hidden' }} inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-red-50 hover:bg-red-100 text-red-600 text-[11px] font-semibold transition">
                            <i data-lucide="trash-2" class="w-3 h-3"></i>
                            <span>Hapus Foto</span>
                        </button>
                    </div>

                    @error('avatar')
                        <p class="text-[11px] text-red-600 mt-1.5">{{ $message }}</p>
                    @enderror

                    <div class="mt-5 grid grid-cols-2 gap-2.5 text-left">
                        <div class="bg-paw-sage/45 border border-paw-medium/30 rounded-2xl p-3 flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-paw-dark text-white flex items-center justify-center shrink-0">
                                <i data-lucide="paw-print" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] font-medium text-paw-dark">Hewan</p>
                                <p class="font-heading text-sm font-extrabold text-paw-darkest truncate">{{ $petsCount }} Terdaftar</p>
                            </div>
                        </div>

                        <div class="bg-paw-sage/45 border border-paw-medium/30 rounded-2xl p-3 flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-paw-dark text-white flex items-center justify-center shrink-0">
                                <i data-lucide="calendar-check" class="w-4 h-4"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] font-medium text-paw-dark">Bergabung</p>
                                <p class="font-heading text-sm font-extrabold text-paw-darkest truncate">{{ $user->created_at->translatedFormat('M Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- form edit profil -->
                <div class="mt-5 pt-5 border-t border-paw-light space-y-4">
                    <div>
                        <label for="name" class="block text-xs font-bold text-paw-darkest mb-1.5">Nama Lengkap</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3.5 flex items-center text-paw-medium pointer-events-none">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </span>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                   oninput="document.getElementById('previewName').textContent = this.value || 'User'"
                                   class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-paw-light/60 border border-paw-medium/50 text-xs font-semibold text-paw-darkest focus:outline-none focus:border-paw-dark focus:bg-white transition">
                        </div>
                        @error('name')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold text-paw-darkest mb-1.5">Alamat Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-3.5 flex items-center text-paw-medium pointer-events-none">
                                <i data-lucide="mail" class="w-4 h-4"></i>
                            </span>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                                   oninput="document.getElementById('previewEmail').textContent = this.value || '-'"
                                   class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-paw-light/60 border border-paw-medium/50 text-xs font-semibold text-paw-darkest focus:outline-none focus:border-paw-dark focus:bg-white transition">
                        </div>
                        @error('email')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-1">
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold px-5 py-3 rounded-full shadow-sm transition">
                            <i data-lucide="check" class="w-4 h-4"></i>
                            <span>Simpan Perubahan Profil</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- keamanan & hapus akun -->
        <div class="flex-1 w-full min-w-0 space-y-6">
            <!-- ubah kata sandi -->
            <div class="bg-white rounded-3xl border border-paw-medium p-6 md:p-7 shadow-sm">
                <div class="flex items-center gap-3.5 pb-5 mb-5 border-b border-paw-light">
                    <div class="w-11 h-11 rounded-2xl bg-paw-sage/60 text-paw-darkest flex items-center justify-center shrink-0">
                        <i data-lucide="lock" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="font-heading text-base md:text-lg font-extrabold text-paw-darkest">Keamanan & Kata Sandi</h2>
                        <p class="text-xs text-paw-medium">Perbarui kata sandi secara berkala (minimal 6 karakter) untuk menjaga keamanan akun.</p>
                    </div>
                </div>

                <form action="{{ route('settings.password') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="block text-xs font-bold text-paw-darkest mb-1.5">Kata Sandi Lama</label>
                        <div class="relative">
                            <input type="password" id="current_password" name="current_password" required
                                   class="w-full pl-4 pr-10 py-2.5 rounded-xl bg-paw-light/60 border border-paw-medium/50 text-xs font-medium text-paw-darkest focus:outline-none focus:border-paw-dark focus:bg-white transition">
                            <button type="button" onclick="togglePass('current_password', this)"
                                    class="absolute inset-y-0 right-3 flex items-center text-paw-medium hover:text-paw-darkest">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-bold text-paw-darkest mb-1.5">Kata Sandi Baru</label>
                            <div class="relative">
                                <input type="password" id="password" name="password" required
                                       class="w-full pl-4 pr-10 py-2.5 rounded-xl bg-paw-light/60 border border-paw-medium/50 text-xs font-medium text-paw-darkest focus:outline-none focus:border-paw-dark focus:bg-white transition">
                                <button type="button" onclick="togglePass('password', this)"
                                        class="absolute inset-y-0 right-3 flex items-center text-paw-medium hover:text-paw-darkest">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-paw-darkest mb-1.5">Konfirmasi Sandi Baru</label>
                            <div class="relative">
                                <input type="password" id="password_confirmation" name="password_confirmation" required
                                       class="w-full pl-4 pr-10 py-2.5 rounded-xl bg-paw-light/60 border border-paw-medium/50 text-xs font-medium text-paw-darkest focus:outline-none focus:border-paw-dark focus:bg-white transition">
                                <button type="button" onclick="togglePass('password_confirmation', this)"
                                        class="absolute inset-y-0 right-3 flex items-center text-paw-medium hover:text-paw-darkest">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold px-6 py-2.5 rounded-full shadow-sm transition">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                            <span>Perbarui Kata Sandi</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- hapus akun -->
            <div class="bg-white rounded-3xl border border-paw-medium p-6 md:p-7 shadow-sm">
                <div class="flex items-start gap-3.5 mb-5">
                    <div class="w-11 h-11 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                        <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="font-heading text-base md:text-lg font-extrabold text-red-600">Hapus Akun Permanen</h2>
                        <p class="text-xs text-paw-medium mt-0.5">Seluruh data hewan peliharaan, rekam medis, jadwal perawatan, pertumbuhan, dan pengeluaran akan dihapus permanen dan tidak bisa dipulihkan.</p>
                    </div>
                </div>

                <form action="{{ route('settings.account') }}" method="POST"
                      onsubmit="return confirm('Tindakan ini tidak dapat dibatalkan. Yakin ingin menghapus akun beserta seluruh data?')"
                      class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                    @csrf
                    @method('DELETE')

                    <div class="flex-1">
                        <input type="password" id="delete_password" name="delete_password" placeholder="Masukkan kata sandi akun untuk konfirmasi..." required
                               class="w-full px-4 py-2.5 rounded-xl bg-red-50/50 border border-red-300 text-xs font-medium text-red-700 placeholder-red-400 focus:outline-none focus:border-red-500 focus:bg-white transition">
                        @error('delete_password')
                            <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-5 py-2.5 rounded-full shadow-sm transition shrink-0">
                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        <span>Hapus Akun</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function previewAvatar(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                const img = document.getElementById('avatarPreview');
                const initial = document.getElementById('avatarInitial');
                const removeInput = document.getElementById('remove_avatar');
                const btnRemove = document.getElementById('btnRemoveAvatar');

                img.src = e.target.result;
                img.classList.remove('hidden');
                initial.classList.add('hidden');
                btnRemove.classList.remove('hidden');
                removeInput.value = '0';
            };
            reader.readAsDataURL(file);
        }

        function clearAvatar() {
            const img = document.getElementById('avatarPreview');
            const initial = document.getElementById('avatarInitial');
            const fileInput = document.getElementById('avatar');
            const removeInput = document.getElementById('remove_avatar');
            const btnRemove = document.getElementById('btnRemoveAvatar');

            fileInput.value = '';
            img.src = '';
            img.classList.add('hidden');
            initial.classList.remove('hidden');
            btnRemove.classList.add('hidden');
            removeInput.value = '1';
        }

        function togglePass(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }
    </script>
@endpush