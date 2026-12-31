<x-app-layout>
    <x-slot name="title">Edit Pengguna</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Edit Pengguna</h1>
            <p class="page-subtitle">Perbarui data akun {{ $user->name }}.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="max-width:48rem;">
        @include('admin.users._form', [
            'user' => $user,
            'roles' => $roles,
        ])
    </div>
</x-app-layout>
