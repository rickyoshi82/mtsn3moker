<x-app-layout>
    <x-slot name="title">Tambah Kelas</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Tambah Kelas</h1>
            <p class="page-subtitle">Buat rombongan belajar baru pada tahun ajaran.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="max-width:42rem;">
        @include('admin.classrooms._form', [
            'classroom' => null,
            'academicYears' => $academicYears,
            'gurus' => $gurus,
        ])
    </div>
</x-app-layout>
