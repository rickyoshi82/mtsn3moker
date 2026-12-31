<x-app-layout>
    <x-slot name="title">Tambah Pengguna</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Tambah Pengguna</h1>
            <p class="page-subtitle">Buat akun baru dan tentukan role aksesnya.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="max-width:48rem;">
        @include('admin.users._form', [
            'user' => null,
            'roles' => $roles,
        ])
    </div>
</x-app-layout>
