<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Echodemy - Belajar dengan Audio</title>
    <meta name="description"
        content="Echodemy adalah learning management system yang membantu siswa belajar menghafal dengan teknologi text-to-speech.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-mark.svg?v=1') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @keyframes eq {

            0%,
            100% {
                transform: scaleY(.35);
            }

            50% {
                transform: scaleY(1);
            }
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .eq-bar {
            transform-origin: center;
            animation: eq 1.2s ease-in-out infinite;
        }

        .float-slow {
            animation: float 6s ease-in-out infinite;
        }

        .float-slower {
            animation: float 8s ease-in-out infinite reverse;
        }

        @media (prefers-reduced-motion: reduce) {

            .eq-bar,
            .float-slow,
            .float-slower {
                animation: none;
            }
        }
    </style>
</head>

<body class="font-body bg-cream text-ink antialiased overflow-x-hidden">

    {{-- NAVBAR --}}
    <header class="sticky top-0 z-40 bg-cream/80 backdrop-blur border-b border-border/60">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo-mark.svg') }}" alt="Echodemy" class="w-9 h-9 rounded-lg">
                <span class="font-display font-semibold text-lg">Echodemy</span>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-hitam2">
                <a href="#fitur" class="hover:text-ink transition">Fitur</a>
                <a href="#cara-kerja" class="hover:text-ink transition">Cara Kerja</a>
                <a href="#untuk-siapa" class="hover:text-ink transition">Untuk Siapa</a>
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}"
                    class="text-sm font-medium text-ink rounded-lg px-4 py-2 hover:bg-cream2 transition">Masuk</a>
                <a href="{{ route('register') }}"
                    class="text-sm font-medium bg-ink text-cream rounded-lg px-4 py-2 hover:bg-hitam transition">
                    <span class="hidden sm:inline">Daftarkan Sekolah</span><span class="sm:hidden">Daftar</span>
                </a>
            </div>
        </div>
    </header>

    {{-- HERO --}}
    <section class="relative">
        <div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-amber/20 blur-3xl"></div>
        <div class="absolute top-40 -right-24 w-96 h-96 rounded-full bg-periwinkle/20 blur-3xl"></div>

        <div
            class="relative max-w-6xl mx-auto px-4 sm:px-6 pt-14 pb-20 lg:pt-20 lg:pb-28 grid lg:grid-cols-2 gap-14 items-center">
            <div>
                <span
                    class="inline-flex items-center gap-2 bg-putih border border-border rounded-full px-3 py-1 text-xs font-semibold text-hitam2">
                    <span class="w-2 h-2 rounded-full bg-teal"></span> Learning Management System
                </span>

                <h1 class="font-display font-semibold text-4xl sm:text-5xl lg:text-6xl leading-[1.1] mt-5">
                    Belajar menghafal jadi lebih
                    <span class="relative inline-block text-coral">
                        mudah
                        <svg class="absolute left-0 -bottom-2 w-full" viewBox="0 0 200 12" fill="none"
                            preserveAspectRatio="none">
                            <path d="M2 8 C 50 2, 150 2, 198 8" stroke="#F5A524" stroke-width="5"
                                stroke-linecap="round" />
                        </svg>
                    </span>,<br class="hidden sm:block"> cukup dengan telinga.
                </h1>

                <p class="text-hitam2 text-base sm:text-lg mt-6 max-w-xl">
                    Echodemy mengubah materi tertulis menjadi suara dengan teknologi text-to-speech,
                    sehingga siswa bisa mendengarkan, mengulang, dan menghafal kapan saja, di mana saja.
                </p>

                <div class="flex flex-wrap items-center gap-3 mt-8">
                    <a href="{{ route('login') }}"
                        class="bg-ink text-cream font-medium rounded-xl px-6 py-3 hover:bg-hitam transition shadow-sm">
                        Masuk ke Echodemy
                    </a>
                    <a href="{{ route('register') }}"
                        class="bg-putih border border-border text-ink font-medium rounded-xl px-6 py-3 hover:bg-cream2 transition">
                        Daftarkan Sekolahmu
                    </a>
                </div>

                <div class="flex items-center gap-6 mt-10 text-sm text-hitam2">
                    <div class="flex items-center gap-2">
                        <span
                            class="w-8 h-8 rounded-full bg-teal/15 text-teal flex items-center justify-center font-semibold">✓</span>
                        Materi bersuara
                    </div>
                    <div class="flex items-center gap-2">
                        <span
                            class="w-8 h-8 rounded-full bg-periwinkle/15 text-periwinkle flex items-center justify-center font-semibold">✓</span>
                        Latihan &amp; kuis
                    </div>
                </div>
            </div>

            {{-- Ilustrasi --}}
            <div class="relative mx-auto w-full max-w-md lg:max-w-none">
                <div class="float-slow bg-putih rounded-3xl shadow-xl border border-border p-6 sm:p-8 relative">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-hitam flex items-center justify-center">
                                <svg viewBox="0 0 24 24" class="w-5 h-5" fill="#F5A524">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </div>
                            <div>
                                <p class="font-display font-semibold leading-tight">Materi: Tumbuhan</p>
                                <p class="text-xs text-hitam2">Sedang diputar</p>
                            </div>
                        </div>
                        <span class="text-xs font-semibold bg-teal/15 text-teal rounded-full px-3 py-1">Audio</span>
                    </div>

                    {{-- Waveform --}}
                    <div class="flex items-center justify-center gap-1.5 h-24 bg-cream rounded-2xl mb-6">
                        @foreach ([40, 64, 30, 80, 52, 90, 36, 70, 48, 84, 34, 60, 42, 74, 28] as $i => $h)
                            <span class="eq-bar w-1.5 rounded-full {{ $i % 3 === 0 ? 'bg-coral' : 'bg-amber' }}"
                                style="height: {{ $h }}%; animation-delay: {{ $i * 0.08 }}s"></span>
                        @endforeach
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-cream rounded-xl p-4">
                            <p class="text-[10px] font-semibold tracking-widest uppercase text-hitam2">Istilah</p>
                            <p class="font-display font-semibold text-xl mt-1">Fotosintesis</p>
                        </div>
                        <div class="bg-cream rounded-xl p-4">
                            <p class="text-[10px] font-semibold tracking-widest uppercase text-hitam2">Penjelasan</p>
                            <p class="text-sm font-medium mt-1 leading-snug">Tumbuhan membuat makanan dari cahaya
                                matahari.</p>
                        </div>
                    </div>
                </div>

                {{-- Kartu melayang --}}
                <div
                    class="float-slower hidden sm:flex absolute -left-8 -bottom-6 bg-putih rounded-2xl shadow-lg border border-border px-4 py-3 items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-periwinkle/15 text-periwinkle flex items-center justify-center font-display font-semibold">
                        A</div>
                    <div>
                        <p class="text-xs text-hitam2">Kuis harian</p>
                        <p class="font-display font-semibold">Nilai 90/100</p>
                    </div>
                </div>
                <div
                    class="float-slow hidden sm:flex absolute -right-4 -top-6 bg-amber rounded-2xl shadow-lg px-4 py-3 items-center gap-2">
                    <svg viewBox="0 0 24 24" class="w-5 h-5" fill="#22252B">
                        <path
                            d="M12 3a4 4 0 00-4 4v5a4 4 0 008 0V7a4 4 0 00-4-4zm-7 9a7 7 0 0014 0h-2a5 5 0 01-10 0H5z" />
                    </svg>
                    <span class="font-display font-semibold text-hitam text-sm">Dengarkan</span>
                </div>
            </div>
        </div>
    </section>

    {{-- FITUR --}}
    <section id="fitur" class="bg-putih border-y border-border">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-20">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold tracking-widest text-coral uppercase mb-2">Fitur</p>
                <h2 class="font-display font-semibold text-3xl sm:text-4xl">Semua yang dibutuhkan kelas, dalam satu
                    tempat.</h2>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5 mt-12">
                @php
                    $fitur = [
                        [
                            'warna' => 'bg-amber/15 text-amber',
                            'judul' => 'Materi Bersuara',
                            'isi' =>
                                'Teks materi dibacakan otomatis lewat text-to-speech, jadi siswa bisa belajar sambil mendengarkan.',
                            'ikon' => 'M11 5L6 9H2v6h4l5 4V5zm8.07-.07a10 10 0 010 14.14M15.54 8.46a5 5 0 010 7.07',
                        ],
                        [
                            'warna' => 'bg-coral/15 text-coral',
                            'judul' => 'Latihan & Kuis',
                            'isi' =>
                                'Pilihan ganda, isian, dan esai dengan timer, batas percobaan, dan opsi soal diacak.',
                            'ikon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                        ],
                        [
                            'warna' => 'bg-teal/15 text-teal',
                            'judul' => 'Flashcard Hafalan',
                            'isi' => 'Kartu istilah dan penjelasan untuk mengulang hafalan kapan pun siswa mau.',
                            'ikon' => 'M4 7h16M4 12h16M4 17h10',
                        ],
                        [
                            'warna' => 'bg-periwinkle/15 text-periwinkle',
                            'judul' => 'Tugas & Penilaian',
                            'isi' => 'Siswa mengumpulkan tugas, guru mengoreksi, dan nilai langsung tercatat rapi.',
                            'ikon' =>
                                'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                        ],
                        [
                            'warna' => 'bg-amber/15 text-amber',
                            'judul' => 'Raport Digital',
                            'isi' => 'Rekap nilai per semester dan raport yang bisa diunduh sebagai PDF.',
                            'ikon' =>
                                'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                        ],
                        [
                            'warna' => 'bg-coral/15 text-coral',
                            'judul' => 'Pantauan Orang Tua',
                            'isi' =>
                                'Orang tua dapat melihat perkembangan nilai anak tanpa perlu menunggu pembagian raport.',
                            'ikon' =>
                                'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
                        ],
                    ];
                @endphp

                @foreach ($fitur as $f)
                    <div
                        class="group bg-cream rounded-2xl p-6 border border-transparent hover:border-border hover:shadow-md hover:-translate-y-1 transition">
                        <div class="w-12 h-12 rounded-xl {{ $f['warna'] }} flex items-center justify-center mb-5">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="{{ $f['ikon'] }}" />
                            </svg>
                        </div>
                        <h3 class="font-display font-semibold text-lg mb-2">{{ $f['judul'] }}</h3>
                        <p class="text-sm text-hitam2 leading-relaxed">{{ $f['isi'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CARA KERJA --}}
    <section id="cara-kerja" class="max-w-6xl mx-auto px-4 sm:px-6 py-20">
        <div class="text-center max-w-2xl mx-auto">
            <p class="text-xs font-semibold tracking-widest text-coral uppercase mb-2">Cara Kerja</p>
            <h2 class="font-display font-semibold text-3xl sm:text-4xl">Mulai dalam tiga langkah.</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-6 mt-12">
            @foreach ([['1', 'Sekolah mendaftar', 'Admin sekolah mendaftar dan menunggu verifikasi, lalu membuat akun guru, siswa, dan kelas.'], ['2', 'Guru menyusun materi', 'Guru membuat materi, tugas, dan latihan untuk tiap mata pelajaran di kelasnya.'], ['3', 'Siswa belajar & berlatih', 'Siswa mendengarkan materi, mengerjakan latihan, dan melihat hasilnya.']] as [$no, $judul, $isi])
                <div class="relative bg-putih rounded-2xl border border-border p-6 pt-10 text-center">
                    <div
                        class="absolute -top-5 left-1/2 -translate-x-1/2 w-10 h-10 rounded-full bg-ink text-cream font-display font-semibold flex items-center justify-center">
                        {{ $no }}</div>
                    <h3 class="font-display font-semibold text-lg mb-2">{{ $judul }}</h3>
                    <p class="text-sm text-hitam2 leading-relaxed">{{ $isi }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- UNTUK SIAPA --}}
    <section id="untuk-siapa" class="max-w-6xl mx-auto px-4 sm:px-6 pb-20">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ([['Siswa', 'Belajar dengan audio, kerjakan latihan, lihat nilai.', 'bg-amber/20'], ['Guru', 'Susun materi, buat soal, koreksi, dan beri nilai.', 'bg-coral/15'], ['Sekolah', 'Kelola guru, siswa, dan kelas dalam satu panel.', 'bg-teal/15'], ['Orang Tua', 'Pantau perkembangan nilai anak.', 'bg-periwinkle/20']] as [$peran, $isi, $bg])
                <div class="{{ $bg }} rounded-2xl p-6">
                    <h3 class="font-display font-semibold text-xl mb-2">{{ $peran }}</h3>
                    <p class="text-sm text-hitam2 leading-relaxed">{{ $isi }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- CTA --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 pb-20">
        <div class="relative overflow-hidden bg-hitam rounded-3xl px-6 sm:px-14 py-14 text-center">
            <div class="absolute -top-16 -left-10 w-56 h-56 rounded-full bg-coral/30 blur-3xl"></div>
            <div class="absolute -bottom-16 -right-10 w-64 h-64 rounded-full bg-amber/30 blur-3xl"></div>

            <div class="relative">
                <h2 class="font-display font-semibold text-3xl sm:text-4xl text-cream">Siap belajar dengan cara yang
                    baru?</h2>
                <p class="text-cream3 mt-4 max-w-xl mx-auto">Masuk dengan akunmu, atau daftarkan sekolahmu untuk mulai
                    menggunakan Echodemy.</p>
                <div class="flex flex-wrap justify-center gap-3 mt-8">
                    <a href="{{ route('login') }}"
                        class="bg-amber text-hitam font-medium rounded-xl px-6 py-3 hover:opacity-90 transition">Masuk</a>
                    <a href="{{ route('register') }}"
                        class="border border-cream3/50 text-cream font-medium rounded-xl px-6 py-3 hover:bg-white/10 transition">Daftarkan
                        Sekolah</a>
                </div>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="border-t border-border">
        <div
            class="max-w-6xl mx-auto px-4 sm:px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-hitam2">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-mark.svg') }}" alt="" class="w-7 h-7 rounded-md">
                <span class="font-display font-semibold text-ink">Echodemy</span>
                <span class="hidden sm:inline">· Belajar dengan Audio</span>
            </div>
            <p>&copy; {{ date('Y') }} Echodemy. Semua hak dilindungi.</p>
        </div>
    </footer>
</body>

</html>
