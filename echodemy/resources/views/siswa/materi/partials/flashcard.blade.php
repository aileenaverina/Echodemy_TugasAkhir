<button type="button" id="flashcard-btn"
    class="mb-4 px-4 py-2 rounded-full bg-amber text-ink text-sm font-medium disabled:opacity-60">
    Buat Flashcard
</button>

<div id="flashcard-modal" class="hidden fixed inset-0 z-50 bg-ink/50 flex items-center justify-center p-4">
    <div class="bg-putih rounded-2xl w-full max-w-md p-5">
        <div class="flex items-center justify-between mb-3">
            <p class="font-display font-semibold">Flashcard</p>
            <button type="button" id="flashcard-close" class="text-2xl leading-none text-hitam2">&times;</button>
        </div>

        <button type="button" id="flashcard-card"
            class="w-full min-h-[200px] rounded-xl border border-border bg-cream p-6 text-center">
            <span id="flashcard-side" class="block text-xs uppercase tracking-widest text-hitam2 mb-3"></span>
            <span id="flashcard-text" class="block text-lg"></span>
        </button>
        <p class="text-xs text-hitam2 text-center mt-2">Ketuk kartu untuk membalik. Dibuat oleh AI, cocokkan lagi dengan materi.</p>

        <div class="flex items-center justify-between mt-4">
            <button type="button" id="flashcard-prev" class="px-3 py-1.5 rounded-lg border border-border text-sm disabled:opacity-40">Sebelumnya</button>
            <span id="flashcard-count" class="text-sm text-hitam2"></span>
            <button type="button" id="flashcard-next" class="px-3 py-1.5 rounded-lg border border-border text-sm disabled:opacity-40">Selanjutnya</button>
        </div>
    </div>
</div>

<script>
    $(function() {
        let kartu = [];
        let index = 0;
        let terbalik = false;

        function tampilkan() {
            $('#flashcard-side').text(terbalik ? 'Jawaban' : 'Pertanyaan / Istilah');
            $('#flashcard-text').text(terbalik ? kartu[index].belakang : kartu[index].depan);
            $('#flashcard-count').text((index + 1) + ' / ' + kartu.length);
            $('#flashcard-prev').prop('disabled', index === 0);
            $('#flashcard-next').prop('disabled', index === kartu.length - 1);
        }

        function buka() {
            index = 0;
            terbalik = false;
            tampilkan();
            $('#flashcard-modal').removeClass('hidden');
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
                Swal.fire({ icon: 'error', title: 'Gagal', text: pesan, confirmButtonColor: '#1C1A17' });
            }).always(function() {
                $btn.prop('disabled', false).text('Buat Flashcard');
            });
        });

        $('#flashcard-card').on('click', function() {
            terbalik = !terbalik;
            tampilkan();
        });
        $('#flashcard-prev').on('click', function() {
            index--;
            terbalik = false;
            tampilkan();
        });
        $('#flashcard-next').on('click', function() {
            index++;
            terbalik = false;
            tampilkan();
        });
        $('#flashcard-close').on('click', () => $('#flashcard-modal').addClass('hidden'));
    });
</script>
