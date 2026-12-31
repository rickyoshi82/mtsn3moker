<x-app-layout>
    <x-slot name="title">Edit Pegawai</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Edit Pegawai</h1>
            <p class="page-subtitle">Perbarui data {{ $employee->nama_gelar }}.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="max-width:64rem;">
        @include('admin.employees._form', [
            'employee' => $employee,
            'statusKepegawaian' => $statusKepegawaian,
        ])
    </div>
</x-app-layout>
