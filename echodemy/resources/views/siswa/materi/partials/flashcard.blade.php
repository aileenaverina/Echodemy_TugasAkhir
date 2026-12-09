<button type="button" id="flashcard-btn"
    class="shrink-0 px-4 py-2 rounded-md bg-amber text-ink text-sm font-medium disabled:opacity-60">
    Buat Flashcard
</button>

<style>
    .fc-scene {
        perspective: 1000px;
    }

    .fc-card {
        position: relative;
        width: 100%;
        height: 240px;
        cursor: pointer;
        transform-style: preserve-3d;
        transition: transform 0.6s cubic-bezier(0.4, 0.2, 0.2, 1);
    }

    .fc-card.flipped {
        transform: rotateY(180deg);
    }

    .fc-face {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        padding: 1.5rem;
        overflow-y: auto;
        text-align: center;
        border: 1px solid #E7E0D2;
        border-radius: 0.75rem;
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
    }

    .fc-face>.fc-body {
        margin: auto 0;
    }

    .fc-front {
        background: #FBF7EF;
    }

    .fc-back {
        background: #F3EDE0;
        transform: rotateY(180deg);
    }

    @media (prefers-reduced-motion: reduce) {
        .fc-card {
            transition: none;
        }
    }
</style>

<div id="flashcard-modal" class="hidden fixed inset-0 z-50 bg-ink/50 flex items-center justify-center p-4">
    <div class="bg-putih rounded-2xl w-full max-w-md p-5">
        <div class="flex items-center justify-between mb-3">
            <p class="font-display font-semibold">Flashcard</p>
            <button type="button" id="flashcard-close" class="text-2xl leading-none text-hitam2">&times;</button>
        </div>

        <div class="fc-scene">
            <div id="flashcard-card" class="fc-card" role="button" tabindex="0" aria-label="Balik kartu">
                <div class="fc-face fc-front">
                    <div class="fc-body">
                        <span class="block text-xs uppercase tracking-widest text-hitam2 mb-3">Pertanyaan /
                            Istilah</span>
                        <span id="flashcard-depan" class="block text-lg"></span>
                    </div>
                </div>
                <div class="fc-face fc-back">
                    <div class="fc-body">
                        <span class="block text-xs uppercase tracking-widest text-hitam2 mb-3">Jawaban</span>
                        <span id="flashcard-belakang" class="block text-lg"></span>
                    </div>
                </div>
            </div>
        </div>
        <p class="text-xs text-hitam2 text-center mt-2">Ketuk kartu untuk membalik. Dibuat oleh AI, cocokkan lagi dengan
            materi.</p>

        <div class="flex items-center justify-between mt-4">
            <button type="button" id="flashcard-prev"
                class="px-3 py-1.5 rounded-lg border border-border text-sm disabled:opacity-40">Sebelumnya</button>
            <span id="flashcard-count" class="text-sm text-hitam2"></span>
            <button type="button" id="flashcard-next"
                class="px-3 py-1.5 rounded-lg border border-border text-sm disabled:opacity-40">Selanjutnya</button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let kartu = [];
        let index = 0;
        let terbalik = false;
        let timer = null;

        function isiTeks() {
            $('#flashcard-depan').text(kartu[index].depan);
            $('#flashcard-belakang').text(kartu[index].belakang);
        }

        function isiPenanda() {
            $('#flashcard-count').text((index + 1) + ' / ' + kartu.length);
            $('#flashcard-prev').prop('disabled', index === 0);
            $('#flashcard-next').prop('disabled', index === kartu.length - 1);
        }

        function buka() {
            clearTimeout(timer);
            index = 0;
            terbalik = false;
            $('#flashcard-card').removeClass('flipped');
            isiTeks();
            isiPenanda();
            $('#flashcard-modal').removeClass('hidden');
        }

        function balik() {
            terbalik = !terbalik;
            $('#flashcard-card').toggleClass('flipped', terbalik);
        }

        function pindah(arah) {
            const baru = index + arah;
            if (baru < 0 || baru >= kartu.length) return;

            // kalau kartu sedang terbalik, balikkan dulu dan ganti teks
            // saat sisi jawaban sudah tidak terlihat, supaya jawaban kartu
            // berikutnya tidak sempat kelihatan
            const tunda = terbalik ? 300 : 0;
            terbalik = false;
            index = baru;
            $('#flashcard-card').removeClass('flipped');
            isiPenanda();

            clearTimeout(timer);
            if (tunda) {
                timer = setTimeout(isiTeks, tunda);
            } else {
                isiTeks();
            }
        }

        $('#flashcard-btn').on('click', function() {
            // selama halaman belum di-reload, pakai hasil yang sudah ada
            if (kartu.length) return buka();

            const $btn = $(this).prop('disabled', true).text('Membuat flashcard...');

            $.post('{{ route('siswa.materi.flashcard', $materi) }}', {
                _token: '{{ csrf_token() }}',
            }).done(function(data) {
                kartu = data.kartu;
                buka();
            }).fail(function(xhr) {
                const pesan = xhr.status === 429 ?
                    'Terlalu sering mencoba, tunggu sebentar.' :
                    (xhr.responseJSON?.message || 'Gagal membuat flashcard.');
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: pesan,
                    confirmButtonColor: '#1C1A17'
                });
            }).always(function() {
                $btn.prop('disabled', false).text('Buat Flashcard');
            });
        });

        $('#flashcard-card').on('click', balik).on('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                balik();
            }
        });
        $('#flashcard-prev').on('click', () => pindah(-1));
        $('#flashcard-next').on('click', () => pindah(1));
        $('#flashcard-close').on('click', () => $('#flashcard-modal').addClass('hidden'));
    });
</script>
