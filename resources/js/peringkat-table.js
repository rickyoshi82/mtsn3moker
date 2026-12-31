import DataTable from 'datatables.net';

document.addEventListener('DOMContentLoaded', () => {
    const table = document.getElementById('peringkat-table');

    if (!table) {
        return;
    }

    new DataTable(table, {
        processing: true,
        serverSide: true,
        autoWidth: false,
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100],
        order: [[0, 'asc']],
        ajax: {
            url: table.dataset.url,
        },
        columns: [
            { data: 'peringkat', name: 'peringkat' },
            { data: 'nama_lengkap', name: 'nama_lengkap' },
            { data: 'asal_sekolah', name: 'asal_sekolah' },
            { data: 'jumlah_tes', name: 'jumlah_tes' },
            { data: 'total_nilai', name: 'total_nilai' },
            { data: 'status_kelulusan', name: 'status_kelulusan', orderable: false },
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
            searchPlaceholder: 'Nama atau nomor pendaftaran',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ peserta',
            infoEmpty: 'Tidak ada peserta',
            infoFiltered: '(difilter dari _MAX_ peserta)',
            zeroRecords: 'Tidak ada peserta yang sesuai.',
            emptyTable: 'Belum ada nilai tes yang masuk.',
            paginate: {
                first: 'Awal',
                last: 'Akhir',
                next: 'Berikutnya',
                previous: 'Sebelumnya',
            },
        },
    });
});
