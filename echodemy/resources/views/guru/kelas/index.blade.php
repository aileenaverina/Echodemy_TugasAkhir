<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold tracking-widest text-coral uppercase mb-1">Kelas Saya</p>
                <h1 class="font-display text-2xl font-semibold">Kelas yang Saya Ajar</h1>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('guru.kelas.index', ['filter' => 'aktif']) }}"
                    class="px-4 py-2 rounded-full text-sm font-medium transition {{ $filter === 'aktif' ? 'bg-ink text-cream' : 'bg-putih text-hitam2 border border-border hover:bg-cream2' }}">
                    Aktif
                </a>
                <a href="{{ route('guru.kelas.index', ['filter' => 'selesai']) }}"
                    class="px-4 py-2 rounded-full text-sm font-medium transition {{ $filter === 'selesai' ? 'bg-ink text-cream' : 'bg-putih text-hitam2 border border-border hover:bg-cream2' }}">
                    Selesai
                </a>
            </div>
        </div>
    </x-slot>

    @if ($items->isEmpty())
        <div class="bg-putih rounded-2xl shadow-sm p-8 text-center text-hitam2">
            Belum ada mata pelajaran yang kamu ajar.
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($items as $mpk)
                <a href="{{ route('guru.mata-pelajaran-kelas.show', $mpk) }}"
                    class="block bg-putih rounded-2xl shadow-sm p-5 hover:shadow-md transition">
                    <div class="flex items-start justify-between mb-2">
                        <span class="text-xs font-semibold uppercase"
                            style="color: {{ $mpk->mataPelajaran->warna }}; text-shadow: -0.5px -0.5px 0 #E7E0D2, 0.5px -0.5px 0 #E7E0D2, -0.5px 0.5px 0 #E7E0D2, 0.5px 0.5px 0 #E7E0D2;">
                            {{ $mpk->mataPelajaran->nama }}
                        </span>
                        <span
                            class="inline-block px-3 py-1 rounded-full text-xs font-medium bg-amber/60 text-hitam">Pengajar</span>
                    </div>
                    <p class="font-display font-semibold text-lg">{{ $mpk->kelas->nama }}</p>
                    <p class="text-sm text-hitam2 mt-1">{{ $mpk->kelas->jumlah_siswa }} Siswa</p>
                </a>
            @endforeach
        </div>
    @endif
</x-app-layout>
