<x-app-layout>
    <x-slot name="title">Tambah Pegawai</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Tambah Pegawai</h1>
            <p class="page-subtitle">Lengkapi identitas guru/tendik dan akun login-nya.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="max-width:64rem;">
        @include('admin.employees._form', [
            'employee' => null,
            'statusKepegawaian' => $statusKepegawaian,
        ])
    </div>
</x-app-layout>
