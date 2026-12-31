<x-app-layout>
    <x-slot name="title">Tambah Siswa</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Tambah Siswa</h1>
            <p class="page-subtitle">Lengkapi identitas siswa dan akun login-nya.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="max-width:64rem;">
        @include('admin.students._form', [
            'student' => null,
            'classrooms' => $classrooms,
        ])
    </div>
</x-app-layout>
