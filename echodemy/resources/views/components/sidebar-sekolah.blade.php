<div>

    <nav class="space-y-1">
        <p class="px-4 text-[11px] font-semibold tracking-widest text-ink/40 uppercase mb-2">Menu</p>
        <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            <img src="{{ asset('images/sekolah/home.svg') }}" alt="home" class="w-4 h-4 shrink-0">
            Beranda
        </x-sidebar-link>
        <x-sidebar-link :href="route('sekolah.guru.index')" :active="request()->routeIs('sekolah.guru.*')">
            <img src="{{ asset('images/sekolah/teacher.svg') }}" alt="guru" class="w-4 h-4 shrink-0">
            Guru
        </x-sidebar-link>
        <x-sidebar-link :href="route('sekolah.kelas.index')" :active="request()->routeIs('sekolah.kelas.*')">
            <img src="{{ asset('images/sekolah/school.svg') }}" alt="kelas" class="w-4 h-4 shrink-0">
            Kelas
        </x-sidebar-link>
        <x-sidebar-link :href="route('sekolah.siswa.index')" :active="request()->routeIs('sekolah.siswa.*')">
            <img src="{{ asset('images/sekolah/users.svg') }}" alt="siswa" class="w-4 h-4 shrink-0">
            Siswa
        </x-sidebar-link>
        <x-sidebar-link :href="route('sekolah.log.index')" :active="request()->routeIs('sekolah.log.*')">
            <img src="{{ asset('images/sekolah/log.svg') }}" alt="log" class="w-4 h-4 shrink-0">
            Log Sistem
        </x-sidebar-link>
    </nav>
    @if (config('app.admin_email'))
        <div class="hidden lg:block fixed bottom-0 left-0 w-80 px-6 py-4 border-t border-r border-border bg-putih">
            <p class="text-[11px] font-semibold tracking-widest uppercase text-ink/40 mb-1">Email Admin Echodemy</p>
            <a href="mailto:{{ config('app.admin_email') }}"
                class="text-sm text-coral hover:underline break-all">{{ config('app.admin_email') }}</a>
        </div>
    @endif
</div>
