<x-app-layout>
    <x-slot name="title">Tambah Berita</x-slot>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Tambah Berita</h1>
            <p class="page-subtitle">Tambahkan berita kegiatan madrasah untuk portal berita.</p>
        </div>
    </x-slot>

    <div class="fade-in" style="max-width:48rem;">
        @if($errors->any())
            <div class="alert alert-error" style="margin-bottom:1rem;">
                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        @include('admin.berita._form')
    </div>
</x-app-layout>
