<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold tracking-widest text-coral uppercase mb-1">Kelas Saya</p>
        <h1 class="font-display text-2xl font-semibold">Hasil {{ $latihan->judul }}</h1>
    </x-slot>

    <div class="bg-teal/10 rounded-2xl px-5 py-4 flex items-center justify-between mb-6">
        <p class="font-display font-semibold text-teal">Nilai</p>
        <p class="font-display font-semibold text-2xl">{{ $answers->sum('nilai') }}/100</p>
    </div>
    
    @unless ($tampilkanKunci)
        <p class="text-xs text-hitam2 mb-4">Kunci jawaban baru ditampilkan setelah deadline lewat.</p>
    @endunless
    <div class="space-y-4">
        @foreach ($answers as $answer)
            @php
                $detail = $answer->detailLatihan;
                $dipilih = $detail->tipe_soal === 'pilihan_ganda' ? (json_decode($answer->jawaban, true) ?: []) : [];
            @endphp
            <div class="bg-putih rounded-2xl shadow-sm p-5">
                <p class="text-xs font-semibold text-hitam2 mb-1">Soal {{ $detail->nomor }} &middot; Nilai:
                    {{ $answer->nilai }}/{{ $detail->nilai }}</p>
                <p class="font-medium mb-3">{{ $detail->pertanyaan }}</p>

                <div class="bg-cream2 rounded-lg p-4">
                    <p class="text-xs font-semibold uppercase text-hitam2 mb-1">Jawabanmu</p>
                    <p class="text-sm">{{ $answer->teksJawaban() ?: '(tidak dijawab)' }}</p>
                    {{-- Kunci jawaban: hanya setelah deadline lewat, dan tidak untuk esai --}}
                    @if ($tampilkanKunci && $detail->tipe_soal === 'pilihan_ganda')
                        <div class="mt-3 space-y-1.5">
                            <p class="text-xs font-semibold uppercase text-hitam2">Kunci Jawaban</p>
                            @foreach ($detail->pilihanUrut($submission->id) as $pilihan)
                                @php
                                    $benar = $pilihan->persentase_correct > 0;
                                    $terpilih = in_array($pilihan->id, $dipilih);
                                @endphp
                                <div
                                    class="flex items-center gap-3 px-4 py-2 rounded-lg border text-sm {{ $benar ? 'border-teal bg-teal/10' : 'border-border' }}">
                                    <span
                                        class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-semibold shrink-0 {{ $benar ? 'bg-teal text-white' : 'bg-cream2 text-hitam2' }}">{{ chr(65 + $loop->index) }}</span>
                                    <span class="flex-1">{{ $pilihan->pilihan_jawaban }}</span>
                                    @if ($benar)
                                        <span class="text-xs font-semibold text-teal">Benar</span>
                                    @endif
                                    @if ($terpilih)
                                        <span class="text-xs text-hitam2">(pilihanmu)</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @elseif ($tampilkanKunci && $detail->tipe_soal === 'isian' && is_array($detail->jawaban) && count($detail->jawaban))
                        <div class="mt-3 bg-teal/10 rounded-lg p-4">
                            <p class="text-xs font-semibold uppercase text-teal mb-1">Jawaban Benar</p>
                            <p class="text-sm">{{ implode(' / ', $detail->jawaban) }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>
