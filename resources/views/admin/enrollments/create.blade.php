<x-app-layout>
    <x-slot name="title">Tempatkan Siswa</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Tempatkan Siswa</h1>
            <p class="page-subtitle">Pilih siswa, tahun ajaran, dan kelas tujuan.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="max-width:42rem; display:flex; flex-direction:column; gap:1rem;">

        <div class="alert alert-info">
            <svg style="width:1.125rem;height:1.125rem;flex-shrink:0;margin-top:0.0625rem;" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
            <span>Satu siswa hanya dapat menempati satu kelas per tahun ajaran. Kapasitas kelas juga tidak boleh terlampaui.</span>
        </div>

        <form method="POST" action="{{ route('admin.enrollments.store') }}">
            @csrf

            <div class="card">
                <div class="card-header">
                    <h2 style="font-size:1rem; font-weight:700; color:var(--text-strong);">Data Penempatan</h2>
                </div>
                <div class="card-body">
                    <div style="display:flex; flex-direction:column; gap:1rem;">
                        <div>
                            <label for="student_id" class="form-label">Siswa <span style="color:red;">*</span></label>
                            <select id="student_id" name="student_id" class="form-input" required>
                                <option value="">— Pilih Siswa Aktif —</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}" @selected((string) old('student_id') === (string) $student->id)>
                                        {{ $student->nis }} — {{ $student->nama_lengkap }}
                                    </option>
                                @endforeach
                            </select>
                            @error('student_id')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            @if($students->isEmpty())
                                <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">Belum ada siswa aktif.</p>
                            @endif
                        </div>

                        <div>
                            <label for="academic_year_id" class="form-label">Tahun Ajaran <span style="color:red;">*</span></label>
                            <select id="academic_year_id" name="academic_year_id" class="form-input" required>
                                <option value="">— Pilih Tahun Ajaran —</option>
                                @foreach($academicYears as $year)
                                    <option value="{{ $year->id }}" @selected((string) old('academic_year_id') === (string) $year->id)>
                                        {{ $year->nama }}{{ $year->is_active ? ' (Aktif)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('academic_year_id')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="classroom_id" class="form-label">Kelas <span style="color:red;">*</span></label>
                            <select id="classroom_id" name="classroom_id" class="form-input" required>
                                <option value="">— Pilih Kelas —</option>
                                @foreach($classrooms as $classroom)
                                    <option value="{{ $classroom->id }}"
                                            data-year="{{ $classroom->academic_year_id }}"
                                            @selected((string) old('classroom_id') === (string) $classroom->id)>
                                        {{ $classroom->academicYear?->nama }} — {{ $classroom->nama }}
                                        ({{ $classroom->active_enrollments_count }}/{{ $classroom->kapasitas }})
                                    </option>
                                @endforeach
                            </select>
                            @error('classroom_id')<p style="font-size:0.75rem; color:var(--danger-fg); margin-top:0.25rem;">{{ $message }}</p>@enderror
                            @if($classrooms->isEmpty())
                                <p style="font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem;">Belum ada kelas aktif. Tambahkan kelas terlebih dahulu.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:0.75rem; margin-top:1rem;">
                <a href="{{ route('admin.enrollments.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Simpan Penempatan
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const yearSelect = document.getElementById('academic_year_id');
            const classSelect = document.getElementById('classroom_id');

            if (!yearSelect || !classSelect) {
                return;
            }

            const filterClasses = () => {
                const selectedYear = yearSelect.value;

                Array.from(classSelect.options).forEach((option) => {
                    if (!option.value) {
                        return;
                    }

                    const matches = !selectedYear || option.dataset.year === selectedYear;
                    option.hidden = !matches;
                    option.disabled = !matches;

                    if (!matches && option.selected) {
                        classSelect.value = '';
                    }
                });
            };

            yearSelect.addEventListener('change', filterClasses);
            filterClasses();
        });
    </script>
</x-app-layout>
