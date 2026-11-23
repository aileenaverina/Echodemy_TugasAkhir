<nav class="space-y-1">
    <p class="px-4 text-[11px] font-semibold tracking-widest text-ink/40 uppercase mb-2">Menu</p>
    <x-sidebar-link :href="route('guru.kelas.index')" :active="request()->routeIs('guru.kelas.index', 'guru.mata-pelajaran-kelas.*','guru.bobot.*')">
         <img src="{{ asset('images/guru/school.svg') }}" alt="kelas" class="w-4 h-4 shrink-0">
        Kelas Saya
    </x-sidebar-link>
    <x-sidebar-link :href="route('guru.wali-kelas.index')" :active="request()->routeIs('guru.wali-kelas.*', 'guru.kelas.show', 'guru.kelas.mata-pelajaran.*', 'guru.kelas.siswa.*')">
         <img src="{{ asset('images/sekolah/teacher.svg') }}" alt="kelas" class="w-4 h-4 shrink-0">
        Kelas Wali
    </x-sidebar-link>
    <x-sidebar-link :href="route('guru.rapor.index')" :active="request()->routeIs('guru.rapor.*')">
         <img src="{{ asset('images/guru/rapor.svg') }}" alt="rapor" class="w-4 h-4 shrink-0">
        Rapor Siswa
    </x-sidebar-link>
    <x-sidebar-link :href="route('guru.log.index')" :active="request()->routeIs('guru.log.*')">
         <img src="{{ asset('images/guru/log.svg') }}" alt="log" class="w-4 h-4 shrink-0">
        Log Sistem
    </x-sidebar-link>
</nav>