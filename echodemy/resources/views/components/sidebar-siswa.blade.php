@php
    $adaNotifBaru = auth()->user()->notifs()->where('is_read', false)->exists();
@endphp
<nav class="space-y-1">
    <div class="flex items-center justify-between px-4 mb-2">
        <p class="text-[11px] font-semibold tracking-widest text-ink/40 uppercase">Menu</p>
        <button id="sidebar-close-btn" class="lg:hidden text-hitam2 p-1 -mr-2" aria-label="Tutup menu">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
        <img src="{{ asset('images/siswa/book.svg') }}" alt="mapel" class="w-4 h-4 shrink-0">
        Mata Pelajaran Saya
    </x-sidebar-link>
    <x-sidebar-link :href="route('siswa.nilai.index')" :active="request()->routeIs('siswa.nilai.*')">
        <img src="{{ asset('images/siswa/nilai.svg') }}" alt="nilai" class="w-4 h-4 shrink-0">
        Nilai
    </x-sidebar-link>
    <x-sidebar-link :href="route('siswa.notifikasi.index')" :active="request()->routeIs('siswa.notifikasi.*')">
        <img src="{{ asset('images/siswa/notif.svg') }}" alt="notifikasi" class="w-4 h-4 shrink-0">
        Notifikasi
        @if ($adaNotifBaru)
            <span class="ml-auto w-2.5 h-2.5 rounded-full bg-coral" aria-label="Ada notifikasi baru"></span>
        @endif
    </x-sidebar-link>
</nav>
