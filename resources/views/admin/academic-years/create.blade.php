<x-app-layout>
    <x-slot name="title">Tambah Tahun Ajaran</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Tambah Tahun Ajaran</h1>
            <p class="page-subtitle">Tentukan periode tahun ajaran baru.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="max-width:42rem;">
        @include('admin.academic-years._form', [
            'academicYear' => null,
        ])
    </div>
</x-app-layout>
