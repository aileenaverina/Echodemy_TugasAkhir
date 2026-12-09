<x-app-layout>
    <x-slot name="header">
        <p class="text-xs font-semibold tracking-widest text-coral uppercase mb-1">
            <a href="{{ $backUrl ?? route('siswa.mata-pelajaran-kelas.show', $mataPelajaranKelas) }}"
                class="hover:underline">{{ $mataPelajaranKelas->mataPelajaran->nama }}</a>
        </p>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="font-display text-2xl font-semibold">{{ $materi->nama }}</h1>

            @if ($ttsAvailable)
                @include('siswa.materi.partials.flashcard')
            @endif
        </div>
    </x-slot>


    <div id="unsupported-warning" class="hidden bg-coral/10 text-coral text-sm rounded-lg px-4 py-3 mb-4">
        Browser kamu belum mendukung fitur Text-to-Speech. Coba gunakan Google Chrome atau Microsoft Edge versi terbaru.
    </div>

    @if ($ttsAvailable)
        <p class="text-md text-teal font-semibold mb-4">💡 Gunakan Fitur TEXT-TO-SPEECH untuk mendengarkan materi. Blok
            teks di bawah untuk memunculkan tombol dengarkan.</p>
    @endif
    <div id="tts-bar"
        class="hidden sticky top-2 z-40 max-w-3xl mb-4 bg-putih border border-border rounded-2xl shadow-sm px-4 py-3 flex flex-wrap items-center gap-3">
        <button type="button" id="tts-all-btn"
            class="bg-ink text-cream text-sm font-medium rounded-lg px-4 py-2 hover:bg-hitam flex items-center gap-2">
            <svg id="tts-all-icon" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M8 5v14l11-7z" />
            </svg>
            <span id="tts-all-label">Dengarkan Semua</span>
        </button>
        <button type="button" id="tts-stop-btn"
            class="hidden bg-cream2 text-ink text-sm font-medium rounded-lg px-4 py-2 hover:bg-border flex items-center gap-2">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M6 6h12v12H6z" />
            </svg>
            Berhenti
        </button>
        <div class="flex items-center gap-2 ml-auto">
            <label for="tts-rate" class="text-xs font-semibold uppercase text-hitam2">Kecepatan</label>
            <select id="tts-rate"
                class="rounded-lg border-border bg-cream2 focus:border-coral focus:ring-coral text-sm py-1.5">
                <option value="0.5">0.5x</option>
                <option value="0.75">0.75x</option>
                <option value="1">1x (Normal)</option>
                <option value="1.25">1.25x</option>
                <option value="1.5">1.5x</option>
                <option value="2">2x</option>
            </select>
        </div>
    </div>
    <div class="bg-putih rounded-2xl shadow-sm p-5 sm:p-6 max-w-3xl">
        @if ($materi->tipe === 'teks')
            <div id="content-panel" class="prose prose-sm max-w-none text-ink leading-relaxed">
                {!! nl2br(e($materi->konten)) !!}
            </div>
        @elseif ($materi->tipe === 'url')
            <p class="text-xs font-semibold tracking-widest uppercase text-hitam2 mb-4">Tautan</p>
            <a href="{{ $materi->url }}" target="_blank" rel="noopener"
                class="inline-flex items-center gap-2 bg-ink text-cream text-sm font-medium rounded-lg px-4 py-2.5 hover:bg-hitam">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                </svg>
                Buka Tautan
            </a>
            <p class="text-xs text-hitam2 mt-3">Fitur Dengarkan tidak tersedia untuk tautan.</p>
        @else
            @php $downloadUrl = \Storage::url($materi->file); @endphp

            @if ($isPdf)
                <div class="flex items-center justify-between mb-4">
                    <p class="text-xs font-semibold tracking-widest uppercase text-hitam2">Konten</p>
                    <a href="{{ $downloadUrl }}" download class="text-sm font-medium text-coral hover:underline">Unduh
                        PDF</a>
                </div>
                <div id="pdf-loading" class="text-sm text-hitam2">Memuat teks dari PDF...</div>
                <div id="content-panel" class="hidden prose prose-sm max-w-none text-ink leading-relaxed"></div>
                <div id="pdf-empty-warning" class="hidden bg-amber/10 text-hitam text-sm rounded-lg px-4 py-3 mt-3">
                    Teks tidak dapat dideteksi dari PDF ini (kemungkinan hasil pindai/scan). Fitur Dengarkan tidak
                    tersedia untuk file ini.
                </div>
            @else
                <p class="text-xs font-semibold tracking-widest uppercase text-hitam2 mb-4">File</p>
                <a href="{{ $downloadUrl }}" download
                    class="inline-flex items-center gap-2 bg-ink text-cream text-sm font-medium rounded-lg px-4 py-2.5 hover:bg-hitam">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                    </svg>
                    Unduh {{ strtoupper($ext) }}
                </a>
                <p class="text-xs text-hitam2 mt-3">Fitur Dengarkan tidak tersedia untuk file Word/PowerPoint. Unduh
                    file untuk membacanya lewat aplikasi terkait.</p>
            @endif
        @endif
    </div>

    <!-- Tombol play mengambang, muncul di dekat teks yang diblok -->
    <button type="button" id="floating-play-btn"
        class="hidden fixed z-50 w-10 h-10 rounded-full bg-ink text-cream shadow-lg flex items-center justify-center hover:bg-hitam">
        <svg id="floating-play-icon" class="w-4 h-4 ml-0.5" fill="currentColor" viewBox="0 0 24 24">
            <path d="M8 5v14l11-7z" />
        </svg>
    </button>

    @if ($materi->tipe === 'file' && $isPdf)
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    @endif

    <script>
        $(function() {
            const hasTTS = 'speechSynthesis' in window;
            if (!hasTTS) $('#unsupported-warning').removeClass('hidden');

            function enableReadAll() {
                if (hasTTS) $('#tts-bar').removeClass('hidden');
            }
            @if ($materi->tipe === 'teks')
                enableReadAll();
            @endif

            if (hasTTS) {
                let voices = [];
                let rate = 1;
                try {
                    rate = parseFloat(localStorage.getItem('tts-rate')) || 1;
                } catch (e) {}
                $('#tts-rate').val(String(rate));
                if (!$('#tts-rate').val()) {
                    rate = 1;
                    $('#tts-rate').val('1');
                }

                let currentText = ''; // teks yang diblok
                let state = {
                    source: null,
                    status: 'idle'
                }; // source: 'all' | 'selection'
                let chunks = [],
                    chunkIndex = 0,
                    session = 0,
                    restartOnResume = false;

                function loadVoices() {
                    voices = speechSynthesis.getVoices();
                }
                loadVoices();
                speechSynthesis.onvoiceschanged = loadVoices;

                function getVoice() {
                    return voices.find(v => v.lang.replace('_', '-').toLowerCase().startsWith('id'));
                }

                function setPlayIcon($icon, playing, nudge) {
                    $icon.html(playing ? '<path d="M6 5h4v14H6zM14 5h4v14h-4z" />' : '<path d="M8 5v14l11-7z" />');
                    if (nudge) $icon.toggleClass('ml-0.5', !playing);
                }

                function refreshUI() {
                    const playing = state.status === 'playing';
                    const paused = state.status === 'paused';
                    const allActive = state.source === 'all';
                    const selActive = state.source === 'selection';

                    setPlayIcon($('#tts-all-icon'), allActive && playing, false);
                    $('#tts-all-label').text(allActive && playing ? 'Jeda' : (allActive && paused ? 'Lanjutkan' :
                        'Dengarkan Semua'));
                    $('#tts-stop-btn').toggleClass('hidden', state.status === 'idle');
                    setPlayIcon($('#floating-play-icon'), selActive && playing, true);
                }

                // Pecah teks per kalimat supaya tidak terpotong di teks panjang
                // dan posisi bacaan bisa dilanjutkan saat kecepatan diubah.
                function splitChunks(text) {
                    const result = [];
                    text.replace(/\s*\n+\s*/g, '\n').split('\n').forEach(function(line) {
                        const sentences = line.match(/[^.!?]+[.!?]*\s*/g) || [line];
                        let buf = '';
                        sentences.forEach(function(s) {
                            const parts = s.length > 300 ? (s.match(/.{1,250}(\s|$)/g) || [s]) : [
                                s
                            ];
                            parts.forEach(function(p) {
                                if ((buf + p).length > 200 && buf) {
                                    result.push(buf.trim());
                                    buf = '';
                                }
                                buf += p;
                            });
                        });
                        if (buf.trim()) result.push(buf.trim());
                    });
                    return result.filter(Boolean);
                }

                function hardCancel() {
                    speechSynthesis.cancel();
                    speechSynthesis.resume();
                }

                function speakChunk(mySession) {
                    if (mySession !== session) return;

                    if (chunkIndex >= chunks.length) {
                        state = {
                            source: null,
                            status: 'idle'
                        };
                        refreshUI();
                        return;
                    }

                    const u = new SpeechSynthesisUtterance(chunks[chunkIndex]);
                    u.lang = 'id-ID';
                    u.voice = getVoice();
                    u.rate = rate;
                    u.onend = function() {
                        if (mySession !== session) return;
                        chunkIndex++;
                        speakChunk(mySession);
                    };
                    u.onerror = function(e) {
                        if (mySession !== session) return;
                        if (e.error === 'interrupted' || e.error === 'canceled') return;
                        stopSpeech();
                    };
                    speechSynthesis.speak(u);
                }

                function startSpeech(text, source) {
                    if (!getVoice()) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Suara tidak tersedia',
                            text: 'Perangkat/browser kamu tidak memiliki suara Bahasa Indonesia untuk Text-to-Speech.',
                            confirmButtonColor: '#1C1A17',
                        });
                        return;
                    }

                    chunks = splitChunks(text);
                    if (!chunks.length) return;

                    session++;
                    hardCancel();
                    chunkIndex = 0;
                    restartOnResume = false;
                    state = {
                        source: source,
                        status: 'playing'
                    };
                    speakChunk(session);
                    refreshUI();
                }

                function restartCurrent() {
                    session++;
                    hardCancel();
                    restartOnResume = false;
                    state.status = 'playing';
                    speakChunk(session);
                    refreshUI();
                }

                function stopSpeech() {
                    session++;
                    hardCancel();
                    restartOnResume = false;
                    state = {
                        source: null,
                        status: 'idle'
                    };
                    refreshUI();
                }

                function toggle(source, getText) {
                    if (state.source === source && state.status === 'playing') {
                        speechSynthesis.pause();
                        state.status = 'paused';
                    } else if (state.source === source && state.status === 'paused') {
                        if (restartOnResume) {
                            restartCurrent();
                        } else {
                            speechSynthesis.resume();
                            state.status = 'playing';
                        }
                    } else {
                        startSpeech(getText(), source);
                    }
                    refreshUI();
                }

                function hideFloatingBtn() {
                    $('#floating-play-btn').addClass('hidden');
                    if (state.source === 'selection') stopSpeech();
                }

                // Dengarkan semua
                $('#tts-all-btn').on('click', function() {
                    toggle('all', function() {
                        const panel = document.getElementById('content-panel');
                        return panel ? panel.innerText : '';
                    });
                });

                $('#tts-stop-btn').on('click', stopSpeech);

                // Kecepatan (berlaku untuk "semua" maupun teks yang diblok)
                $('#tts-rate').on('change', function() {
                    rate = parseFloat($(this).val()) || 1;
                    try {
                        localStorage.setItem('tts-rate', rate);
                    } catch (e) {}

                    if (state.status === 'playing') restartCurrent();
                    else if (state.status === 'paused') restartOnResume = true;
                });

                // Deteksi seleksi teks (mouse di desktop, touch/selection di HP)
                $(document).on('mouseup touchend', function(e) {
                    if ($(e.target).closest('#floating-play-btn, #tts-bar').length) return;

                    setTimeout(function() {
                        const selection = window.getSelection();
                        const text = selection.toString().trim();

                        if (!text || !$('#content-panel')[0]?.contains(selection.anchorNode)) {
                            hideFloatingBtn();
                            return;
                        }

                        if (state.source === 'selection') stopSpeech();
                        currentText = text;

                        const range = selection.getRangeAt(0);
                        const rect = range.getBoundingClientRect();

                        const maxLeft = $(window).width() - 48;
                        $('#floating-play-btn').css({
                            top: Math.max(8, rect.top - 48) + 'px',
                            left: Math.min(maxLeft, Math.max(8, rect.left + (rect.width /
                                    2) - 20)) +
                                'px',
                        }).removeClass('hidden');

                        refreshUI();
                    }, 10);
                });

                $('#floating-play-btn').on('click', function() {
                    if (!currentText) return;
                    toggle('selection', function() {
                        return currentText;
                    });
                });
            }

            @if ($materi->tipe === 'file' && $isPdf)
                pdfjsLib.GlobalWorkerOptions.workerSrc =
                    'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

                fetch('{{ \Storage::url($materi->file) }}')
                    .then(res => res.arrayBuffer())
                    .then(async function(arrayBuffer) {
                        const pdf = await pdfjsLib.getDocument({
                            data: arrayBuffer
                        }).promise;
                        let fullText = '';

                        for (let i = 1; i <= pdf.numPages; i++) {
                            const page = await pdf.getPage(i);
                            const content = await page.getTextContent();
                            fullText += content.items.map(item => item.str).join(' ') + '\n\n';
                        }

                        fullText = fullText.trim();
                        $('#pdf-loading').addClass('hidden');

                        if (fullText) {
                            const paragraphs = fullText.split('\n\n').map(function(p) {
                                return '<p class="mb-3">' + $('<div>').text(p).html() + '</p>';
                            }).join('');
                            $('#content-panel').removeClass('hidden').html(paragraphs);
                            enableReadAll();
                        } else {
                            $('#pdf-empty-warning').removeClass('hidden');
                        }
                    })
                    .catch(function() {
                        $('#pdf-loading').addClass('hidden');
                        $('#pdf-empty-warning').removeClass('hidden').text('Gagal memuat teks dari PDF ini.');
                    });
            @endif
        });
    </script>
</x-app-layout>
