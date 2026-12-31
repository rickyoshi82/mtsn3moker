<x-app-layout>
    <x-slot name="title">Kelola Paket Tes</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Kelola Paket Tes</h1>
            <p class="page-subtitle">{{ $exam->nama }} — susun soal dan terbitkan paket tes.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="display:flex; flex-direction:column; gap:1rem;">

        <div style="display:flex; justify-content:space-between; align-items:center; gap:0.75rem; flex-wrap:wrap;">
            <a href="{{ route('ppdb.manage.exams.index') }}" style="font-size:0.8125rem; font-weight:600; color:var(--color-primary-700); text-decoration:none;">&larr; Kembali ke daftar paket tes</a>
            <div style="display:flex; align-items:center; gap:0.5rem;">
                @php
                    $statusStyle = match($exam->status) {
                        'terbit' => 'background:var(--success-bg); color:var(--success-fg);',
                        'ditutup' => 'background:var(--danger-bg); color:var(--danger-fg);',
                        default => 'background:var(--surface-muted); color:var(--text-muted);',
                    };
                @endphp
                <span class="badge" style="{{ $statusStyle }}">{{ $exam->status_label }}</span>

                @if($exam->status === 'terbit')
                    <form method="POST" action="{{ route('ppdb.manage.exams.close', $exam) }}" onsubmit="return confirm('Tutup paket tes ini?');">
                        @csrf
                        <button type="submit" class="btn btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Tutup Tes</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('ppdb.manage.exams.publish', $exam) }}" onsubmit="return confirm('Terbitkan paket tes ini? Jadwal dapat ditambahkan setelahnya.');">
                        @csrf
                        <button type="submit" class="btn btn-primary" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Terbitkan Tes</button>
                    </form>
                @endif
            </div>
        </div>

        @include('ppdb.manage.exams._form')

        <div class="card">
            <div class="card-header">
                <div>
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Soal Pilihan Ganda</h2>
                    <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.125rem;">{{ $exam->questions->count() }} soal • total skor {{ $exam->questions->sum('skor') }} • {{ $jumlahJadwal }} jadwal tes</p>
                </div>
            </div>
            <div class="card-body" style="display:flex; flex-direction:column; gap:0.75rem;">

                @forelse($exam->questions as $index => $question)
                    <details style="border:1px solid var(--border-default); border-radius:0.625rem; padding:0.875rem 1rem; background:var(--surface-card);">
                        <summary style="cursor:pointer; display:flex; justify-content:space-between; gap:0.75rem; align-items:flex-start;">
                            <span style="font-size:0.875rem; font-weight:600; color:var(--text-body);">
                                {{ $index + 1 }}. {{ \Illuminate\Support\Str::limit($question->pertanyaan, 110) }}
                            </span>
                            <span class="badge" style="background:var(--surface-muted); color:var(--text-muted); flex-shrink:0;">Kunci {{ $question->jawaban_benar }} • {{ $question->skor }} poin</span>
                        </summary>

                        <form method="POST" action="{{ route('ppdb.manage.questions.update', $question) }}" enctype="multipart/form-data" style="margin-top:0.875rem; display:flex; flex-direction:column; gap:0.75rem;">
                            @csrf
                            @method('patch')
                            <div>
                                <label for="q-{{ $question->id }}-gambar" class="form-label" style="font-size:0.8125rem; margin-bottom:0.25rem;">Gambar</label>
                                <input id="q-{{ $question->id }}-gambar" name="gambar" type="file" accept="image/*" style="font-size:0.75rem; padding:0.35rem;" onchange="previewEditImage(event, {{ $question->id }})">
                                @if($question->gambar_url)
                                    <img src="{{ $question->gambar_url }}" alt="Gambar soal" style="width:160px; height:240px; object-fit:cover; border-radius:0.375rem; border:1px solid var(--border-default); margin-top:0.5rem; display:block;">
                                @endif
                                <div id="edit-preview-container-{{ $question->id }}" style="display:none; margin-top:0.5rem;">
                                    <img id="edit-preview-image-{{ $question->id }}" src="" alt="Preview" style="width:160px; height:240px; object-fit:cover; border-radius:0.375rem; border:1px solid var(--border-default);">
                                </div>
                            </div>
                            <div>
                                <label for="q-{{ $question->id }}-pertanyaan" class="form-label">Pertanyaan</label>
                                <textarea id="q-{{ $question->id }}-pertanyaan" name="pertanyaan" rows="3" class="form-input" required>{{ $question->pertanyaan }}</textarea>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @foreach($question->pilihan as $kode => $teks)
                                    <div>
                                        <label for="q-{{ $question->id }}-{{ $kode }}" class="form-label">Pilihan {{ $kode }}</label>
                                        <input id="q-{{ $question->id }}-{{ $kode }}" name="pilihan[{{ $kode }}]" type="text" class="form-input" value="{{ $teks }}" required>
                                    </div>
                                @endforeach
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <div>
                                    <label for="q-{{ $question->id }}-kunci" class="form-label">Jawaban Benar</label>
                                    <select id="q-{{ $question->id }}-kunci" name="jawaban_benar" class="form-input" required>
                                        @foreach(['A', 'B', 'C', 'D'] as $kode)
                                            <option value="{{ $kode }}" @selected($question->jawaban_benar === $kode)>{{ $kode }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="q-{{ $question->id }}-skor" class="form-label">Skor</label>
                                    <input id="q-{{ $question->id }}-skor" name="skor" type="number" min="1" max="100" class="form-input" value="{{ $question->skor }}" required>
                                </div>
                                <div>
                                    <label for="q-{{ $question->id }}-urutan" class="form-label">Urutan</label>
                                    <input id="q-{{ $question->id }}-urutan" name="urutan" type="number" min="0" max="1000" class="form-input" value="{{ $question->urutan }}">
                                </div>
                            </div>
                            <div style="display:flex; justify-content:flex-end; gap:0.5rem;">
                                <button type="submit" class="btn btn-primary" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">Simpan Soal</button>
                            </div>
                        </form>

                        <form method="POST" action="{{ route('ppdb.manage.questions.destroy', $question) }}" style="margin-top:0.5rem; text-align:right;" onsubmit="return confirm('Hapus soal ini?');">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-danger" style="padding:0.35rem 0.75rem; font-size:0.8125rem;">Hapus Soal</button>
                        </form>
                    </details>
                @empty
                    <div class="alert alert-info"><span>Belum ada soal. Tambahkan soal pertama pada formulir di bawah.</span></div>
                @endforelse

                <details style="border:1px dashed var(--success-border); border-radius:0.625rem; padding:0.875rem 1rem; background:var(--surface-card);" @if($exam->questions->isEmpty()) open @endif>
                    <summary style="cursor:pointer; font-size:0.875rem; font-weight:700; color:var(--success-fg);">+ Tambah Soal Baru</summary>

                    <form method="POST" action="{{ route('ppdb.manage.questions.store', $exam) }}" enctype="multipart/form-data" style="margin-top:0.875rem; display:flex; flex-direction:column; gap:0.75rem;">
                        @csrf
                        <div>
                            <label for="new-gambar" class="form-label" style="font-size:0.8125rem; margin-bottom:0.25rem;">Gambar</label>
                            <input id="new-gambar" name="gambar" type="file" accept="image/*" style="font-size:0.75rem; padding:0.35rem;" onchange="previewNewImage(event)">
                            @error('gambar')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            <div id="new-preview-container" style="display:none; margin-top:0.5rem;">
                                <img id="new-preview-image" src="" alt="Preview" style="width:160px; height:240px; object-fit:cover; border-radius:0.375rem; border:1px solid var(--border-default);">
                            </div>
                        </div>
                        <div>
                            <label for="new-pertanyaan" class="form-label">Pertanyaan <span style="color:red;">*</span></label>
                            <textarea id="new-pertanyaan" name="pertanyaan" rows="3" class="form-input" required>{{ old('pertanyaan') }}</textarea>
                            @error('pertanyaan')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach(['A', 'B', 'C', 'D'] as $kode)
                                <div>
                                    <label for="new-{{ $kode }}" class="form-label">Pilihan {{ $kode }} <span style="color:red;">*</span></label>
                                    <input id="new-{{ $kode }}" name="pilihan[{{ $kode }}]" type="text" class="form-input" value="{{ old('pilihan.'.$kode) }}" required>
                                    @error('pilihan.'.$kode)<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                                </div>
                            @endforeach
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div>
                                <label for="new-jawaban" class="form-label">Jawaban Benar <span style="color:red;">*</span></label>
                                <select id="new-jawaban" name="jawaban_benar" class="form-input" required>
                                    @foreach(['A', 'B', 'C', 'D'] as $kode)
                                        <option value="{{ $kode }}" @selected(old('jawaban_benar', 'A') === $kode)>{{ $kode }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="new-skor" class="form-label">Skor <span style="color:red;">*</span></label>
                                <input id="new-skor" name="skor" type="number" min="1" max="100" class="form-input" value="{{ old('skor', 1) }}" required>
                            </div>
                            <div>
                                <label for="new-urutan" class="form-label">Urutan</label>
                                <input id="new-urutan" name="urutan" type="number" min="0" max="1000" class="form-input" value="{{ old('urutan', $exam->questions->max('urutan') + 1) }}">
                            </div>
                        </div>
                        <div style="display:flex; justify-content:flex-end;">
                            <button type="submit" class="btn btn-primary" style="padding:0.4rem 0.85rem; font-size:0.8125rem;">Tambah Soal</button>
                        </div>
                    </form>
                </details>
            </div>
        </div>
    </div>

    <script>
        function previewNewImage(event) {
            const file = event.target.files[0];
            const container = document.getElementById('new-preview-container');
            const preview = document.getElementById('new-preview-image');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    container.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                container.style.display = 'none';
            }
        }

        function previewEditImage(event, questionId) {
            const file = event.target.files[0];
            const container = document.getElementById('edit-preview-container-' + questionId);
            const preview = document.getElementById('edit-preview-image-' + questionId);
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    container.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                container.style.display = 'none';
            }
        }
    </script>
</x-app-layout>
