<x-app-layout>
    <x-slot name="title">Edit Siswa</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Edit Siswa</h1>
            <p class="page-subtitle">Perbarui data {{ $student->nama_lengkap }} ({{ $student->nis }}).</p>
        </div>
    </x-slot>

    <div class="fade-in" style="max-width:64rem;">
        @include('admin.students._form', [
            'student' => $student,
        ])
    </div>
</x-app-layout>
