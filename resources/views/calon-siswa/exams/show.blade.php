<x-app-layout>
    <x-slot name="title">Detail Tes Akademik</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Detail Tes Akademik</h1>
            <p class="page-subtitle">Periksa jadwal dan ketentuan sebelum mengerjakan tes.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem; max-width:52rem;">
        <div>
            <a href="{{ route('calon-siswa.exams.index') }}" style="font-size:0.8125rem; font-weight:600; color:var(--color-primary-700); text-decoration:none;">&larr; Kembali ke daftar tes</a>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1.125rem; font-weight:800; color:var(--text-strong);">{{ $assignment->exam?->nama ?? 'Tes dihapus' }}</h2>
                    <p style="font-size:0.8125rem; color:var(--text-muted); margin-top:0.125rem;">{{ $assignment->exam?->mata_pelajaran ?: 'Tes Akademik' }}</p>
                </div>
                <span class="badge" style="background:var(--success-bg); color:var(--success-fg);">{{ $assignment->status_label }}</span>
            </div>
            <div class="card-body">
                @if($assignment->exam?->deskripsi)
                    <p style="font-size:0.875rem; line-height:1.7; color:var(--text-secondary);">{{ $assignment->exam->deskripsi }}</p>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4" style="margin-top:1.25rem;">
                    <div style="border:1px solid var(--border-default); border-radius:0.625rem; padding:0.875rem 1rem;">
                        <p style="font-size:0.75rem; font-weight:600; color:var(--text-muted);">Jadwal Mulai</p>
                        <p style="font-size:0.875rem; font-weight:700; color:var(--text-body); margin-top:0.2rem;">{{ $assignment->dijadwalkan_mulai?->translatedFormat('d F Y, H:i') }} WIB</p>
                    </div>
                    <div style="border:1px solid var(--border-default); border-radius:0.625rem; padding:0.875rem 1rem;">
                        <p style="font-size:0.75rem; font-weight:600; color:var(--text-muted);">Batas Jadwal</p>
                        <p style="font-size:0.875rem; font-weight:700; color:var(--text-body); margin-top:0.2rem;">{{ $assignment->dijadwalkan_selesai?->translatedFormat('d F Y, H:i') }} WIB</p>
                    </div>
                    <div style="border:1px solid var(--border-default); border-radius:0.625rem; padding:0.875rem 1rem;">
                        <p style="font-size:0.75rem; font-weight:600; color:var(--text-muted);">Durasi</p>
                        <p style="font-size:0.875rem; font-weight:700; color:var(--text-body); margin-top:0.2rem;">{{ $assignment->exam?->durasi_menit ?? 0 }} menit</p>
                    </div>
                </div>

                @if($assignment->exam?->instruksi)
                    <div class="alert alert-info" style="margin-top:1.25rem; display:block;">
                        <p style="font-weight:700; margin-bottom:0.25rem;">Instruksi Pengerjaan</p>
                        <p style="line-height:1.7;">{{ $assignment->exam->instruksi }}</p>
                    </div>
                @endif

                <div style="margin-top:1.25rem; font-size:0.8125rem; color:var(--text-muted);">
                    <p><strong>Jumlah Soal:</strong> {{ $assignment->exam?->questions->count() ?? 0 }} soal pilihan ganda</p>
                    <p style="margin-top:0.25rem;"><strong>Nilai Minimal:</strong> {{ $assignment->exam?->nilai_minimal ?? 0 }}</p>
                </div>

                @if($assignment->status === 'selesai')
                    <div style="margin-top:1.5rem; display:flex; gap:0.75rem; flex-wrap:wrap;">
                        <a href="{{ route('calon-siswa.exams.result', $assignment) }}" class="btn btn-primary">Lihat Hasil Tes</a>
                    </div>
                @elseif($alasan)
                    <div class="alert alert-warning" style="margin-top:1.5rem;">
                        <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        <span>{{ $alasan }}</span>
                    </div>
                @elseif($assignment->status === 'berlangsung')
                    <div class="alert alert-warning" style="margin-top:1.5rem;">
                        <span>Tes sedang berlangsung. Batas pengerjaan: {{ $assignment->deadline()->translatedFormat('d F Y, H:i') }} WIB.</span>
                    </div>
                    <div style="margin-top:1rem;">
                        <a href="{{ route('calon-siswa.exams.work', $assignment) }}" id="resumeExamLink" class="btn btn-primary">Lanjutkan Mengerjakan</a>
                    </div>
                @else
                    <div class="alert alert-info" style="margin-top:1.5rem;">
                        <span>Tes dapat dimulai sekarang. Waktu pengerjaan akan dihitung sejak Anda menekan tombol mulai dan tidak dapat dijeda. Halaman tes akan terkunci dalam mode layar penuh sampai jawaban dikumpulkan.</span>
                    </div>
                    <form id="startExamForm" method="POST" action="{{ route('calon-siswa.exams.start', $assignment) }}" style="margin-top:1rem;">
                        @csrf
                        <button type="submit" class="btn btn-primary">
                            <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Mulai Mengerjakan Tes
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            (function () {
                const form = document.getElementById('startExamForm');
                const resumeLink = document.getElementById('resumeExamLink');
                const root = document.documentElement;

                function requestFullscreen() {
                    const request = root.requestFullscreen || root.webkitRequestFullscreen || root.msRequestFullscreen;

                    if (typeof request !== 'function') {
                        return Promise.resolve();
                    }

                    try {
                        const result = request.call(root, { navigationUI: 'hide' });

                        return result && typeof result.then === 'function' ? result : Promise.resolve();
                    } catch (error) {
                        return Promise.reject(error);
                    }
                }

                if (resumeLink) {
                    resumeLink.addEventListener('click', function () {
                        requestFullscreen().catch(function () {});
                    });
                }

                if (!form) {
                    return;
                }

                form.addEventListener('submit', function (event) {
                    if (form.dataset.submitting === '1') {
                        return;
                    }

                    event.preventDefault();

                    if (!confirm('Mulai mengerjakan tes sekarang? Waktu akan berjalan setelah tombol ditekan.')) {
                        return;
                    }

                    form.dataset.submitting = '1';

                    requestFullscreen()
                        .catch(function () {})
                        .then(function () {
                            form.submit();
                        });
                });
            })();
        </script>
    @endpush
</x-app-layout>
