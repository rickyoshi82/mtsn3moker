<x-app-layout>
    <x-slot name="title">Buat Paket Tes</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Buat Paket Tes</h1>
            <p class="page-subtitle">Tentukan informasi dasar paket tes. Soal dapat ditambahkan setelah paket dibuat.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="max-width:48rem;">
        @include('ppdb.manage.exams._form')
    </div>
</x-app-layout>
