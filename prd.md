# Product Requirements Document (PRD)

## Aplikasi Manajemen Madrasah --- Laravel 13

-   **Versi dokumen:** 1.0
-   **Status:** Draft untuk validasi kebutuhan
-   **Tanggal:** 17 Oktober 2026
-   **Bahasa:** Indonesia

------------------------------------------------------------------------

## 1. Ringkasan Produk

Aplikasi Manajemen Madrasah adalah aplikasi web untuk mengelola
administrasi madrasah, data siswa, guru dan tenaga kependidikan
(tendik), informasi akademik dasar, tagihan SPP, pembayaran melalui
Midtrans, serta rekap keuangan. Sistem menyediakan antarmuka dan hak
akses sesuai peran pengguna.

Aplikasi dirancang menggunakan Laravel 13, PHP sesuai persyaratan
Laravel 13, Blade, Tailwind CSS, JavaScript seperlunya, Yajra datatables dan MySQL.
Frontend menggunakan Blade tanpa Livewire. Integrasi pembayaran
menggunakan Midtrans Snap atau metode integrasi resmi yang sesuai
kebutuhan implementasi.

### 1.1 Tujuan Produk

1.  Memusatkan data administrasi madrasah dalam satu sistem.
2.  Mengurangi pencatatan SPP secara manual dan kesalahan rekonsiliasi.
3.  Mengotomatisasi pembuatan tagihan SPP bulanan.
4.  Memberikan akses informasi pembayaran kepada siswa.
5.  Menyediakan laporan pemasukan, pengeluaran, saldo, dan tunggakan
    yang dapat ditelusuri.
6.  Membantu kepala madrasah memantau kondisi administrasi dan keuangan.
7.  Menyediakan jejak audit atas tindakan penting pengguna.

### 1.2 Asumsi Awal

-   Rilis pertama berfokus pada satu madrasah. Desain dapat disiapkan
    agar dapat dikembangkan menjadi multi-madrasah.
-   Pengguna utama adalah admin, kepala madrasah, guru, tendik, dan
    siswa.
-   Pembayaran SPP dapat dilakukan melalui Midtrans dan, jika
    diaktifkan, dicatat secara manual oleh petugas berwenang.
-   Orang tua/wali belum menjadi role login tersendiri pada MVP;
    kebutuhan portal wali perlu divalidasi.
-   Modul akademik lengkap seperti nilai, rapor, jadwal, absensi, dan
    PPDB tidak wajib untuk MVP kecuali diprioritaskan setelah validasi.
-   Ketentuan pajak, akuntansi, integrasi bank, dan kebijakan pencairan
    mengikuti kebutuhan lembaga dan perlu ditetapkan bersama pengelola.

------------------------------------------------------------------------

## 2. Ruang Lingkup

### 2.1 Termasuk dalam MVP

-   Autentikasi dan pengelolaan akun.
-   Role dan permission.
-   Dashboard berbeda sesuai role.
-   Profil madrasah dan pengaturan dasar.
-   Tahun ajaran, semester, kelas, dan penempatan siswa.
-   Data siswa, guru, dan tendik.
-   Pengaturan tarif SPP.
-   Pembuatan tagihan bulanan.
-   Pembayaran online melalui QRIS madrasah.
-   Pencatatan pembayaran manual oleh petugas berwenang, bila
    diaktifkan.
-   Webhook pembayaran dan rekonsiliasi status transaksi.
-   Bukti pembayaran/kwitansi.
-   Pencatatan pemasukan dan pengeluaran.
-   Laporan SPP, tunggakan, pemasukan, pengeluaran, dan saldo kas.
-   Audit log untuk aktivitas penting.
-   Pengujian keamanan, backup, dan prosedur deployment.
-   PPDB lengkap dan seleksi calon siswa.

### 2.2 Tidak Termasuk dalam MVP

-   Sistem e-learning/LMS.
-   Penggajian dan payroll.
-   Akuntansi double-entry penuh.
-   Integrasi langsung dengan bank di luar kemampuan yang disediakan
    Midtrans.
-   Aplikasi mobile native.
-   Integrasi EMIS/SIMPATIKA atau sistem pemerintah lain sebelum
    spesifikasi dan akses API dikonfirmasi.
-   Portal orang tua/wali, kecuali ditetapkan sebagai prioritas MVP.
-   Multi-madrasah penuh dengan pemisahan tenant, kecuali diputuskan
    sebelum desain database final.

### 2.3 Kandidat Pengembangan Berikutnya

-   Absensi siswa dan guru.
-   Jadwal pelajaran, nilai, dan rapor.
-   Portal orang tua/wali.
-   PPDB.
-   Notifikasi email/WhatsApp melalui penyedia yang dipilih.
-   Multi-madrasah atau multi-unit yayasan.
-   Anggaran, buku kas yang lebih lengkap, dan laporan akuntansi
    lanjutan.

------------------------------------------------------------------------

## 3. Pengguna dan Hak Akses

Hak akses harus diberlakukan di backend menggunakan middleware, policy,
atau mekanisme otorisasi yang setara. Menyembunyikan menu di frontend
saja tidak dianggap sebagai pengamanan.

### 3.1 Admin

**Tujuan:** Mengelola operasional sistem.

Hak akses: - Mengelola akun, role, dan permission sesuai kebijakan. -
Mengelola profil madrasah dan konfigurasi sistem. - Mengelola tahun
ajaran, semester, kelas, siswa, guru, dan tendik. - Mengatur tarif dan
aturan SPP. - Membuat, meninjau, dan memperbaiki tagihan sesuai
prosedur. - Melihat transaksi dan laporan keuangan. - Mencatat
pengeluaran dan pemasukan non-SPP. - Mengekspor laporan. - Melihat audit
log.

Akun admin tidak boleh secara otomatis dapat mengubah status pembayaran
Midtrans menjadi berhasil tanpa proses pencatatan yang dapat diaudit.

### 3.2 Kepala Madrasah

**Tujuan:** Memantau operasional dan mengambil keputusan.

Hak akses: - Melihat dashboard statistik. - Melihat laporan tagihan,
pembayaran, tunggakan, pemasukan, pengeluaran, dan saldo. - Memfilter
laporan berdasarkan periode. - Mengunduh laporan. - Meninjau aktivitas
penting.

Secara default, kepala madrasah memiliki akses baca. Hak menyetujui
pengeluaran atau koreksi transaksi harus menjadi permission eksplisit
bila diperlukan.

### 3.3 Guru

**Tujuan:** Mengakses informasi akademik sesuai penugasan.

Hak akses MVP: - Melihat profil sendiri. - Melihat kelas dan siswa yang
ditugaskan, jika penugasan tersebut diaktifkan. - Mengubah data terbatas
yang diizinkan.

Guru tidak boleh mengakses data keuangan seluruh siswa kecuali diberi
izin khusus.

### 3.4 Tendik

**Tujuan:** Menjalankan administrasi sesuai tugas.

Hak akses dapat mencakup: - Mengelola atau melihat data siswa sesuai
penugasan. - Membantu administrasi kelas dan tahun ajaran. - Melihat
data tagihan atau pembayaran bila diberi permission. - Mencatat
pembayaran manual jika bertugas sebagai petugas keuangan.

Role tendik tidak otomatis berarti memiliki semua hak bendahara. Hak
keuangan perlu ditetapkan terpisah.

### 3.5 Siswa

**Tujuan:** Melihat informasi pribadi dan kewajiban pembayaran.

Hak akses: - Melihat profil sendiri. - Melihat tagihan milik sendiri. -
Membayar tagihan yang memenuhi syarat. - Melihat status dan riwayat
pembayaran sendiri. - Mengunduh bukti pembayaran yang menjadi haknya.

Siswa tidak boleh melihat profil, tagihan, atau bukti pembayaran milik
siswa lain.

### 3.6 Matriks Akses Ringkas

  -----------------------------------------------------------------------------------------
  Fitur                   Admin        Kepala      Guru        Tendik           Siswa
                                       Madrasah                                 
  ----------------------- ------------ ----------- ----------- ---------------- -----------
  Pengaturan sistem       Kelola       Lihat       Tidak       Tidak            Tidak
                                       terbatas                                 

  Akun dan role           Kelola       Lihat       Tidak       Tidak            Tidak
                          sesuai       terbatas                                 
                          kebijakan                                             

  Data siswa              Kelola       Lihat       Sesuai      Sesuai izin      Diri
                                                   penugasan                    sendiri

  Data guru/tendik        Kelola       Lihat       Profil      Profil           Tidak
                                                   sendiri     sendiri/sesuai   
                                                               izin             

  Kelas dan tahun ajaran  Kelola       Lihat       Sesuai      Kelola jika      Lihat
                                                   penugasan   diizinkan        informasi
                                                                                sendiri

  Tarif dan tagihan SPP   Kelola       Lihat       Tidak       Sesuai izin      Tagihan
                                                                                sendiri

  Pembayaran online       Pantau       Lihat       Tidak       Sesuai izin      Bayar
                                       laporan                                  sendiri

  Pembayaran manual       Sesuai       Lihat       Tidak       Jika berwenang   Tidak
                          permission                                            

  Pemasukan/pengeluaran   Kelola       Lihat       Tidak       Jika berwenang   Tidak
                          sesuai       laporan                                  
                          permission                                            

  Audit log               Lihat        Terbatas    Tidak       Terbatas         Tidak
  -----------------------------------------------------------------------------------------

------------------------------------------------------------------------

## 4. Kebutuhan Fungsional

### FR-01 --- Autentikasi dan Akun

-   Sistem menyediakan login dan logout.
-   Sistem menyediakan alur reset kata sandi yang aman.
-   Akun dapat diaktifkan atau dinonaktifkan.
-   Setiap akun memiliki role dan permission.
-   Akun siswa terhubung dengan tepat satu profil siswa aktif; akun
    pegawai terhubung dengan profil pegawai sesuai aturan data.
-   Sistem menerapkan validasi input dan pembatasan percobaan login.
-   Pembuatan akun dan perubahan role dicatat dalam audit log.

**Kriteria penerimaan:** - Pengguna dapat masuk menggunakan kredensial
valid. - Pengguna nonaktif tidak dapat mengakses area terproteksi. -
Pengguna tanpa permission ditolak oleh backend, termasuk jika membuka
URL secara langsung.

### FR-02 --- Dashboard

-   Dashboard menampilkan data berdasarkan role.
-   Admin melihat jumlah siswa, pegawai, tagihan, pembayaran, tunggakan,
    dan ringkasan keuangan.
-   Kepala madrasah melihat indikator ringkasan dan laporan.
-   Guru melihat penugasan yang relevan.
-   Tendik melihat pekerjaan administrasi sesuai permission.
-   Siswa melihat tagihan dan riwayat pembayaran sendiri.
-   Filter periode harus menggunakan rentang tanggal yang jelas.

**Kriteria penerimaan:** Angka dashboard harus sesuai dengan data sumber
dan definisi metrik yang didokumentasikan.

### FR-03 --- Data Master

Sistem menyediakan pengelolaan: - Profil madrasah. - Tahun ajaran dan
semester. - Kelas/rombongan belajar. - Siswa. - Guru dan tendik. -
Penempatan siswa ke kelas. - Status aktif, lulus, pindah, atau nonaktif
sesuai kebutuhan.

Data penting sebaiknya menggunakan soft delete atau mekanisme arsip,
bukan dihapus permanen ketika telah terkait transaksi.

### FR-04 --- Tarif SPP

-   Admin dapat membuat tarif dengan nama, nominal, periode berlaku, dan
    status.
-   Tarif dapat ditetapkan berdasarkan kategori atau kelompok siswa bila
    dibutuhkan.
-   Perubahan tarif tidak boleh mengubah tagihan lama secara otomatis.
-   Setiap tagihan menyimpan nominal saat tagihan dibuat sebagai
    snapshot.
-   Perubahan tarif dan penghapusan/penonaktifan tarif dicatat.

**Kriteria penerimaan:** Tagihan periode lama tetap menunjukkan nominal
yang benar meskipun tarif baru dibuat.

### FR-05 --- Tagihan SPP Bulanan

-   Sistem membuat tagihan untuk siswa yang memenuhi kriteria pada
    periode tertentu.
-   Tagihan mempunyai nomor unik, siswa, periode tagihan, nominal, jatuh
    tempo, jumlah dibayar, sisa tagihan, dan status.
-   Sistem mencegah tagihan ganda untuk siswa dan periode yang sama,
    kecuali skema bisnis secara eksplisit mengizinkan lebih dari satu
    komponen.
-   Pembuatan tagihan otomatis dapat dijalankan melalui Laravel
    Scheduler.
-   Proses generator harus aman dijalankan ulang.
-   Sistem menangani siswa baru, siswa keluar, pembebasan biaya, diskon,
    dan perubahan kelas berdasarkan kebijakan yang ditetapkan.

**Kriteria penerimaan:** Menjalankan generator dua kali tidak membuat
tagihan duplikat untuk kombinasi siswa dan periode yang sama.

### FR-06 --- Pembayaran Manual

Jika diaktifkan: - Petugas dengan permission dapat mencatat pembayaran
tunai atau transfer manual. - Petugas memasukkan tanggal, nominal,
metode, referensi, dan keterangan. - Sistem menyimpan pengguna
pencatat. - Pembayaran manual harus memiliki bukti atau referensi sesuai
kebijakan. - Koreksi dilakukan melalui pembatalan atau transaksi
penyesuaian yang dapat ditelusuri, bukan menghapus riwayat.

### FR-07 --- Integrasi Midtrans

-   Backend membuat transaksi menggunakan kredensial server yang
    tersimpan aman.
-   Setiap transaksi memiliki order ID unik dan relasi ke tagihan.
-   Nominal dikalkulasi dan divalidasi di backend, bukan dipercaya dari
    browser.
-   Sistem menyimpan ID transaksi, order ID, status, metode pembayaran
    jika tersedia, waktu transaksi, dan respons yang diperlukan untuk
    audit.
-   Token atau URL pembayaran diberikan kepada pengguna yang berhak.
-   Webhook diverifikasi menggunakan mekanisme resmi Midtrans.
-   Status pembayaran diperbarui berdasarkan notifikasi terverifikasi.
-   Webhook harus idempoten.
-   Sistem dapat memproses status pending, settlement, expire, cancel,
    deny, refund, dan status lain sesuai respons resmi gateway.
-   Status transaksi gateway dipetakan secara terpisah dari status
    tagihan.
-   Status refund atau dispute tidak boleh ditangani sebagai pembayaran
    normal yang masih utuh.
-   Sediakan rekonsiliasi transaksi untuk kasus notifikasi terlambat
    atau gagal.

**Kriteria penerimaan:** - Redirect ke halaman sukses tidak cukup untuk
mengubah tagihan menjadi lunas. - Notifikasi yang tidak valid ditolak. -
Webhook yang diterima berulang kali tidak menggandakan pembayaran atau
pemasukan. - Nominal dan order ID harus cocok dengan catatan internal.

### FR-08 --- Bukti Pembayaran

-   Sistem menyediakan halaman atau dokumen bukti pembayaran.
-   Bukti memuat nomor kuitansi, identitas siswa secukupnya,
    tagihan/periode, nominal, tanggal, metode, dan status.
-   Bukti hanya dapat diakses oleh siswa pemilik, petugas berwenang, dan
    pihak yang memiliki izin.
-   Pembayaran yang belum terkonfirmasi tidak boleh diberi label lunas.

### FR-09 --- Pencatatan Keuangan

Sistem mencatat: - Pemasukan SPP. - Pemasukan non-SPP. - Pengeluaran
operasional. - Kategori transaksi. - Akun kas/rekening. - Tanggal
transaksi, nominal, deskripsi, referensi, pencatat, dan status. -
Koreksi dan pembatalan melalui mekanisme yang dapat diaudit.

Pembayaran SPP yang sudah dibukukan harus ditautkan ke pembayaran
terkait agar tidak dicatat lagi secara manual sebagai pemasukan yang
sama.

### FR-10 --- Laporan

Laporan minimal: - Tagihan SPP per periode. - Pembayaran per periode. -
Tunggakan per siswa dan kelas. - Riwayat pembayaran per siswa. -
Pemasukan menurut kategori. - Pengeluaran menurut kategori. - Rekap
kas/rekening. - Ringkasan bulanan dan tahunan. - Daftar transaksi
pending, gagal, kedaluwarsa, dan refund. - Audit aktivitas penting.

Laporan dapat difilter berdasarkan tanggal, tahun ajaran, kelas,
kategori, metode, dan status yang relevan. Ekspor CSV/Excel/PDF
diprioritaskan sesuai kebutuhan operasional.

### FR-11 --- Audit Log

Sistem mencatat sekurangnya: - Login penting dan perubahan akun. -
Perubahan role/permission. - Perubahan tarif dan tagihan. - Pencatatan
pembayaran manual. - Perubahan data transaksi dan koreksi. - Pencatatan
pengeluaran. - Ekspor laporan yang sensitif jika diperlukan.

Log mencakup pelaku, tindakan, waktu, objek terkait, dan metadata yang
aman. Jangan menyimpan password, secret key, atau data kartu sensitif ke
dalam log.

### FR-12 --- Notifikasi

MVP dapat menampilkan notifikasi di aplikasi untuk tagihan baru dan
status pembayaran. Email atau WhatsApp merupakan integrasi lanjutan
setelah penyedia, biaya, dan mekanisme persetujuan ditentukan.

------------------------------------------------------------------------

## 5. Alur Pengguna Utama

### 5.1 Alur Tagihan Bulanan

1.  Admin menetapkan tarif dan aturan periode.
2.  Scheduler menjalankan generator tagihan.
3.  Sistem memilih siswa yang memenuhi syarat.
4.  Sistem memeriksa apakah tagihan untuk periode itu sudah ada.
5.  Sistem membuat tagihan yang belum tersedia.
6.  Siswa melihat tagihan di portal.
7.  Admin dapat meninjau daftar tagihan dan tunggakan.

### 5.2 Alur Pembayaran Online

1.  Siswa memilih tagihan yang belum lunas.
2.  Backend memeriksa kepemilikan, status, sisa nominal, dan kelayakan
    pembayaran.
3.  Backend membuat order ID unik dan meminta transaksi ke Midtrans.
4.  Siswa menyelesaikan pembayaran pada alur pembayaran Midtrans.
5.  Midtrans mengirim notifikasi ke endpoint webhook.
6.  Backend memverifikasi notifikasi dan mencocokkan order ID serta
    nominal.
7.  Sistem memperbarui transaksi dan pembayaran dalam database
    transaction.
8.  Sistem membukukan pemasukan satu kali setelah status memenuhi aturan
    pembukuan.
9.  Tagihan, dashboard, riwayat, dan laporan menampilkan status terbaru.
10. Siswa dapat melihat atau mengunduh bukti pembayaran.

### 5.3 Alur Pengeluaran

1.  Petugas berwenang membuat transaksi pengeluaran.
2.  Petugas memilih kategori, akun kas/rekening, tanggal, nominal, dan
    deskripsi.
3.  Sistem memvalidasi dan menyimpan transaksi.
4.  Jika persetujuan diperlukan, transaksi menunggu persetujuan sebelum
    dibukukan.
5.  Laporan memperhitungkan transaksi yang sudah dibukukan sesuai
    kebijakan.
6.  Semua perubahan penting masuk audit log.

------------------------------------------------------------------------

## 6. Model Data Konseptual

Tabel berikut merupakan rancangan awal, bukan migration final. Kolom,
tipe data, constraint, indeks, dan kebijakan penghapusan harus
ditetapkan saat desain teknis.

  -----------------------------------------------------------------------
  Tabel                               Kolom/konsep penting
  ----------------------------------- -----------------------------------
  `users`                             id, name, email/username, password,
                                      status

  `roles`                             id, name, slug

  `permissions`                       id, name, slug

  `role_user` atau relasi role        user_id, role_id sesuai strategi
                                      otorisasi

  `permission_role`                   role_id, permission_id

  `madrasahs`                         identitas dan konfigurasi madrasah;
                                      wajib jika multi-madrasah

  `student_profiles`                  user_id opsional, NIS, NISN
                                      opsional, biodata, status

  `employee_profiles`                 user_id, identitas pegawai, jenis
                                      pegawai, jabatan

  `academic_years`                    nama, tanggal mulai/akhir, status
                                      aktif

  `semesters`                         academic_year_id, nama, tanggal
                                      mulai/akhir

  `classrooms`                        nama kelas, tingkat, wali kelas
                                      opsional

  `class_enrollments`                 student_id, classroom_id,
                                      academic_year_id, status

  `student_guardians`                 siswa, nama wali, kontak, relasi

  `spp_fee_settings`                  nama tarif, nominal, aturan,
                                      periode berlaku

  `student_invoices`                  siswa, periode, nomor tagihan,
                                      nominal, jatuh tempo, status

  `payments`                          invoice_id, nominal, metode,
                                      tanggal, status pembukuan

  `payment_transactions`              payment_id/invoice_id, order_id,
                                      gateway_transaction_id, status
                                      gateway

  `financial_accounts`                nama akun, jenis akun, status

  `financial_categories`              nama kategori, jenis
                                      pemasukan/pengeluaran

  `financial_transactions`            kategori, akun, tanggal, nominal,
                                      status, referensi

  `audit_logs`                        user_id, tindakan, objek, waktu,
                                      metadata aman
  -----------------------------------------------------------------------

### Aturan integritas data

-   Gunakan foreign key untuk relasi penting.
-   Gunakan decimal/integer rupiah yang aman untuk nominal; jangan
    menggunakan floating point untuk uang.
-   Terapkan unique constraint pada nomor tagihan dan kombinasi
    siswa-periode sesuai model bisnis.
-   Terapkan unique constraint untuk order ID Midtrans.
-   Simpan nominal tagihan sebagai snapshot.
-   Gunakan database transaction untuk pembaruan pembayaran dan
    pembukuan.
-   Simpan waktu secara konsisten dan tampilkan dalam zona waktu yang
    ditetapkan, misalnya Asia/Jakarta.
-   Data historis keuangan tidak dihapus permanen melalui operasi CRUD
    biasa.
-   Jika multi-madrasah diaktifkan, setiap data bisnis harus memiliki
    batas tenant dan pemeriksaan akses yang konsisten.

------------------------------------------------------------------------

## 7. Arsitektur Teknis

### 7.1 Stack

-   **Backend:** Laravel 13.
-   **Bahasa:** PHP sesuai versi minimum yang disyaratkan Laravel 13.
-   **Frontend:** Blade, Tailwind CSS, JavaScript seperlunya.
-   **Database:** MySQL.
-   **Autentikasi:** Laravel authentication starter kit atau solusi
    autentikasi yang kompatibel dengan Blade.
-   **Otorisasi:** Policy, middleware, dan role/permission.
-   **Pembayaran:** Midtrans Snap/API sesuai dokumentasi resmi.
-   **Penjadwalan:** Laravel Scheduler untuk tagihan bulanan dan
    pekerjaan terjadwal.
-   **Queue:** Database queue atau Redis sesuai skala deployment.
-   **Testing:** PHPUnit atau Pest sesuai pilihan proyek.
-   **Version control:** Git.
-   **Deployment:** Server yang mendukung versi PHP, ekstensi, database,
    dan kebutuhan Laravel 13.

Versi paket dan dependency harus diverifikasi kompatibilitasnya sebelum
instalasi; jangan mematok versi paket hanya berdasarkan tutorial Laravel
versi lama.

### 7.2 Prinsip Struktur Kode

-   Controller menangani HTTP request dan response.
-   Form Request menangani validasi input.
-   Service menangani proses bisnis seperti pembuatan tagihan, transaksi
    Midtrans, dan pembukuan.
-   Policy dan middleware mengendalikan akses.
-   Model dan migration merepresentasikan data serta constraint.
-   Job menangani pekerjaan asinkron jika diperlukan.
-   Blade component dipakai untuk elemen UI yang digunakan berulang.
-   Perhitungan laporan ditempatkan pada service/query yang teruji.

### 7.3 Struktur Folder Usulan

``` text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   ├── KepalaMadrasah/
│   │   ├── Guru/
│   │   ├── Tendik/
│   │   ├── Siswa/
│   │   ├── PaymentController.php
│   │   └── MidtransWebhookController.php
│   ├── Requests/
│   └── Middleware/
├── Models/
├── Policies/
├── Services/
│   ├── BillingService.php
│   ├── PaymentService.php
│   ├── MidtransService.php
│   └── FinancialReportService.php
├── Jobs/
└── Notifications/

database/
├── migrations/
├── factories/
└── seeders/

resources/
├── views/
│   ├── layouts/
│   ├── components/
│   ├── admin/
│   ├── kepala-madrasah/
│   ├── guru/
│   ├── tendik/
│   ├── siswa/
│   ├── payments/
│   └── reports/
├── css/
└── js/

routes/
├── web.php
└── console.php
```

------------------------------------------------------------------------

## 8. Kebutuhan Nonfungsional

### NFR-01 --- Keamanan

-   Gunakan HTTPS di production.
-   Password di-hash menggunakan mekanisme Laravel.
-   Validasi dan otorisasi dilakukan di server.
-   Lindungi formulir dengan CSRF dan cegah mass assignment.
-   Terapkan pembatasan percobaan login dan endpoint sensitif.
-   Simpan secret Midtrans di environment variable atau secret manager.
-   Verifikasi signature notifikasi Midtrans sesuai dokumentasi resmi.
-   Jangan mengekspos data siswa atau transaksi melalui ID yang mudah
    ditebak tanpa pemeriksaan kepemilikan.
-   Jangan menyimpan data kartu pembayaran.
-   Terapkan prinsip least privilege.
-   Sediakan backup dan uji pemulihan backup.
-   Ikuti kewajiban perlindungan data pribadi dan kebijakan retensi data
    yang relevan.

### NFR-02 --- Integritas Keuangan

-   Nominal selalu divalidasi di backend.
-   Pemrosesan webhook idempoten.
-   Pembayaran dan jurnal terkait diproses dalam transaksi database yang
    konsisten.
-   Transaksi gagal atau pending tidak dianggap sebagai uang masuk.
-   Refund dan koreksi memiliki riwayat.
-   Saldo laporan dihitung dari transaksi yang dibukukan dan saldo awal
    yang jelas.
-   Sediakan rekonsiliasi terhadap laporan transaksi dan pencairan
    Midtrans.
-   Pisahkan nilai tagihan, nilai dibayar, biaya gateway, refund, dan
    nilai pencairan bila diperlukan.

### NFR-03 --- Kinerja dan Ketersediaan

Target awal untuk diuji pada lingkungan yang representatif: - Halaman
umum selesai dalam sekitar 2 detik pada kondisi normal untuk beban
MVP. - Daftar data menggunakan pagination dan indeks database yang
sesuai. - Laporan besar menggunakan filter wajib, query efisien, dan
proses background bila diperlukan. - Kegagalan gateway tidak membuat
tagihan atau catatan pembayaran menjadi inkonsisten. - Backup otomatis
dijalankan sesuai kebijakan operasional.

Angka kinerja di atas adalah target awal, bukan jaminan tanpa pengujian
beban.

### NFR-04 --- Usability dan Aksesibilitas

-   Antarmuka responsif untuk desktop dan ponsel.
-   Bahasa antarmuka utama Indonesia.
-   Formulir memiliki label dan pesan validasi yang jelas.
-   Status tagihan dan pembayaran menggunakan teks yang jelas, tidak
    hanya warna.
-   Tabel memiliki pencarian, filter, pagination, dan empty state.
-   Konfirmasi disediakan untuk tindakan yang berdampak pada data
    penting.

### NFR-05 --- Maintainability

-   Gunakan coding style yang konsisten.
-   Sediakan automated tests untuk alur kritis.
-   Gunakan migration dan seeder yang dapat diulang secara terkontrol.
-   Dokumentasikan konfigurasi, deployment, backup, dan integrasi
    Midtrans.
-   Dependency diperbarui dan dipantau sesuai kebijakan keamanan.

------------------------------------------------------------------------

## 9. Laporan dan Definisi Metrik

Agar angka antarhalaman konsisten, definisi laporan harus disepakati.

-   **Total tagihan:** nilai tagihan yang diterbitkan pada periode yang
    dipilih.
-   **Pembayaran diterima:** pembayaran yang sudah terkonfirmasi dan
    memenuhi aturan pembukuan.
-   **Sisa tagihan:** nominal tagihan dikurangi pembayaran yang
    dialokasikan dan penyesuaian sah, dengan batas minimum nol.
-   **Tunggakan:** sisa tagihan yang telah melewati jatuh tempo.
-   **Pemasukan:** transaksi pemasukan yang dibukukan pada periode
    laporan.
-   **Pengeluaran:** transaksi pengeluaran yang dibukukan pada periode
    laporan.
-   **Saldo akhir:** saldo awal ditambah pemasukan dikurangi
    pengeluaran.
-   **Pencairan bersih gateway:** jumlah dana yang dicairkan gateway
    setelah biaya, refund, atau penyesuaian terkait; angka ini tidak
    selalu sama dengan pembayaran bruto.

Laporan harus membedakan tanggal tagihan, tanggal pembayaran, tanggal
pembukuan, dan tanggal pencairan. Pengguna harus dapat mengetahui dasar
periode yang digunakan.

------------------------------------------------------------------------

## 10. UI/UX dan Halaman Utama

### Halaman umum

-   Login.
-   Lupa/reset password.
-   Halaman error 403, 404, dan 500 yang ramah pengguna.

### Admin

-   Dashboard.
-   Pengguna, role, dan permission.
-   Profil madrasah dan pengaturan.
-   Tahun ajaran, semester, kelas.
-   Siswa, guru, tendik, dan wali.
-   Tarif SPP.
-   Tagihan dan pembayaran.
-   Pencatatan pemasukan/pengeluaran.
-   Laporan dan audit log.

### Kepala Madrasah

-   Dashboard pimpinan.
-   Statistik siswa dan pegawai.
-   Rekap SPP dan tunggakan.
-   Laporan pemasukan, pengeluaran, dan saldo.
-   Detail laporan dan ekspor.

### Guru

-   Dashboard guru.
-   Profil.
-   Kelas/penugasan.
-   Daftar siswa sesuai penugasan.

### Tendik

-   Dashboard administrasi.
-   Data siswa dan kelas sesuai permission.
-   Administrasi pembayaran bila ditugaskan.
-   Riwayat pekerjaan administratif.

### Siswa

-   Dashboard siswa.
-   Profil.
-   Daftar tagihan.
-   Detail tagihan.
-   Tombol bayar.
-   Riwayat pembayaran.
-   Bukti pembayaran.

------------------------------------------------------------------------

## 11. Pengujian dan Definition of Done

Sebuah fitur dianggap selesai bila: - Kebutuhan fungsional telah
dipenuhi. - Validasi dan pesan kesalahan tersedia. - Permission diuji
untuk role yang berhak maupun tidak berhak. - Automated test tersedia
untuk alur kritis. - Tampilan desktop dan mobile diperiksa. - Tidak ada
secret atau data sensitif di repository. - Dokumentasi penggunaan atau
konfigurasi diperbarui. - Migration dapat diterapkan pada lingkungan uji
yang bersih.

### Skenario pengujian wajib

1.  Pengguna dengan role yang salah mencoba membuka URL terproteksi.
2.  Siswa mencoba melihat tagihan siswa lain.
3.  Generator tagihan dijalankan dua kali.
4.  Siswa mencoba membayar tagihan lunas.
5.  Nominal transaksi diubah dari browser.
6.  Webhook dengan signature tidak valid dikirim.
7.  Webhook valid yang sama dikirim berulang kali.
8.  Transaksi kedaluwarsa, dibatalkan, ditolak, berhasil, dan direfund.
9.  Pembayaran parsial jika didukung oleh aturan bisnis.
10. Laporan bulan berbeda dibandingkan dengan transaksi sumber.
11. Pengeluaran dibatalkan atau dikoreksi.
12. Backup dipulihkan pada lingkungan pengujian.

------------------------------------------------------------------------

## 12. Risiko dan Mitigasi

  -----------------------------------------------------------------------
  Risiko                  Dampak                  Mitigasi
  ----------------------- ----------------------- -----------------------
  Webhook palsu atau      Status pembayaran salah Verifikasi signature,
  tidak valid                                     order ID, nominal, dan
                                                  status

  Webhook berulang        Pemasukan ganda         Idempotency
                                                  key/constraint dan
                                                  transaksi database

  Tagihan ganda           Penagihan siswa salah   Unique constraint dan
                                                  generator idempoten

  Akses lintas siswa      Kebocoran data          Policy, ownership
                                                  check, dan test
                                                  otorisasi

  Laporan keuangan tidak  Keputusan keliru        Definisi metrik, audit
  cocok                                           trail, dan rekonsiliasi

  Perubahan tarif         Riwayat tagihan tidak   Snapshot nominal saat
  mengubah data lama      akurat                  tagihan dibuat

  Ketergantungan layanan  Pembayaran tertunda     Status pending, retry
  eksternal                                       terkontrol, dan
                                                  rekonsiliasi

  Data hilang             Gangguan operasional    Backup otomatis dan uji
                                                  restore

  Scope membesar          Rilis terlambat         Tetapkan MVP dan
                                                  prioritas fitur
  -----------------------------------------------------------------------

------------------------------------------------------------------------

## 13. Tahapan Pengembangan

### Fase 1 --- Fondasi

-   Inisialisasi Laravel 13.
-   Konfigurasi database dan environment.
-   Autentikasi, role, permission.
-   Layout Blade dan Tailwind.
-   Dashboard berdasarkan role.

### Fase 2 --- Administrasi

-   Data siswa, guru, tendik.
-   Tahun ajaran, semester, kelas.
-   Penempatan siswa dan validasi data.
-   Import data jika dibutuhkan.

### Fase 3 --- Tagihan dan Pembayaran

-   Tarif SPP.
-   Generator tagihan bulanan.
-   Pembayaran manual bila diaktifkan.
-   Integrasi Midtrans sandbox.
-   Webhook, status transaksi, dan bukti pembayaran.

### Fase 4 --- Keuangan dan Laporan

-   Kategori pemasukan/pengeluaran.
-   Akun kas/rekening.
-   Pembukuan pembayaran.
-   Laporan tunggakan dan rekap keuangan.
-   Ekspor laporan.

### Fase 5 --- Hardening dan Rilis

-   Audit keamanan dan otorisasi.
-   Automated testing.
-   Uji rekonsiliasi.
-   Backup dan restore.
-   Dokumentasi deployment.
-   Uji penerimaan pengguna dan rilis produksi.

Estimasi waktu perlu ditetapkan setelah jumlah pengembang, kompleksitas
UI, cakupan akademik, serta kebutuhan migrasi data diketahui.

------------------------------------------------------------------------

## 14. Indikator Keberhasilan

-   Semua role dapat mengakses fitur sesuai permission.
-   Tidak ada duplikasi tagihan untuk kombinasi siswa-periode yang
    dilarang.
-   Pembayaran berhasil hanya tercatat setelah status diverifikasi.
-   Webhook berulang tidak menimbulkan pencatatan ganda.
-   Laporan sesuai dengan data transaksi yang dibukukan.
-   Petugas dapat menemukan tunggakan dan riwayat pembayaran dengan
    filter.
-   Pengguna dapat menjalankan alur utama tanpa bantuan teknis setelah
    pelatihan.
-   Prosedur backup dan restore telah diuji.

Target kuantitatif seperti pengurangan waktu administrasi atau tingkat
keberhasilan pembayaran ditentukan setelah baseline operasional
diketahui.

------------------------------------------------------------------------

## 15. Keputusan yang Perlu Divalidasi

Sebelum implementasi final, pemilik produk perlu menetapkan: 1. Satu
madrasah atau beberapa madrasah dalam satu aplikasi. 2. Jenjang dan
jenis lembaga yang dilayani. 3. Apakah orang tua/wali mempunyai akun
sendiri. 4. Apakah SPP dapat dibayar sebagian, dicicil, atau digabung
dengan tagihan lain. 5. Apakah pembayaran tunai/transfer manual
diaktifkan. 6. Apakah pengeluaran memerlukan persetujuan kepala
madrasah. 7. Apakah aplikasi memerlukan absensi, nilai, rapor, dan
jadwal sejak MVP. 8. Format laporan yang dibutuhkan serta kebijakan
pencairan dan rekonsiliasi. 9. Kanal notifikasi yang dipilih. 10.
Infrastruktur hosting, jumlah pengguna, dan kebijakan backup.

------------------------------------------------------------------------

## 16. Referensi Teknis

-   Laravel: https://laravel.com/docs
-   Midtrans: https://docs.midtrans.com/
-   Tailwind CSS: https://tailwindcss.com/docs

Dokumentasi resmi harus menjadi acuan saat memilih versi dependency,
menyiapkan konfigurasi, dan mengimplementasikan integrasi pembayaran.

------------------------------------------------------------------------

## 17. Ringkasan Keputusan MVP

MVP berfokus pada administrasi madrasah dan keuangan: autentikasi
multi-role, data siswa dan pegawai, kelas dan tahun ajaran, tagihan SPP
bulanan, pembayaran Midtrans, pencatatan pemasukan/pengeluaran, laporan
keuangan, dan audit log. Fitur akademik lanjutan ditambahkan setelah
alur administrasi dan pembayaran stabil.

**Dokumen ini merupakan PRD awal.** Sebelum coding, validasikan bagian
keputusan yang masih terbuka, lalu turunkan PRD menjadi ERD final,
migration, daftar route, matriks permission, spesifikasi UI, dan test
case.
