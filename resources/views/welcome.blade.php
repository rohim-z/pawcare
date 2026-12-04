<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PawCare - Catat & Pantau Kesehatan Hewan Peliharaanmu</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-terang.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        paw: {
                            darkest: '#051F20',
                            darker: '#0B2B26',
                            dark: '#163832',
                            medium: '#235347',
                            sage: '#8EB69B',
                            light: '#DAF1DE',
                            cream: '#F4FBF6',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-paw-light text-paw-darkest font-sans antialiased">

    <!-- Navbar -->
    <header class="sticky top-0 z-30 bg-paw-light/90 backdrop-blur-md border-b border-paw-medium/20">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo.png') }}" alt="PawCare Logo" class="w-9 h-9 object-contain">
                <span class="font-heading text-xl md:text-2xl font-extrabold tracking-tight text-paw-darkest">PawCare</span>
            </a>

            <div class="flex items-center gap-2.5">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold transition shadow-sm">
                        <span>Buka Dashboard</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-5 py-2.5 rounded-full bg-white hover:bg-paw-cream text-paw-darkest border border-paw-medium/30 text-xs font-semibold transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-5 py-2.5 rounded-full bg-paw-dark hover:bg-paw-darkest text-white text-xs font-semibold transition shadow-sm">
                        Daftar Gratis
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Atas -->
    <section class="relative overflow-hidden bg-gradient-to-b from-paw-light via-paw-sage to-paw-darkest text-white">
        <div class="relative max-w-6xl mx-auto px-6 pt-12 pb-16 md:pt-20 md:pb-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center px-4 py-1.5 rounded-full bg-white/90 border border-paw-medium/25 text-xs font-semibold text-paw-dark shadow-sm">
                        <span>Asisten Perawatan Hewan Peliharaan</span>
                    </div>

                    <h1 class="font-heading text-3xl sm:text-4xl md:text-5xl font-extrabold text-paw-darkest leading-tight tracking-tight drop-shadow-sm">
                        Semua catatan kesehatan & jadwal anabul dalam satu tempat.
                    </h1>

                    <p class="text-sm md:text-base text-white/95 leading-relaxed max-w-xl drop-shadow-sm">
                        Pantau riwayat vaksinasi, jadwal mandi dan vitamin, perkembangan berat badan, hingga pengeluaran bulanan hewan kesayanganmu dengan rapi dan mudah.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        @auth
                            <a href="{{ route('dashboard') }}"
                               class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white hover:bg-paw-cream text-paw-darkest text-xs md:text-sm font-bold transition shadow-md">
                                <span>Ke Dashboard Sekarang</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                        @else
                            <a href="{{ route('register') }}"
                               class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white hover:bg-paw-cream text-paw-darkest text-xs md:text-sm font-bold transition shadow-md">
                                <span>Mulai Catat Sekarang</span>
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </a>
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-paw-darkest/80 hover:bg-paw-darkest text-white border border-white/25 text-xs md:text-sm font-semibold transition shadow-sm">
                                <span>Sudah Punya Akun</span>
                            </a>
                        @endauth
                    </div>

                    <div class="grid grid-cols-3 gap-4 pt-3 max-w-md">
                        <div>
                            <p class="font-heading text-lg md:text-xl font-extrabold text-white">Multi-Pet</p>
                            <p class="text-[11px] text-paw-light/90">Kelola banyak hewan sekaligus</p>
                        </div>
                        <div>
                            <p class="font-heading text-lg md:text-xl font-extrabold text-white">Terjadwal</p>
                            <p class="text-[11px] text-paw-light/90">Pengingat rutin & kontrol vet</p>
                        </div>
                        <div>
                            <p class="font-heading text-lg md:text-xl font-extrabold text-white">Grafik</p>
                            <p class="text-[11px] text-paw-light/90">Tren berat & biaya bulanan</p>
                        </div>
                    </div>
                </div>

                <!-- Ilustrasi -->
                <div class="lg:col-span-5 flex items-center justify-center">
                    <img src="{{ asset('images/catanddog.png') }}"
                         alt="Hewan Peliharaan PawCare"
                         class="w-full max-w-md object-contain drop-shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Fitur -->
    <section id="fitur" class="bg-paw-light pt-16 pb-12 md:pt-24 md:pb-16">
        <div class="max-w-6xl mx-auto px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
                <div class="max-w-xl">
                    <h2 class="font-heading text-2xl md:text-3xl font-extrabold text-paw-darkest leading-tight">
                        Semua kebutuhan harian anabul dalam satu tampilan ringkas
                    </h2>
                </div>
                <p class="text-xs md:text-sm text-paw-medium max-w-sm">
                    Dirancang agar catatan medis, rutinitas perawatan, dan anggaran bulanan tetap terpantau tanpa catatan terpisah.
                </p>
            </div>

            <!-- Baris 1  -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-5">
                <!-- Health Records -->
                <div class="lg:col-span-7 bg-gradient-to-br from-paw-dark via-paw-darker to-paw-darkest text-white rounded-3xl p-7 md:p-8 flex flex-col justify-between gap-6 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-white/10 text-paw-light flex items-center justify-center">
                            <i data-lucide="file-text" class="w-6 h-6"></i>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-paw-sage/20 text-paw-light text-[11px] font-semibold">
                            Rekam Medis Digital
                        </span>
                    </div>

                    <div>
                        <h3 class="font-heading text-xl md:text-2xl font-extrabold text-white mb-2">
                            Health Records
                        </h3>
                        <p class="text-xs md:text-sm text-paw-light/85 leading-relaxed max-w-lg">
                            Simpan catatan pemeriksaan dokter, vaksinasi, obat cacing, diagnosis, hingga tanggal kontrol berikutnya agar riwayat medis tiap hewan tersimpan rapi.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2 pt-1">
                        <span class="px-3 py-1 rounded-full bg-white/10 text-[11px] text-paw-light">Vaksinasi</span>
                        <span class="px-3 py-1 rounded-full bg-white/10 text-[11px] text-paw-light">Pemeriksaan Umum</span>
                        <span class="px-3 py-1 rounded-full bg-white/10 text-[11px] text-paw-light">Obat Cacing & Kutu</span>
                    </div>
                </div>

                <!-- Care Schedules -->
                <div class="lg:col-span-5 bg-white/95 border border-paw-medium/25 rounded-3xl p-7 md:p-8 flex flex-col justify-between gap-6 shadow-sm">
                    <div class="w-12 h-12 rounded-2xl bg-paw-dark text-white flex items-center justify-center">
                        <i data-lucide="calendar" class="w-6 h-6"></i>
                    </div>

                    <div>
                        <h3 class="font-heading text-lg md:text-xl font-extrabold text-paw-darkest mb-2">
                            Care Schedules
                        </h3>
                        <p class="text-xs md:text-sm text-paw-medium leading-relaxed">
                            Atur jadwal grooming, mandi, potong kuku, dan pemberian vitamin rutin. Tandai selesai dengan sekali klik dan pantau jadwal yang terlewat.
                        </p>
                    </div>

                    <div class="bg-paw-light/60 rounded-2xl px-4 py-3 border border-paw-medium/20 flex items-center justify-between text-xs">
                        <span class="font-semibold text-paw-darkest">Grooming & Vitamin</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-paw-dark text-white text-[11px] font-semibold">Terjadwal</span>
                    </div>
                </div>
            </div>

            <!-- Baris 2 -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
                <!-- My Pets -->
                <div class="md:col-span-4 bg-white/95 border border-paw-medium/25 rounded-3xl p-6 flex flex-col justify-between gap-5 shadow-sm">
                    <div class="w-11 h-11 rounded-2xl bg-paw-light text-paw-dark flex items-center justify-center">
                        <i data-lucide="paw-print" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-heading text-base font-extrabold text-paw-darkest mb-1.5">My Pets</h3>
                        <p class="text-xs text-paw-medium leading-relaxed">
                            Kelola banyak anabul sekaligus lengkap dengan ras, usia, jenis kelamin, dan galeri foto profil masing-masing.
                        </p>
                    </div>
                </div>

                <!-- Growth & Weight -->
                <div class="md:col-span-4 bg-white/95 border border-paw-medium/25 rounded-3xl p-6 flex flex-col justify-between gap-5 shadow-sm">
                    <div class="w-11 h-11 rounded-2xl bg-paw-light text-paw-dark flex items-center justify-center">
                        <i data-lucide="trending-up" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-heading text-base font-extrabold text-paw-darkest mb-1.5">Growth & Weight</h3>
                        <p class="text-xs text-paw-medium leading-relaxed">
                            Pantau perubahan berat badan lewat grafik interaktif untuk memastikan pertumbuhan hewan tetap ideal.
                        </p>
                    </div>
                </div>

                <!-- Expenses -->
                <div class="md:col-span-4 bg-paw-medium text-white rounded-3xl p-6 flex flex-col justify-between gap-5 shadow-sm">
                    <div class="w-11 h-11 rounded-2xl bg-white/15 text-white flex items-center justify-center">
                        <i data-lucide="wallet" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-heading text-base font-extrabold text-white mb-1.5">Expenses</h3>
                        <p class="text-xs text-paw-light/90 leading-relaxed">
                            Catat dan kelompokkan biaya pakan, pasir, perlengkapan, serta klinik agar pengeluaran bulanan selalu terkontrol.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Penutup Rata Tengah -->
    <section class="max-w-3xl mx-auto px-6 py-16 md:py-20 text-center">
        <h2 class="font-heading text-2xl md:text-3xl font-extrabold text-paw-darkest leading-snug mb-3">
            Siap merawat anabul dengan lebih teratur?
        </h2>
        <p class="text-xs md:text-sm text-paw-medium leading-relaxed max-w-lg mx-auto mb-7">
            Buat akun gratis dalam hitungan detik dan mulai simpan seluruh catatan kesehatan serta jadwal perawatan hewan kesayanganmu.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-3">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-paw-dark hover:bg-paw-darkest text-white text-xs md:text-sm font-bold transition shadow-sm">
                    <span>Buka Dashboard</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            @else
                <a href="{{ route('register') }}"
                   class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-paw-dark hover:bg-paw-darkest text-white text-xs md:text-sm font-bold transition shadow-sm">
                    <span>Daftar Gratis Sekarang</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            @endauth
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-paw-medium/20 py-6">
        <div class="max-w-6xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-paw-medium">
            <div class="flex items-center gap-2">
                <img src="{{ asset('images/logo.png') }}" alt="PawCare" class="w-5 h-5 object-contain">
                <span class="font-heading font-bold text-paw-darkest">PawCare</span>
            </div>
            <p>&copy; {{ date('Y') }} PawCare. Dibuat untuk perawatan hewan peliharaan yang lebih teratur.</p>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>