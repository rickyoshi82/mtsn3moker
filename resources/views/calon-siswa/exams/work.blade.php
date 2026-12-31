<x-app-layout>
    <x-slot name="title">Mengerjakan Tes Akademik</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">{{ $assignment->exam?->nama ?? 'Tes Akademik' }}</h1>
            <p class="page-subtitle">Jawab seluruh soal pilihan ganda. Waktu pengerjaan berjalan otomatis.</p>
        </div>
    </x-slot>

    {{-- Timer --}}
    <div class="exam-timer-wrapper">
        <div class="exam-timer-inner">
            <div class="card exam-timer-card">
                <div class="card-body" style="display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap; padding:1rem 1.25rem;">
                    <div>
                        <p style="font-size:0.75rem; font-weight:600; color:var(--text-muted);">Sisa Waktu</p>
                        <p id="countdown" style="font-size:1.5rem; font-weight:800; color:var(--success-fg); font-variant-numeric:tabular-nums;">--:--</p>
                    </div>
                    <div style="font-size:0.8125rem; color:var(--text-muted); text-align:right;">
                        <p><strong>{{ $questions->count() }} soal</strong> • Nilai minimal {{ $assignment->exam?->nilai_minimal ?? 0 }}</p>
                        <p style="margin-top:0.125rem;">Batas akhir: {{ $deadline->translatedFormat('H:i') }} WIB</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="fade-in exam-work-content" style="max-width:56rem; margin:0 auto; display:flex; flex-direction:column; gap:1rem;">

        <form id="examForm" method="POST" action="{{ route('calon-siswa.exams.submit', $assignment) }}">
            @csrf

            @forelse($questions as $index => $question)
                <div class="card">
                    <div class="card-body">
                        <div style="display:flex; gap:0.75rem; align-items:flex-start;">
                            <span style="display:inline-flex; align-items:center; justify-content:center; width:2rem; height:2rem; border-radius:9999px; background:var(--success-bg); color:var(--success-fg); font-weight:800; font-size:0.875rem; flex-shrink:0;">{{ $index + 1 }}</span>
                            <div style="min-width:0; flex:1;">
                                <p style="font-size:0.9375rem; font-weight:600; line-height:1.65; color:var(--text-strong); white-space:pre-line;">{{ $question->pertanyaan }}</p>
                                @if($question->gambar_url)
                                    <button type="button" class="exam-question-image-trigger" data-exam-image-zoom data-image-url="{{ $question->gambar_url }}" aria-label="Perbesar gambar soal" title="Klik untuk memperbesar gambar">
                                        <img src="{{ $question->gambar_url }}" alt="Gambar soal">
                                    </button>
                                    <p style="font-size:0.6875rem; color:var(--text-muted); margin-top:0.25rem;">Klik gambar untuk melihat lebih besar.</p>
                                @endif
                                <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">Skor: {{ $question->skor }}</p>

                                <div style="display:flex; flex-direction:column; gap:0.5rem; margin-top:0.875rem;">
                                    @foreach($question->pilihan as $kode => $teks)
                                        <label style="display:flex; align-items:flex-start; gap:0.625rem; border:1px solid var(--border-default); border-radius:0.5rem; padding:0.625rem 0.75rem; cursor:pointer; background:var(--surface-card);">
                                            <input type="radio" name="answers[{{ $question->id }}]" value="{{ $kode }}" @checked(($jawabanTersimpan[$question->id] ?? null) === $kode) style="margin-top:0.2rem;" class="exam-answer" data-question-id="{{ $question->id }}">
                                            <span style="font-size:0.875rem; line-height:1.55; color:var(--text-body);"><strong style="margin-right:0.25rem;">{{ $kode }}.</strong> {{ $teks }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card">
                    <div class="card-body" style="text-align:center; padding:2.5rem; color:var(--text-muted);">
                        Paket tes ini belum memiliki soal. Hubungi panitia PPDB.
                    </div>
                </div>
            @endforelse

            <div class="card">
                <div class="card-body" style="display:flex; align-items:center; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                    <div>
                        <p style="font-size:0.8125rem; color:var(--text-muted);">Jawaban akan dinilai otomatis setelah dikumpulkan.</p>
                        <p id="examSaveStatus" aria-live="polite" style="font-size:0.75rem; color:var(--success-fg); margin-top:0.125rem;">Jawaban disimpan otomatis saat dipilih.</p>
                    </div>
                    <button type="submit" class="btn btn-primary" onclick="return confirmSubmit();">
                        <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Kumpulkan Jawaban
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Kunci mode layar penuh --}}
    <div id="examFullscreenGuard" class="exam-fullscreen-guard" role="dialog" aria-modal="true" aria-labelledby="examFullscreenGuardTitle" aria-hidden="true" hidden>
        <div class="exam-fullscreen-guard-card">
            <h2 id="examFullscreenGuardTitle">Mode Layar Penuh Diperlukan</h2>
            <p>Tes sedang dikunci. Halaman pengerjaan harus tetap dalam mode layar penuh sampai Anda selesai mengerjakan tes atau menekan tombol <strong>Kumpulkan Jawaban</strong>.</p>
            <button type="button" id="examFullscreenEnter" class="btn btn-primary">Masuk Layar Penuh</button>
        </div>
    </div>

    {{-- Modal zoom gambar soal --}}
    <div id="examImageModal" class="exam-image-modal" role="dialog" aria-modal="true" aria-label="Zoom gambar soal" aria-hidden="true">
        <div class="exam-image-modal-toolbar">
            <button type="button" id="examImageZoomOut" class="exam-image-modal-btn" aria-label="Perkecil gambar">−</button>
            <span id="examImageZoomLevel" style="min-width:3rem; text-align:center; font-size:0.75rem; font-weight:700; color:white;">100%</span>
            <button type="button" id="examImageZoomIn" class="exam-image-modal-btn" aria-label="Perbesar gambar">+</button>
            <button type="button" id="examImageZoomReset" class="exam-image-modal-btn">Reset</button>
            <button type="button" id="examImageZoomClose" class="exam-image-modal-btn exam-image-modal-btn-close">Tutup</button>
        </div>
        <div id="examImageModalViewport" class="exam-image-modal-viewport">
            <img id="examImageModalImg" class="exam-image-modal-img" src="" alt="Gambar soal diperbesar">
        </div>
    </div>

    @push('scripts')
        <script>
            (function () {
                const deadline = new Date(@json($deadline->toIso8601String()));
                const display = document.getElementById('countdown');
                const form = document.getElementById('examForm');
                const guard = document.getElementById('examFullscreenGuard');
                const guardButton = document.getElementById('examFullscreenEnter');
                const root = document.documentElement;
                let submitted = false;
                let guardAktif = false;

                function isFullscreen() {
                    return Boolean(document.fullscreenElement || document.webkitFullscreenElement || document.msFullscreenElement);
                }

                function requestFullscreen() {
                    if (submitted) {
                        return Promise.resolve();
                    }

                    const request = root.requestFullscreen || root.webkitRequestFullscreen || root.msRequestFullscreen;

                    if (typeof request !== 'function') {
                        return Promise.reject(new Error('Mode layar penuh tidak didukung browser ini.'));
                    }

                    try {
                        const result = request.call(root, { navigationUI: 'hide' });

                        return result && typeof result.then === 'function' ? result : Promise.resolve();
                    } catch (error) {
                        return Promise.reject(error);
                    }
                }

                function tampilkanGuard() {
                    if (!guard || submitted) {
                        return;
                    }

                    guardAktif = true;
                    guard.hidden = false;
                    guard.classList.add('open');
                    guard.setAttribute('aria-hidden', 'false');
                    document.body.style.overflow = 'hidden';
                }

                function sembunyikanGuard() {
                    if (!guard) {
                        return;
                    }

                    guardAktif = false;
                    guard.classList.remove('open');
                    guard.hidden = true;
                    guard.setAttribute('aria-hidden', 'true');
                    document.body.style.overflow = '';
                }

                function pastikanFullscreen() {
                    if (submitted) {
                        return;
                    }

                    if (isFullscreen()) {
                        sembunyikanGuard();

                        return;
                    }

                    requestFullscreen()
                        .then(sembunyikanGuard)
                        .catch(function () {
                            tampilkanGuard();

                            if (guardButton) {
                                guardButton.focus();
                            }
                        });
                }

                function tandaiSelesai() {
                    if (submitted) {
                        return;
                    }

                    submitted = true;
                    sembunyikanGuard();

                    if (isFullscreen()) {
                        const exit = document.exitFullscreen || document.webkitExitFullscreen || document.msExitFullscreen;

                        if (typeof exit === 'function') {
                            try {
                                const result = exit.call(document);

                                if (result && typeof result.catch === 'function') {
                                    result.catch(function () {});
                                }
                            } catch (error) {
                                // Abaikan bila browser menolak keluar dari mode layar penuh.
                            }
                        }
                    }
                }

                function pad(value) {
                    return String(value).padStart(2, '0');
                }

                function submitForm() {
                    if (submitted) {
                        return;
                    }

                    tandaiSelesai();
                    form.submit();
                }

                function tick() {
                    const remaining = deadline.getTime() - Date.now();

                    if (remaining <= 0) {
                        display.textContent = '00:00';
                        submitForm();
                        return;
                    }

                    const totalSeconds = Math.floor(remaining / 1000);
                    const hours = Math.floor(totalSeconds / 3600);
                    const minutes = Math.floor((totalSeconds % 3600) / 60);
                    const seconds = totalSeconds % 60;

                    display.textContent = (hours > 0 ? pad(hours) + ':' : '') + pad(minutes) + ':' + pad(seconds);
                    display.style.color = remaining <= 300000 ? 'var(--danger-fg)' : 'var(--success-fg)';

                    setTimeout(tick, 1000);
                }

                window.confirmSubmit = function () {
                    const total = document.querySelectorAll('.exam-answer').length;
                    const answered = new Set(
                        Array.from(document.querySelectorAll('.exam-answer:checked')).map((input) => input.name)
                    ).size;
                    const unanswered = @json($questions->count()) - answered;

                    if (unanswered > 0) {
                        return confirm('Masih ada ' + unanswered + ' soal yang belum dijawab. Tetap kumpulkan?');
                    }

                    return confirm('Kumpulkan jawaban sekarang? Jawaban tidak dapat diubah.');
                };

                const saveUrl = @json(route('calon-siswa.exams.answers.save', $assignment));
                const saveStatus = document.getElementById('examSaveStatus');
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
                let saveQueue = Promise.resolve();

                function setSaveStatus(message, color) {
                    if (!saveStatus) {
                        return;
                    }

                    saveStatus.textContent = message;
                    saveStatus.style.color = color;
                }

                function saveAnswer(questionId, answer) {
                    setSaveStatus('Menyimpan jawaban...', 'var(--text-muted)');

                    saveQueue = saveQueue.then(function () {
                        return fetch(saveUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            body: JSON.stringify({
                                ppdb_question_id: Number(questionId),
                                jawaban: answer,
                            }),
                            keepalive: true,
                        });
                    }).then(function (response) {
                        if (!response.ok) {
                            throw new Error('Gagal menyimpan jawaban.');
                        }

                        setSaveStatus('Jawaban tersimpan otomatis.', 'var(--success-fg)');
                    }).catch(function () {
                        setSaveStatus('Gagal menyimpan jawaban. Periksa koneksi Anda.', 'var(--danger-fg)');
                    });
                }

                document.querySelectorAll('.exam-answer').forEach(function (input) {
                    input.addEventListener('change', function () {
                        saveAnswer(this.dataset.questionId, this.value);
                    });
                });

                form.addEventListener('submit', function () {
                    tandaiSelesai();
                });

                function sinkronkanFullscreen() {
                    if (submitted) {
                        sembunyikanGuard();

                        return;
                    }

                    if (isFullscreen()) {
                        sembunyikanGuard();

                        return;
                    }

                    tampilkanGuard();
                    requestFullscreen()
                        .then(sembunyikanGuard)
                        .catch(function () {
                            tampilkanGuard();
                        });
                }

                document.addEventListener('fullscreenchange', sinkronkanFullscreen);
                document.addEventListener('webkitfullscreenchange', sinkronkanFullscreen);

                function masukFullscreenDariGuard(event) {
                    if (event) {
                        event.preventDefault();
                        event.stopPropagation();
                    }

                    requestFullscreen()
                        .then(sembunyikanGuard)
                        .catch(function () {
                            tampilkanGuard();

                            if (guardButton) {
                                guardButton.focus();
                            }
                        });
                }

                if (guardButton) {
                    guardButton.addEventListener('click', masukFullscreenDariGuard);
                }

                if (guard) {
                    guard.addEventListener('click', function (event) {
                        if (event.target === guard) {
                            masukFullscreenDariGuard(event);
                        }
                    });

                    guard.addEventListener('keydown', function (event) {
                        if (event.key === 'Tab') {
                            event.preventDefault();
                        }
                    });
                }

                document.addEventListener('keydown', function (event) {
                    if (guardAktif && event.key === 'Escape') {
                        event.preventDefault();
                    }
                }, true);

                window.addEventListener('beforeunload', function (event) {
                    if (submitted) {
                        return;
                    }

                    event.preventDefault();
                    event.returnValue = '';
                });

                history.pushState({ examLocked: true }, '', window.location.href);
                window.addEventListener('popstate', function () {
                    if (submitted) {
                        return;
                    }

                    history.pushState({ examLocked: true }, '', window.location.href);
                    tampilkanGuard();
                });

                pastikanFullscreen();
                tick();
            })();

            (function () {
                const modal = document.getElementById('examImageModal');
                const viewport = document.getElementById('examImageModalViewport');
                const modalImg = document.getElementById('examImageModalImg');
                const zoomLevel = document.getElementById('examImageZoomLevel');
                const zoomInBtn = document.getElementById('examImageZoomIn');
                const zoomOutBtn = document.getElementById('examImageZoomOut');
                const resetBtn = document.getElementById('examImageZoomReset');
                const closeBtn = document.getElementById('examImageZoomClose');

                const MIN_SCALE = 0.5;
                const MAX_SCALE = 4;
                const STEP = 0.25;

                let scale = 1;
                let baseWidth = 0;
                let baseHeight = 0;

                function fitBaseSize() {
                    const maxWidth = viewport.clientWidth * 0.9;
                    const maxHeight = viewport.clientHeight * 0.75;

                    if (!modalImg.naturalWidth || !modalImg.naturalHeight) {
                        baseWidth = maxWidth;
                        baseHeight = maxHeight;
                        return;
                    }

                    const ratio = Math.min(
                        maxWidth / modalImg.naturalWidth,
                        maxHeight / modalImg.naturalHeight
                    );

                    baseWidth = Math.max(1, modalImg.naturalWidth * ratio);
                    baseHeight = Math.max(1, modalImg.naturalHeight * ratio);
                }

                function applyZoom() {
                    modalImg.style.width = (baseWidth * scale) + 'px';
                    modalImg.style.height = (baseHeight * scale) + 'px';
                    zoomLevel.textContent = Math.round(scale * 100) + '%';
                    zoomOutBtn.disabled = scale <= MIN_SCALE;
                    zoomInBtn.disabled = scale >= MAX_SCALE;
                }

                function setScale(nextScale) {
                    scale = Math.min(MAX_SCALE, Math.max(MIN_SCALE, nextScale));
                    applyZoom();
                }

                function openModal(url) {
                    scale = 1;
                    modal.classList.add('open');
                    modal.setAttribute('aria-hidden', 'false');
                    document.body.style.overflow = 'hidden';

                    modalImg.onload = function () {
                        fitBaseSize();
                        applyZoom();
                    };
                    modalImg.src = url;

                    if (modalImg.complete && modalImg.naturalWidth > 0) {
                        fitBaseSize();
                        applyZoom();
                    }
                }

                function closeModal() {
                    modal.classList.remove('open');
                    modal.setAttribute('aria-hidden', 'true');
                    document.body.style.overflow = '';
                    modalImg.src = '';
                }

                document.querySelectorAll('[data-exam-image-zoom]').forEach(function (trigger) {
                    trigger.addEventListener('click', function () {
                        openModal(trigger.dataset.imageUrl);
                    });
                });

                zoomInBtn.addEventListener('click', function () {
                    setScale(scale + STEP);
                });

                zoomOutBtn.addEventListener('click', function () {
                    setScale(scale - STEP);
                });

                resetBtn.addEventListener('click', function () {
                    scale = 1;
                    fitBaseSize();
                    applyZoom();
                });

                closeBtn.addEventListener('click', closeModal);

                modalImg.addEventListener('click', function () {
                    setScale(scale + STEP);
                });

                viewport.addEventListener('click', function (event) {
                    if (event.target === viewport) {
                        closeModal();
                    }
                });

                modal.addEventListener('click', function (event) {
                    if (event.target === modal) {
                        closeModal();
                    }
                });

                document.addEventListener('keydown', function (event) {
                    if (!modal.classList.contains('open')) {
                        return;
                    }

                    if (event.key === 'Escape') {
                        closeModal();
                    } else if (event.key === '+' || event.key === '=') {
                        setScale(scale + STEP);
                    } else if (event.key === '-') {
                        setScale(scale - STEP);
                    }
                });

                window.addEventListener('resize', function () {
                    if (modal.classList.contains('open') && modalImg.naturalWidth > 0) {
                        fitBaseSize();
                        applyZoom();
                    }
                });
            })();
        </script>
    @endpush
</x-app-layout>
