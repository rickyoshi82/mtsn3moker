<?php

$allRoles = ['kepala_madrasah', 'guru', 'tendik', 'siswa', 'calon_siswa'];

$groups = [
    'Pengguna' => [
        'users.manage' => [
            'label' => 'Manajemen Pengguna',
            'description' => 'Kelola akun, role, dan status aktif pengguna sistem.',
            'roles' => $allRoles,
        ],
        'access.manage' => [
            'label' => 'Hak Akses',
            'description' => 'Atur pembatasan hak akses fitur untuk setiap role pengguna.',
            'roles' => [],
        ],
    ],
    'Administrasi' => [
        'students.manage' => [
            'label' => 'Data Siswa',
            'description' => 'Kelola data induk dan profil siswa madrasah.',
            'roles' => $allRoles,
        ],
        'employees.manage' => [
            'label' => 'Guru & Tendik',
            'description' => 'Kelola data pegawai, akun guru, dan tenaga kependidikan.',
            'roles' => $allRoles,
        ],
        'academic.manage' => [
            'label' => 'Tahun Ajaran & Semester',
            'description' => 'Kelola periode tahun ajaran dan semester aktif.',
            'roles' => $allRoles,
        ],
        'classrooms.manage' => [
            'label' => 'Kelas & Rombel',
            'description' => 'Kelola rombongan belajar, tingkat, dan wali kelas.',
            'roles' => $allRoles,
        ],
        'enrollments.manage' => [
            'label' => 'Penempatan Siswa',
            'description' => 'Tempatkan siswa ke rombongan belajar pada tahun ajaran.',
            'roles' => $allRoles,
        ],
    ],
    'PPDB' => [
        'ppdb.manage' => [
            'label' => 'Kelola PPDB',
            'description' => 'Verifikasi pendaftar, kelola tes, jadwal, hasil, dan kelulusan PPDB.',
            'roles' => ['guru'],
        ],
        'ppdb.committees.manage' => [
            'label' => 'Panitia PPDB',
            'description' => 'Tunjuk dan cabut guru sebagai panitia PPDB.',
            'roles' => $allRoles,
        ],
    ],
    'Pengaturan' => [
        'landing.manage' => [
            'label' => 'Halaman Beranda',
            'description' => 'Kelola konten halaman beranda publik dan berita.',
            'roles' => $allRoles,
        ],
    ],
    'Portal Calon Siswa' => [
        'calon-siswa.registration' => [
            'label' => 'Pendaftaran & Perbaikan Data',
            'description' => 'Akses calon siswa untuk melihat dan memperbaiki data pendaftaran.',
            'roles' => ['calon_siswa'],
        ],
        'calon-siswa.exams' => [
            'label' => 'Tes Akademik',
            'description' => 'Akses calon siswa untuk mengerjakan tes akademik PPDB.',
            'roles' => ['calon_siswa'],
        ],
        'calon-siswa.daftar-ulang' => [
            'label' => 'Daftar Ulang',
            'description' => 'Akses calon siswa untuk mengisi dan mengirim data daftar ulang.',
            'roles' => ['calon_siswa'],
        ],
    ],
];

$allKeys = [];
foreach ($groups as $permissions) {
    $allKeys = array_merge($allKeys, array_keys($permissions));
}

return [
    'groups' => $groups,

    /*
    |--------------------------------------------------------------------------
    | Hak akses default per role
    |--------------------------------------------------------------------------
    | Dipakai saat role belum memiliki konfigurasi tersimpan di tabel
    | role_permissions. Admin selalu memiliki akses penuh ke semua fitur.
    */
    'defaults' => [
        'admin' => $allKeys,
        'kepala_madrasah' => [],
        'guru' => [
            'ppdb.manage',
        ],
        'tendik' => [],
        'siswa' => [],
        'calon_siswa' => [
            'calon-siswa.registration',
            'calon-siswa.exams',
            'calon-siswa.daftar-ulang',
        ],
    ],
];
