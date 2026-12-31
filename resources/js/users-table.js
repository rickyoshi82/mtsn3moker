import DataTable from 'datatables.net';

document.addEventListener('DOMContentLoaded', () => {
    const table = document.getElementById('users-table');

    if (!table) {
        return;
    }

    const filterForm = document.getElementById('users-filter-form');
    const roleFilter = document.getElementById('role');
    const statusFilter = document.getElementById('status');

    const dataTable = new DataTable(table, {
        processing: true,
        serverSide: true,
        autoWidth: false,
        pageLength: 10,
        lengthMenu: [10, 25, 50, 100],
        order: [[0, 'asc']],
        ajax: {
            url: table.dataset.url,
            data: (params) => {
                params.role = roleFilter?.value ?? '';
                params.status = statusFilter?.value ?? '';
            },
        },
        columns: [
            { data: 'name', name: 'name' },
            { data: 'role_label', orderable: false, searchable: false },
            { data: 'status_label', orderable: false, searchable: false },
            { data: 'created_at', name: 'created_at' },
            { data: 'actions', orderable: false, searchable: false, className: 'dt-col-aksi' },
        ],
        layout: {
            topStart: 'pageLength',
            topEnd: 'search',
            bottomStart: 'info',
            bottomEnd: 'paging',
        },
        language: {
            processing: 'Memuat data…',
            search: 'Cari:',
            searchPlaceholder: 'Nama atau email',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ pengguna',
            infoEmpty: 'Tidak ada pengguna',
            infoFiltered: '(difilter dari _MAX_ pengguna)',
            zeroRecords: 'Tidak ada pengguna yang sesuai.',
            emptyTable: 'Belum ada data pengguna. Klik Tambah Pengguna untuk membuat akun baru.',
            paginate: {
                first: 'Awal',
                last: 'Akhir',
                next: 'Berikutnya',
                previous: 'Sebelumnya',
            },
        },
    });

    filterForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        dataTable.ajax.reload();
    });

    document.getElementById('users-filter-reset')?.addEventListener('click', () => {
        roleFilter.value = '';
        statusFilter.value = '';
        dataTable.search('').ajax.reload();
    });
});
