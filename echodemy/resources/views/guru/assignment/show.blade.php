<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold tracking-widest text-coral uppercase mb-1">
            <a href="{{ route('guru.kelas.index') }}" class="hover:underline">Kelas Saya</a> &middot;
            <a href="{{ route('guru.mata-pelajaran-kelas.show', $assignment->bahanAjar->mataPelajaranKelas) }}"
                class="hover:underline">{{ $assignment->bahanAjar->mataPelajaranKelas->mataPelajaran->nama }}</a>
        </p>
        <h1 class="font-display text-2xl font-semibold">{{ $assignment->judul }}</h1>
    </x-slot>

    @if (session('success'))
        <div class="bg-teal/10 text-teal text-sm rounded-lg px-4 py-3 mb-4">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="bg-coral/10 text-coral text-sm rounded-lg px-4 py-3 mb-4">{{ $errors->first() }}</div>
    @endif

    <div class="bg-putih rounded-2xl shadow-sm p-5 mb-6 inline-flex items-center gap-10">
        <div>
            <p class="text-[11px] font-semibold tracking-widest uppercase text-hitam2 mb-1">Terkumpul</p>
            <p class="font-medium">{{ $hasilList->count() }}/{{ $totalSiswa }} Siswa</p>
        </div>
        <div>
            <p class="text-[11px] font-semibold tracking-widest uppercase text-hitam2 mb-1">Batas Waktu</p>
            <p class="font-medium">{{ $assignment->batas_waktu?->format('d M Y H:i') ?? '-' }}</p>
        </div>
        <button type="button" id="pengaturan-btn"
            class="bg-cream2 text-ink text-sm font-medium rounded-lg px-4 py-2.5 hover:bg-border">
            Pengaturan
        </button>
    </div>

    <div class="bg-putih rounded-2xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-border text-left text-[11px] tracking-widest uppercase text-hitam2">
                    <th class="px-5 py-3 font-semibold">Nama</th>
                    <th class="px-5 py-3 font-semibold">Pengumpulan</th>
                    <th class="px-5 py-3 font-semibold">Jawaban</th>
                    <th class="px-5 py-3 font-semibold">Status</th>
                    <th class="px-5 py-3 font-semibold">Nilai</th>
                    <th class="px-5 py-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($hasilList as $hasil)
                    <tr class="border-b border-border last:border-0">
                        <td class="px-5 py-4 font-medium">{{ $hasil->siswa->nama_lengkap }}</td>
                        <td class="px-5 py-4 text-hitam2">{{ $hasil->created_at->format('d/m/y H.i.s') }}</td>
                        <td class="px-5 py-4">
                            @if ($hasil->file)
                                <a href="{{ \Storage::url($hasil->file) }}" target="_blank"
                                    class="text-coral hover:underline text-xs">Lihat File</a>
                            @endif
                            @if ($hasil->text)
                                <p class="text-xs text-hitam2 mt-1 line-clamp-2 max-w-xs">{{ $hasil->text }}</p>
                            @endif
                            @if (!$hasil->file && !$hasil->text)
                                <span class="text-xs text-hitam2">-</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <span
                                class="inline-block px-3 py-1 rounded-full text-xs font-medium {{ $hasil->status === 'dinilai' ? 'bg-teal/60 text-hitam' : 'bg-amber/60 text-hitam' }}">
                                {{ ucfirst($hasil->status) }}
                            </span>
                        </td>
                        <td class="px-5 py-4">{{ $hasil->nilai ?? '-' }}</td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2">
                                @if ($hasil->file)
                                    <a href="{{ \Storage::url($hasil->file) }}" target="_blank"
                                        class="w-8 h-8 rounded-lg bg-teal/60 text-hitam flex items-center justify-center hover:bg-teal/70">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                                        </svg>
                                    </a>
                                @endif
                                <button type="button"
                                    class="mark-nilai-btn w-8 h-8 rounded-lg bg-amber/60 text-hitam flex items-center justify-center hover:bg-amber/70"
                                    data-id="{{ $hasil->id }}" data-nilai="{{ $hasil->nilai }}"
                                    data-nama="{{ $hasil->siswa->nama_lengkap }}" data-text="{{ $hasil->text }}"
                                    data-file="{{ $hasil->file ? \Storage::url($hasil->file) : '' }}">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-hitam2">Belum ada siswa yang mengumpulkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div id="nilai-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4 py-8 overflow-y-auto">
        <div class="modal-overlay absolute inset-0 bg-ink/40"></div>
        <div class="relative bg-putih rounded-2xl shadow-lg w-full max-w-lg p-6 my-auto">
            <p class="text-xs font-semibold tracking-widest text-coral uppercase mb-1">Beri Nilai</p>
            <h2 class="font-display font-semibold text-lg mb-4">Nilai Tugas</h2>
            <div class="mb-4">
                <p class="text-xs font-semibold uppercase text-hitam2">Siswa</p>
                <p id="nilai-nama" class="font-medium"></p>
            </div>
            <div class="mb-4">
                <p class="text-xs font-semibold uppercase text-hitam2 mb-2">Jawaban</p>
                <div id="nilai-jawaban-text"
                    class="hidden bg-cream2 rounded-lg p-3 text-sm whitespace-pre-line max-h-60 overflow-y-auto"></div>
                <a id="nilai-jawaban-file" href="#" target="_blank"
                    class="hidden inline-block mt-2 text-coral text-sm hover:underline">Lihat File</a>
                <p id="nilai-jawaban-kosong" class="hidden text-sm text-hitam2">-</p>
            </div>
            <form id="nilai-form" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="text-xs font-semibold uppercase text-hitam2">Nilai (0-100)</label>
                    <input type="number" name="nilai" id="nilai-input" min="0" max="100" required
                        class="mt-2 w-full rounded-lg border-border bg-cream2 focus:border-coral focus:ring-coral text-sm">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button"
                        class="modal-close-btn text-sm font-medium text-hitam2 px-4 py-2 hover:text-ink">Batal</button>
                    <button type="submit"
                        class="bg-ink text-cream text-sm font-medium rounded-lg px-4 py-2 hover:bg-hitam">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal Pengaturan-->
    <div id="pengaturan-modal"
        class="hidden fixed inset-0 z-50 flex items-center justify-center px-4 py-8 overflow-y-auto">
        <div class="modal-overlay absolute inset-0 bg-ink/40"></div>
        <div class="relative bg-putih rounded-2xl shadow-lg w-full max-w-md p-6 my-auto">
            <p class="text-xs font-semibold tracking-widest text-coral uppercase mb-1">Pengaturan</p>
            <h2 class="font-display font-semibold text-lg mb-4">Pengaturan Tugas</h2>

            <form method="POST" action="{{ route('guru.assignment.pengaturan.update', $assignment) }}"
                class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="text-xs font-semibold uppercase text-hitam2">Judul</label>
                    <input type="text" name="judul" required value="{{ old('judul', $assignment->judul) }}"
                        class="mt-2 w-full rounded-lg border-border bg-cream2 focus:border-coral focus:ring-coral text-sm">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-semibold uppercase text-hitam2">Kategori</label>
                        <select name="kategori"
                            class="mt-2 w-full rounded-lg border-border bg-cream2 focus:border-coral focus:ring-coral text-sm">
                            @foreach (['harian' => 'Harian', 'tengah_semester' => 'Tengah Semester (UTS)', 'akhir_semester' => 'Akhir Semester (UAS)'] as $v => $l)
                                <option value="{{ $v }}" @selected(old('kategori', $assignment->kategori) === $v)>{{ $l }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-hitam2">Jenis Pengumpulan</label>
                        <select name="tipe_pengumpulan"
                            class="mt-2 w-full rounded-lg border-border bg-cream2 focus:border-coral focus:ring-coral text-sm">
                            @foreach (['file' => 'File', 'text' => 'Teks', 'keduanya' => 'Keduanya'] as $v => $l)
                                <option value="{{ $v }}" @selected(old('tipe_pengumpulan', $assignment->tipe_pengumpulan) === $v)>{{ $l }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-hitam2">Batas Waktu</label>
                        <input type="datetime-local" name="batas_waktu" required
                            value="{{ old('batas_waktu', $assignment->batas_waktu?->format('Y-m-d\TH:i')) }}"
                            class="mt-2 w-full rounded-lg border-border bg-cream2 focus:border-coral focus:ring-coral text-sm">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-hitam2">Bobot Nilai Akhir (%)</label>
                        <input type="number" name="persen_nilai_akhir" min="0" max="100"
                            value="{{ old('persen_nilai_akhir', $assignment->persen_nilai_akhir ?? 0) }}"
                            class="mt-2 w-full rounded-lg border-border bg-cream2 focus:border-coral focus:ring-coral text-sm">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button"
                        class="modal-close-btn text-sm font-medium text-hitam2 px-4 py-2 hover:text-ink">Batal</button>
                    <button type="submit"
                        class="bg-ink text-cream text-sm font-medium rounded-lg px-4 py-2 hover:bg-hitam">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        $(function() {
            $('.mark-nilai-btn').on('click', function() {
                const $btn = $(this);
                const teks = $btn.attr('data-text') || '';
                const file = $btn.attr('data-file') || '';

                $('#nilai-nama').text($btn.attr('data-nama') || '');
                $('#nilai-jawaban-text').text(teks).toggleClass('hidden', !teks);
                $('#nilai-jawaban-file').attr('href', file || '#').toggleClass('hidden', !file);
                $('#nilai-jawaban-kosong').toggleClass('hidden', !!(teks || file));

                $('#nilai-input').val($btn.data('nilai'));
                $('#nilai-form').attr('action',
                    '{{ url('/guru/assignment/' . $assignment->id . '/hasil') }}/' + $btn.data('id')
                );
                $('#nilai-modal').removeClass('hidden');
            });

            $('#pengaturan-btn').on('click', function() {
                $('#pengaturan-modal').removeClass('hidden');
            });

            $('.modal-close-btn, .modal-overlay').on('click', function() {
                $(this).closest('[id$="-modal"]').addClass('hidden');
            });

            @if ($errors->any())
                $('#pengaturan-modal').removeClass('hidden');
            @endif
        });
    </script>
</x-app-layout>
