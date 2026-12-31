<x-app-layout>
    <x-slot name="title">Edit Kelas</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Edit Kelas</h1>
            <p class="page-subtitle">Perbarui data kelas {{ $classroom->nama }}.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="max-width:42rem;">
        @include('admin.classrooms._form', [
            'classroom' => $classroom,
            'academicYears' => $academicYears,
            'gurus' => $gurus,
        ])
    </div>
</x-app-layout>
