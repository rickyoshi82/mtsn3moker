@php
    $menu = [
        [
            'label' => 'Pendaftar',
            'route' => 'ppdb.manage.registrations.index',
            'aktif' => 'ppdb.manage.registrations.*',
        ],
        [
            'label' => 'Paket Tes',
            'route' => 'ppdb.manage.exams.index',
            'aktif' => 'ppdb.manage.exams.*',
        ],
        [
            'label' => 'Jadwal Tes',
            'route' => 'ppdb.manage.assignments.index',
            'aktif' => 'ppdb.manage.assignments.*',
        ],
        [
            'label' => 'Hasil Tes',
            'route' => 'ppdb.manage.results.index',
            'aktif' => 'ppdb.manage.results.*',
        ],
        [
            'label' => 'Verifikasi Kelulusan',
            'route' => 'ppdb.manage.graduation-verifications.index',
            'aktif' => 'ppdb.manage.graduation-verifications.*',
        ],
    ];
@endphp

<nav class="card" aria-label="Menu Kelola PPDB" style="padding:0.35rem;">
    <div x-data="{ showModal: false }" class="flex gap-1 flex-wrap justify-between items-center">
        <div class="flex gap-1 flex-wrap">
            @foreach($menu as $item)
                @php($aktif = request()->routeIs($item['aktif']))
                <a href="{{ route($item['route']) }}"
                   class="btn {{ $aktif ? 'btn-primary' : 'btn-secondary !bg-transparent !border-transparent !shadow-none' }} px-4 py-2 text-xs"
                   @if($aktif) aria-current="page" @endif>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    @if(auth()->user()?->isAdmin())
    <div x-data="{ 
        showModalReset: false, 
        showModalPassword: false, 
        password: '', 
        passwordError: '',
        async submitResetPassword() {
            this.passwordError = '';
            if (!this.password.trim()) {
                this.passwordError = 'Password wajib diisi';
                return;
            }
            try {
                const response = await fetch('{{ route('ppdb.manage.reset') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ password: this.password })
                });
                
                if (!response.ok) {
                    const data = await response.json();
                    throw new Error(data.message || 'Password salah atau terjadi kesalahan');
                }
                
                this.showModalPassword = false;
                await Swal.fire({
                    title: 'Reset Berhasil',
                    text: 'Semua data PPDB telah direset. Data calon siswa yang sudah menjadi siswa tetap dipertahankan.',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    width: '20rem',
                    padding: '1.25rem',
                    customClass: {
                        popup: 'rounded-xl',
                        title: 'text-sm font-semibold m-0!',
                        htmlContainer: 'text-xs leading-relaxed mt-1.5',
                        confirmButton: 'w-auto! flex-none rounded-md px-3 py-1.5 text-xs font-semibold m-0!',
                    },
                });
                window.location.reload();
            } catch (error) {
                this.passwordError = error.message || 'Password salah atau terjadi kesalahan';
            }
        }
    }">
        <button type="button" @click="showModalReset = true" class="btn btn-danger px-4 py-2 text-xs">
            Reset PPDB
        </button>

        <!-- Modal Konfirmasi Reset -->
        <template x-teleport="body">
            <div x-show="showModalReset" 
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 x-cloak>
                <div @click.away="showModalReset = false" 
                     class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-md w-full overflow-hidden"
                     x-transition:enter="transition ease-out duration-300 transform"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-200 transform"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95">
                    <div class="p-6">
                        <div class="flex items-center gap-4 text-red-600 dark:text-red-400 mb-4">
                            <div class="p-3 bg-red-100 dark:bg-red-900/30 rounded-full">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold">Konfirmasi Reset</h3>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed mb-6">
                            Tindakan ini akan menghapus <strong>seluruh data pendaftar, paket tes, jadwal, dan hasil tes</strong>. Data calon siswa yang telah divalidasi menjadi siswa aktif tetap aman.
                        </p>
                        <div class="flex flex-col sm:flex-row justify-end gap-3">
                            <button type="button" @click="showModalReset = false" class="btn btn-secondary order-2 sm:order-1">
                                Batal
                            </button>
                            <button type="button" @click="showModalReset = false; showModalPassword = true; password = ''; passwordError = ''" class="btn btn-danger order-1 sm:order-2">
                                Ya, Lanjutkan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <!-- Modal Password Verification -->
        <template x-teleport="body">
            <div x-show="showModalPassword" 
                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-gray-900/50 backdrop-blur-sm"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 x-cloak>
                <div @click.away="showModalPassword = false" 
                     class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-md w-full overflow-hidden"
                     x-transition:enter="transition ease-out duration-300 transform"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-200 transform"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95">
                    <div class="p-6">
                        <div class="flex items-center gap-4 text-blue-600 dark:text-blue-400 mb-4">
                            <div class="p-3 bg-blue-100 dark:bg-blue-900/30 rounded-full">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold">Verifikasi Password</h3>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed mb-4">
                            Masukkan password akun admin Anda untuk mengonfirmasi reset data PPDB.
                        </p>
                        <form @submit.prevent="submitResetPassword()">
                            <div class="mb-4">
                                <label for="admin-password" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                                    Password Admin
                                </label>
                                <input 
                                    type="password" 
                                    id="admin-password"
                                    x-model="password"
                                    autocomplete="current-password"
                                    placeholder="Masukkan password akun Anda"
                                    class="form-input w-full"
                                    :class="{ 'border-red-500': passwordError }"
                                />
                                <p x-show="passwordError" x-text="passwordError" class="text-sm text-red-600 dark:text-red-400 mt-1"></p>
                            </div>
                            <div class="flex flex-col sm:flex-row justify-end gap-3">
                                <button type="button" @click="showModalPassword = false" class="btn btn-secondary order-2 sm:order-1">
                                    Batal
                                </button>
                                <button type="submit" class="btn btn-danger order-1 sm:order-2">
                                    Konfirmasi Reset
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </template>
    </div>
    @endif
    </div>
</nav>
