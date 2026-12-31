<?php

namespace Database\Seeders;

use App\Models\PpdbExam;
use App\Models\PpdbQuestion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PpdbPaketTesDummySeeder extends Seeder
{
    /**
     * Nama paket tes dummy agar mudah dikenali.
     */
    private const NAMA_PAKET = 'Tes Akademik PPDB Dummy (110 Soal)';

    /**
     * Jumlah soal dummy yang dibuat.
     */
    private const JUMLAH_SOAL = 110;

    /**
     * Jumlah soal yang dilengkapi gambar.
     */
    private const JUMLAH_SOAL_BERGAMBAR = 10;

    /**
     * Seed paket tes dummy berisi 110 soal, termasuk 10 soal bergambar.
     */
    public function run(): void
    {
        if (PpdbExam::query()->where('nama', self::NAMA_PAKET)->exists()) {
            $this->command->warn('Paket tes dummy sudah ada, seeding dilewati.');

            return;
        }

        $pembuat = User::query()->where('role', 'guru')->first()
            ?? User::factory()->guru()->create();

        $daftarSoal = array_merge($this->bankSoalTeks(), $this->bankSoalBergambar());

        DB::transaction(function () use ($pembuat, $daftarSoal): void {
            $exam = PpdbExam::create([
                'nama' => self::NAMA_PAKET,
                'mata_pelajaran' => 'Tes Akademik PPDB',
                'deskripsi' => 'Paket tes akademik dummy PPDB berisi 110 soal pilihan ganda, termasuk 10 soal bergambar.',
                'instruksi' => 'Kerjakan seluruh soal dengan teliti. Pilih satu jawaban yang paling tepat pada setiap soal.',
                'durasi_menit' => 120,
                'nilai_minimal' => 70,
                'acak_soal' => true,
                'status' => 'terbit',
                'created_by' => $pembuat->id,
            ]);

            foreach ($daftarSoal as $index => $soal) {
                $nomor = $index + 1;
                $gambarPath = null;

                if (isset($soal['gambar'])) {
                    $gambarPath = 'ppdb-questions/dummy/'.$soal['gambar'];
                    Storage::disk('public')->put($gambarPath, $this->gambarSvg((int) $soal['nomor_gambar']));
                }

                $dataSoal = $this->susunSoal(
                    $soal['pertanyaan'],
                    $soal['jawaban'],
                    $soal['pengecoh'],
                    $nomor,
                );

                $exam->questions()->create([
                    'pertanyaan' => $dataSoal['pertanyaan'],
                    'gambar_path' => $gambarPath,
                    'pilihan' => $dataSoal['pilihan'],
                    'jawaban_benar' => $dataSoal['jawaban_benar'],
                    'skor' => 1,
                    'urutan' => $nomor,
                ]);
            }
        });

        $this->command->info(self::JUMLAH_SOAL.' soal dummy berhasil dibuat ('.self::JUMLAH_SOAL_BERGAMBAR.' soal bergambar).');
    }

    /**
     * Kumpulan 100 soal teks.
     *
     * @return array<int, array{pertanyaan: string, jawaban: string, pengecoh: array<int, string>}>
     */
    private function bankSoalTeks(): array
    {
        return array_merge(
            $this->bankSoalMatematika(),
            $this->bankSoalBahasaIndonesia(),
            $this->bankSoalIpa(),
            $this->bankSoalIps(),
            $this->bankSoalPpkn(),
            $this->bankSoalAgama(),
        );
    }

    /**
     * @return array<int, array{pertanyaan: string, jawaban: string, pengecoh: array<int, string>}>
     */
    private function bankSoalMatematika(): array
    {
        return [
            $this->q('Hasil dari 12 + 25 adalah ...', 37, [36, 35, 38]),
            $this->q('Hasil dari 48 + 37 adalah ...', 85, [84, 86, 75]),
            $this->q('Hasil dari 126 + 85 adalah ...', 211, [210, 212, 201]),
            $this->q('Hasil dari 215 + 178 adalah ...', 393, [392, 394, 383]),
            $this->q('Hasil dari 1.250 + 875 adalah ...', 2125, [2124, 2126, 2025]),
            $this->q('Hasil dari 75 - 28 adalah ...', 47, [46, 48, 53]),
            $this->q('Hasil dari 143 - 68 adalah ...', 75, [74, 76, 85]),
            $this->q('Hasil dari 502 - 237 adalah ...', 265, [264, 266, 275]),
            $this->q('Hasil dari 1.000 - 468 adalah ...', 532, [531, 533, 542]),
            $this->q('Hasil dari 2.150 - 1.375 adalah ...', 775, [774, 776, 765]),
            $this->q('Hasil dari 7 × 8 adalah ...', 56, [54, 58, 48]),
            $this->q('Hasil dari 12 × 15 adalah ...', 180, [170, 190, 165]),
            $this->q('Hasil dari 24 × 6 adalah ...', 144, [138, 150, 140]),
            $this->q('Hasil dari 35 × 12 adalah ...', 420, [410, 430, 400]),
            $this->q('Hasil dari 125 × 8 adalah ...', 1000, [900, 1100, 1005]),
            $this->q('Hasil dari 144 ÷ 12 adalah ...', 12, [10, 14, 11]),
            $this->q('Hasil dari 180 ÷ 15 adalah ...', 12, [10, 13, 15]),
            $this->q('Hasil dari 225 ÷ 9 adalah ...', 25, [24, 26, 20]),
            $this->q('Hasil dari 840 ÷ 7 adalah ...', 120, [110, 130, 12]),
            $this->q('Hasil dari 15 + 6 × 4 adalah ...', 39, [45, 33, 84]),
            $this->q('Hasil dari (24 - 8) × 5 adalah ...', 80, [16, 70, 85]),
            $this->q('Hasil dari 100 - 36 ÷ 6 adalah ...', 94, [90, 96, 84]),
            $this->q('Hasil dari 8 × (12 + 3) adalah ...', 120, [96, 123, 110]),
            $this->q('20% dari 150 adalah ...', 30, [20, 35, 25]),
            $this->q('25% dari 240 adalah ...', 60, [50, 70, 55]),
            $this->q('15% dari 200 adalah ...', 30, [15, 25, 40]),
            $this->q('Rata-rata dari 70, 80, dan 90 adalah ...', 80, [70, 75, 85]),
            $this->q('Rata-rata dari 60, 75, 85, dan 100 adalah ...', 80, [75, 85, 90]),
            $this->q('Jika x + 12 = 25, nilai x adalah ...', 13, [12, 15, 37]),
            $this->q('Jika 3x = 45, nilai x adalah ...', 15, [12, 18, 42]),
        ];
    }

    /**
     * @return array<int, array{pertanyaan: string, jawaban: string, pengecoh: array<int, string>}>
     */
    private function bankSoalBahasaIndonesia(): array
    {
        return [
            $this->q('Sinonim kata "cerdas" adalah ...', 'pandai', ['bodoh', 'lambat', 'malas']),
            $this->q('Antonim kata "rajin" adalah ...', 'malas', ['giat', 'tekun', 'pandai']),
            $this->q('Subjek kalimat "Ayah membaca koran di teras." adalah ...', 'Ayah', ['membaca', 'koran', 'teras']),
            $this->q('Kata baku dari "apotik" adalah ...', 'apotek', ['apotik', 'apotiq', 'apotiek']),
            $this->q('Gagasan utama paragraf biasanya terdapat pada ...', 'kalimat utama', ['kalimat penjelas', 'judul', 'akhir paragraf']),
            $this->q('Kalimat perintah disebut juga kalimat ...', 'imperatif', ['deklaratif', 'interogatif', 'eksklamatif']),
            $this->q('Kalimat "Taman itu indah." termasuk kalimat ...', 'berita', ['tanya', 'perintah', 'seru']),
            $this->q('Pantun memiliki rima akhir ...', 'a-b-a-b', ['a-a-a-a', 'a-b-b-a', 'a-a-b-b']),
            $this->q('Kata "keberhasilan" berasal dari kata dasar ...', 'berhasil', ['hasil', 'sukses', 'kebersihan']),
            $this->q('Cerita yang berdasarkan kejadian nyata disebut ...', 'nonfiksi', ['fiksi', 'dongeng', 'fabel']),
            $this->q('Tokoh yang menjadi penentang tokoh utama disebut tokoh ...', 'antagonis', ['protagonis', 'tritagonis', 'figuran']),
            $this->q('Tanda baca yang digunakan di akhir kalimat tanya adalah ...', 'tanda tanya (?)', ['titik (.)', 'koma (,)', 'tanda seru (!)']),
            $this->q('Kalimat "Siti pergi ke sekolah." termasuk kalimat ...', 'tunggal', ['majemuk setara', 'majemuk bertingkat', 'campuran']),
            $this->q('Ungkapan "buah tangan" berarti ...', 'oleh-oleh', ['kekuatan tangan', 'barang buatan tangan', 'hasil pekerjaan']),
            $this->q('Majas pada kalimat "Angin berbisik" adalah ...', 'personifikasi', ['metafora', 'hiperbola', 'perumpamaan']),
            $this->q('Kata hubung "karena" menyatakan hubungan ...', 'sebab', ['akibat', 'tujuan', 'pertentangan']),
            $this->q('Perbaikan kalimat "Para siswa-siswa mengikuti upacara." adalah ...', 'Para siswa mengikuti upacara.', ['Para siswa-siswa mengikuti upacara.', 'Siswa-siswa para mengikuti upacara.', 'Para-para siswa mengikuti upacara.']),
            $this->q('Kata baku yang benar adalah ...', 'nasihat', ['nasehat', 'kwalitas', 'aktifitas']),
            $this->q('Bagian karangan yang berisi kesimpulan dan saran disebut ...', 'penutup', ['pembuka', 'isi', 'judul']),
            $this->q('Kata "berlari" memiliki awalan ...', 'ber-', ['me-', 'di-', 'ke-']),
        ];
    }

    /**
     * @return array<int, array{pertanyaan: string, jawaban: string, pengecoh: array<int, string>}>
     */
    private function bankSoalIpa(): array
    {
        return [
            $this->q('Alat pernapasan pada ikan adalah ...', 'insang', ['paru-paru', 'trakea', 'kulit']),
            $this->q('Fotosintesis menghasilkan ...', 'glukosa dan oksigen', ['karbon dioksida dan air', 'glukosa dan karbon dioksida', 'air dan oksigen']),
            $this->q('Planet yang paling dekat dengan Matahari adalah ...', 'Merkurius', ['Venus', 'Bumi', 'Mars']),
            $this->q('Satuan gaya dalam Sistem Internasional (SI) adalah ...', 'newton', ['joule', 'watt', 'kilogram']),
            $this->q('Perubahan wujud dari padat menjadi gas disebut ...', 'menyublim', ['mencair', 'menguap', 'mengembun']),
            $this->q('Organ yang berfungsi memompa darah ke seluruh tubuh adalah ...', 'jantung', ['paru-paru', 'hati', 'ginjal']),
            $this->q('Tumbuhan membutuhkan ... untuk melakukan fotosintesis.', 'karbon dioksida dan air', ['oksigen dan glukosa', 'nitrogen dan air', 'karbon dioksida dan oksigen']),
            $this->q('Hewan mamalia umumnya berkembang biak dengan cara ...', 'melahirkan', ['bertelur', 'membelah diri', 'spora']),
            $this->q('Dua kutub magnet yang berbeda jenis jika didekatkan akan ...', 'tarik-menarik', ['tolak-menolak', 'tidak bereaksi', 'saling menjauh']),
            $this->q('Energi yang dimiliki benda karena bergerak disebut energi ...', 'kinetik', ['potensial', 'kimia', 'bunyi']),
            $this->q('Bagian sel yang mengatur aktivitas sel adalah ...', 'inti sel', ['sitoplasma', 'dinding sel', 'membran sel']),
            $this->q('Bunyi merambat paling cepat melalui ...', 'zat padat', ['udara', 'air', 'ruang hampa']),
            $this->q('Penyakit yang dapat timbul akibat kekurangan vitamin C adalah ...', 'sariawan', ['rabun senja', 'beri-beri', 'rakhitis']),
            $this->q('Rangkaian listrik yang hanya memiliki satu jalur aliran arus disebut rangkaian ...', 'seri', ['paralel', 'campuran', 'terbuka']),
            $this->q('Benda berikut yang dapat ditarik kuat oleh magnet adalah ...', 'besi', ['plastik', 'kaca', 'kayu']),
            $this->q('Gas yang dihirup manusia untuk bernapas adalah ...', 'oksigen', ['karbon dioksida', 'nitrogen', 'hidrogen']),
            $this->q('Tumbuhan yang menyimpan cadangan makanan di akar adalah ...', 'wortel', ['padi', 'jagung', 'mangga']),
            $this->q('Lapisan bumi yang menjadi tempat hidup makhluk hidup disebut ...', 'biosfer', ['litosfer', 'atmosfer', 'hidrosfer']),
            $this->q('Sumber energi terbesar bagi kehidupan di Bumi adalah ...', 'Matahari', ['angin', 'air', 'panas bumi']),
            $this->q('Proses penguapan air dari tumbuhan ke udara disebut ...', 'transpirasi', ['respirasi', 'fotosintesis', 'gutasi']),
        ];
    }

    /**
     * @return array<int, array{pertanyaan: string, jawaban: string, pengecoh: array<int, string>}>
     */
    private function bankSoalIps(): array
    {
        return [
            $this->q('Ibu kota Indonesia adalah ...', 'Jakarta', ['Bandung', 'Surabaya', 'Yogyakarta']),
            $this->q('Pulau terbesar di Indonesia adalah ...', 'Kalimantan', ['Jawa', 'Sumatra', 'Sulawesi']),
            $this->q('Proklamator kemerdekaan Indonesia adalah ...', 'Soekarno dan Mohammad Hatta', ['Soekarno dan Soeharto', 'Mohammad Hatta dan Sjahrir', 'Soekarno dan Tan Malaka']),
            $this->q('Hari Kemerdekaan Indonesia diperingati pada ...', '17 Agustus 1945', ['17 Agustus 1946', '18 Agustus 1945', '17 Agustus 1949']),
            $this->q('Pusat Kerajaan Majapahit diperkirakan berada di ...', 'Jawa Timur', ['Jawa Tengah', 'Jawa Barat', 'Sumatra Selatan']),
            $this->q('Lembaga negara yang berwenang membuat undang-undang adalah ...', 'DPR', ['Presiden', 'Mahkamah Agung', 'BPK']),
            $this->q('Kegiatan ekonomi berupa jual beli barang disebut ...', 'perdagangan', ['produksi', 'distribusi', 'konsumsi']),
            $this->q('Danau terbesar di Indonesia adalah ...', 'Danau Toba', ['Danau Singkarak', 'Danau Maninjau', 'Danau Kelimutu']),
            $this->q('Gunung tertinggi di Pulau Jawa adalah ...', 'Gunung Semeru', ['Gunung Merapi', 'Gunung Slamet', 'Gunung Bromo']),
            $this->q('Mata uang negara Indonesia adalah ...', 'rupiah', ['ringgit', 'peso', 'baht']),
            $this->q('ASEAN didirikan di ...', 'Bangkok, Thailand', ['Jakarta, Indonesia', 'Kuala Lumpur, Malaysia', 'Manila, Filipina']),
            $this->q('Semboyan bangsa Indonesia adalah ...', 'Bhinneka Tunggal Ika', ['Tut Wuri Handayani', 'Garuda Pancasila', 'Merdeka Bersatu']),
            $this->q('Candi Borobudur terletak di provinsi ...', 'Jawa Tengah', ['Jawa Timur', 'Jawa Barat', 'Banten']),
            $this->q('Kegiatan menyalurkan barang dari produsen ke konsumen disebut ...', 'distribusi', ['produksi', 'konsumsi', 'investasi']),
            $this->q('Peta yang menggambarkan persebaran penduduk termasuk peta ...', 'tematik', ['umum', 'skala besar', 'dunia']),
        ];
    }

    /**
     * @return array<int, array{pertanyaan: string, jawaban: string, pengecoh: array<int, string>}>
     */
    private function bankSoalPpkn(): array
    {
        return [
            $this->q('Dasar negara Indonesia adalah ...', 'Pancasila', ['UUD 1945', 'Bhinneka Tunggal Ika', 'Garuda Pancasila']),
            $this->q('Sila ketiga Pancasila berbunyi ...', 'Persatuan Indonesia', ['Ketuhanan Yang Maha Esa', 'Kemanusiaan yang Adil dan Beradab', 'Keadilan Sosial bagi Seluruh Rakyat Indonesia']),
            $this->q('Lambang sila pertama Pancasila adalah ...', 'bintang', ['rantai', 'pohon beringin', 'padi dan kapas']),
            $this->q('Kewajiban warga negara terhadap lingkungan adalah ...', 'menjaga kebersihan', ['mencemari sungai', 'menebang hutan sembarangan', 'membuang sampah sembarangan']),
            $this->q('Musyawarah untuk mencapai mufakat sesuai dengan sila ke ...', 'keempat', ['pertama', 'kedua', 'ketiga']),
            $this->q('Hak anak di sekolah adalah ...', 'mendapat pendidikan', ['tidak masuk kelas', 'melanggar aturan', 'mengganggu teman']),
            $this->q('Arti Bhinneka Tunggal Ika adalah ...', 'berbeda-beda tetapi tetap satu', ['satu negara satu bahasa', 'bersatu hanya saat upacara', 'berbeda tetapi saling menjauh']),
            $this->q('Norma yang memiliki sanksi paling tegas adalah norma ...', 'hukum', ['kesopanan', 'agama', 'kesusilaan']),
            $this->q('Contoh perilaku menghargai perbedaan adalah ...', 'tidak mengejek teman', ['memilih teman berdasarkan suku', 'menjauhi teman berbeda agama', 'mengejek bahasa daerah lain']),
            $this->q('Warna bendera negara Indonesia adalah ...', 'merah dan putih', ['merah dan biru', 'putih dan hijau', 'merah dan kuning']),
        ];
    }

    /**
     * @return array<int, array{pertanyaan: string, jawaban: string, pengecoh: array<int, string>}>
     */
    private function bankSoalAgama(): array
    {
        return [
            $this->q('Surat Al-Fatihah terdiri dari ... ayat.', 7, [5, 6, 8]),
            $this->q('Shalat diawali dengan gerakan ...', 'takbiratul ihram', ['salam', 'rukuk', 'sujud']),
            $this->q('Kitab suci umat Islam adalah ...', "Al-Qur'an", ['Injil', 'Taurat', 'Zabur']),
            $this->q('Bulan puasa wajib umat Islam adalah ...', 'Ramadan', ['Syawal', 'Rajab', 'Safar']),
            $this->q('Hukum berbakti kepada orang tua bagi seorang anak adalah ...', 'wajib', ['haram', 'makruh', 'mubah']),
        ];
    }

    /**
     * Kumpulan 10 soal bergambar.
     *
     * @return array<int, array{pertanyaan: string, jawaban: string, pengecoh: array<int, string>, gambar: string, nomor_gambar: int}>
     */
    private function bankSoalBergambar(): array
    {
        return [
            [
                'pertanyaan' => 'Perhatikan gambar persegi panjang berikut. Luas persegi panjang tersebut adalah ...',
                'jawaban' => '96 cm²',
                'pengecoh' => ['40 cm²', '20 cm²', '86 cm²'],
                'gambar' => 'soal-bergambar-1.svg',
                'nomor_gambar' => 1,
            ],
            [
                'pertanyaan' => 'Perhatikan pola bangun datar berikut. Bangun yang tepat untuk menggantikan tanda tanya adalah ...',
                'jawaban' => 'persegi',
                'pengecoh' => ['lingkaran', 'segitiga', 'persegi panjang'],
                'gambar' => 'soal-bergambar-2.svg',
                'nomor_gambar' => 2,
            ],
            [
                'pertanyaan' => 'Perhatikan diagram batang nilai berikut. Siswa dengan nilai tertinggi adalah ...',
                'jawaban' => 'Budi',
                'pengecoh' => ['Andi', 'Citra', 'Dina'],
                'gambar' => 'soal-bergambar-3.svg',
                'nomor_gambar' => 3,
            ],
            [
                'pertanyaan' => 'Perhatikan gambar jam berikut. Waktu yang ditunjukkan jam tersebut adalah ...',
                'jawaban' => '08.30',
                'pengecoh' => ['09.30', '08.00', '07.30'],
                'gambar' => 'soal-bergambar-4.svg',
                'nomor_gambar' => 4,
            ],
            [
                'pertanyaan' => 'Perhatikan gambar lingkaran berikut. Pecahan yang sesuai dengan bagian berwarna biru adalah ...',
                'jawaban' => '1/4',
                'pengecoh' => ['1/2', '2/4', '3/4'],
                'gambar' => 'soal-bergambar-5.svg',
                'nomor_gambar' => 5,
            ],
            [
                'pertanyaan' => 'Perhatikan gambar segitiga berikut. Luas segitiga tersebut adalah ...',
                'jawaban' => '30 cm²',
                'pengecoh' => ['60 cm²', '16 cm²', '36 cm²'],
                'gambar' => 'soal-bergambar-6.svg',
                'nomor_gambar' => 6,
            ],
            [
                'pertanyaan' => 'Perhatikan gambar siklus air berikut. Peristiwa naiknya air dari permukaan bumi ke udara yang ditunjukkan panah adalah ...',
                'jawaban' => 'penguapan',
                'pengecoh' => ['pengendapan', 'pembekuan', 'penyubliman'],
                'gambar' => 'soal-bergambar-7.svg',
                'nomor_gambar' => 7,
            ],
            [
                'pertanyaan' => 'Perhatikan pola angka pada tabel berikut. Angka yang tepat untuk mengisi kotak bertanda tanya adalah ...',
                'jawaban' => '12',
                'pengecoh' => ['10', '14', '16'],
                'gambar' => 'soal-bergambar-8.svg',
                'nomor_gambar' => 8,
            ],
            [
                'pertanyaan' => 'Perhatikan gambar bagian tumbuhan berikut. Bagian yang ditunjuk huruf A berfungsi untuk ...',
                'jawaban' => 'menyerap air dan zat hara',
                'pengecoh' => ['membuat makanan melalui fotosintesis', 'mengangkut oksigen ke seluruh tubuh', 'membantu penyerbukan'],
                'gambar' => 'soal-bergambar-9.svg',
                'nomor_gambar' => 9,
            ],
            [
                'pertanyaan' => 'Perhatikan gambar balok berikut. Volume balok tersebut adalah ...',
                'jawaban' => '60 cm³',
                'pengecoh' => ['12 cm³', '20 cm³', '36 cm³'],
                'gambar' => 'soal-bergambar-10.svg',
                'nomor_gambar' => 10,
            ],
        ];
    }

    /**
     * @param  array<int, string>  $pengecoh
     * @return array{pertanyaan: string, jawaban: string, pengecoh: array<int, string>}
     */
    private function q(string $pertanyaan, string|int|float $jawaban, array $pengecoh): array
    {
        return [
            'pertanyaan' => $pertanyaan,
            'jawaban' => (string) $jawaban,
            'pengecoh' => array_map('strval', $pengecoh),
        ];
    }

    /**
     * Susun pilihan A-D dengan posisi jawaban benar yang bergantian.
     *
     * @param  array<int, string>  $pengecoh
     * @return array{pertanyaan: string, pilihan: array<string, string>, jawaban_benar: string}
     */
    private function susunSoal(string $pertanyaan, string $jawabanBenar, array $pengecoh, int $nomor): array
    {
        $pengecoh = array_map('strval', $pengecoh);
        $pengecoh = array_values(array_filter(
            $pengecoh,
            fn (string $nilai): bool => $nilai !== $jawabanBenar,
        ));
        $pengecoh = array_values(array_unique($pengecoh));

        if (count($pengecoh) < 3) {
            $cadangan = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15'];

            foreach ($cadangan as $nilai) {
                if (count($pengecoh) >= 3) {
                    break;
                }

                if ($nilai !== $jawabanBenar && ! in_array($nilai, $pengecoh, true)) {
                    $pengecoh[] = $nilai;
                }
            }
        }

        $pengecoh = array_slice($pengecoh, 0, 3);
        $posisiBenar = ($nomor - 1) % 4;
        $pilihan = [];
        $indeksPengecoh = 0;

        foreach (PpdbQuestion::LABEL_PILIHAN as $posisi => $label) {
            if ($posisi === $posisiBenar) {
                $pilihan[$label] = $jawabanBenar;
            } else {
                $pilihan[$label] = $pengecoh[$indeksPengecoh++];
            }
        }

        return [
            'pertanyaan' => $pertanyaan,
            'pilihan' => $pilihan,
            'jawaban_benar' => PpdbQuestion::LABEL_PILIHAN[$posisiBenar],
        ];
    }

    /**
     * Gambar SVG untuk 10 soal bergambar.
     */
    private function gambarSvg(int $nomor): string
    {
        $daftarGambar = [
            1 => <<<'SVG'
                <svg xmlns="http://www.w3.org/2000/svg" width="640" height="360" viewBox="0 0 640 360">
                    <rect width="640" height="360" fill="#ffffff"/>
                    <rect x="160" y="105" width="320" height="180" fill="#dbeafe" stroke="#2563eb" stroke-width="4"/>
                    <text x="320" y="85" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" font-weight="bold" fill="#1e293b">12 cm</text>
                    <text x="510" y="205" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" font-weight="bold" fill="#1e293b">8 cm</text>
                </svg>
                SVG,
            2 => <<<'SVG'
                <svg xmlns="http://www.w3.org/2000/svg" width="640" height="360" viewBox="0 0 640 360">
                    <rect width="640" height="360" fill="#ffffff"/>
                    <circle cx="75" cy="180" r="32" fill="#fde68a" stroke="#d97706" stroke-width="4"/>
                    <polygon points="175,142 138,208 212,208" fill="#bbf7d0" stroke="#16a34a" stroke-width="4"/>
                    <rect x="248" y="148" width="64" height="64" fill="#fecaca" stroke="#dc2626" stroke-width="4"/>
                    <circle cx="385" cy="180" r="32" fill="#fde68a" stroke="#d97706" stroke-width="4"/>
                    <polygon points="485,142 448,208 522,208" fill="#bbf7d0" stroke="#16a34a" stroke-width="4"/>
                    <rect x="555" y="140" width="60" height="80" fill="#ffffff" stroke="#64748b" stroke-width="3" stroke-dasharray="8 6"/>
                    <text x="585" y="196" text-anchor="middle" font-family="Arial, sans-serif" font-size="48" font-weight="bold" fill="#334155">?</text>
                </svg>
                SVG,
            3 => <<<'SVG'
                <svg xmlns="http://www.w3.org/2000/svg" width="640" height="360" viewBox="0 0 640 360">
                    <rect width="640" height="360" fill="#ffffff"/>
                    <line x1="90" y1="50" x2="90" y2="300" stroke="#334155" stroke-width="4"/>
                    <line x1="90" y1="300" x2="600" y2="300" stroke="#334155" stroke-width="4"/>
                    <rect x="150" y="140" width="70" height="160" fill="#60a5fa"/>
                    <rect x="260" y="120" width="70" height="180" fill="#34d399"/>
                    <rect x="370" y="150" width="70" height="150" fill="#fbbf24"/>
                    <rect x="480" y="130" width="70" height="170" fill="#f472b6"/>
                    <text x="185" y="130" text-anchor="middle" font-family="Arial, sans-serif" font-size="20" font-weight="bold" fill="#1e293b">80</text>
                    <text x="295" y="110" text-anchor="middle" font-family="Arial, sans-serif" font-size="20" font-weight="bold" fill="#1e293b">90</text>
                    <text x="405" y="140" text-anchor="middle" font-family="Arial, sans-serif" font-size="20" font-weight="bold" fill="#1e293b">75</text>
                    <text x="515" y="120" text-anchor="middle" font-family="Arial, sans-serif" font-size="20" font-weight="bold" fill="#1e293b">85</text>
                    <text x="185" y="332" text-anchor="middle" font-family="Arial, sans-serif" font-size="22" font-weight="bold" fill="#1e293b">Andi</text>
                    <text x="295" y="332" text-anchor="middle" font-family="Arial, sans-serif" font-size="22" font-weight="bold" fill="#1e293b">Budi</text>
                    <text x="405" y="332" text-anchor="middle" font-family="Arial, sans-serif" font-size="22" font-weight="bold" fill="#1e293b">Citra</text>
                    <text x="515" y="332" text-anchor="middle" font-family="Arial, sans-serif" font-size="22" font-weight="bold" fill="#1e293b">Dina</text>
                </svg>
                SVG,
            4 => <<<'SVG'
                <svg xmlns="http://www.w3.org/2000/svg" width="640" height="360" viewBox="0 0 640 360">
                    <rect width="640" height="360" fill="#ffffff"/>
                    <circle cx="320" cy="165" r="100" fill="#ffffff" stroke="#1e293b" stroke-width="6"/>
                    <text x="320" y="95" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" font-weight="bold" fill="#1e293b">12</text>
                    <text x="412" y="175" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" font-weight="bold" fill="#1e293b">3</text>
                    <text x="320" y="255" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" font-weight="bold" fill="#1e293b">6</text>
                    <text x="228" y="175" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" font-weight="bold" fill="#1e293b">9</text>
                    <line x1="320" y1="165" x2="267" y2="179" stroke="#1e293b" stroke-width="8" stroke-linecap="round"/>
                    <line x1="320" y1="165" x2="320" y2="245" stroke="#2563eb" stroke-width="5" stroke-linecap="round"/>
                    <circle cx="320" cy="165" r="7" fill="#1e293b"/>
                </svg>
                SVG,
            5 => <<<'SVG'
                <svg xmlns="http://www.w3.org/2000/svg" width="640" height="360" viewBox="0 0 640 360">
                    <rect width="640" height="360" fill="#ffffff"/>
                    <circle cx="320" cy="180" r="110" fill="#ffffff"/>
                    <path d="M320 180 L320 70 A110 110 0 0 1 430 180 Z" fill="#60a5fa"/>
                    <circle cx="320" cy="180" r="110" fill="none" stroke="#1e293b" stroke-width="4"/>
                    <line x1="210" y1="180" x2="430" y2="180" stroke="#1e293b" stroke-width="4"/>
                    <line x1="320" y1="70" x2="320" y2="290" stroke="#1e293b" stroke-width="4"/>
                </svg>
                SVG,
            6 => <<<'SVG'
                <svg xmlns="http://www.w3.org/2000/svg" width="640" height="360" viewBox="0 0 640 360">
                    <rect width="640" height="360" fill="#ffffff"/>
                    <polygon points="150,270 490,270 320,80" fill="#dcfce7" stroke="#16a34a" stroke-width="4"/>
                    <line x1="320" y1="80" x2="320" y2="270" stroke="#64748b" stroke-width="3" stroke-dasharray="8 6"/>
                    <text x="320" y="315" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" font-weight="bold" fill="#1e293b">10 cm</text>
                    <text x="350" y="185" font-family="Arial, sans-serif" font-size="28" font-weight="bold" fill="#1e293b">6 cm</text>
                </svg>
                SVG,
            7 => <<<'SVG'
                <svg xmlns="http://www.w3.org/2000/svg" width="640" height="360" viewBox="0 0 640 360">
                    <defs>
                        <marker id="arrow" markerWidth="10" markerHeight="10" refX="5" refY="5" orient="auto">
                            <path d="M0,0 L10,5 L0,10 Z" fill="#0f172a"/>
                        </marker>
                    </defs>
                    <rect width="640" height="360" fill="#ffffff"/>
                    <circle cx="105" cy="85" r="36" fill="#fde047" stroke="#eab308" stroke-width="4"/>
                    <rect x="0" y="270" width="640" height="90" fill="#93c5fd"/>
                    <ellipse cx="390" cy="105" rx="90" ry="38" fill="#e2e8f0" stroke="#94a3b8" stroke-width="4"/>
                    <ellipse cx="350" cy="120" rx="58" ry="30" fill="#e2e8f0"/>
                    <ellipse cx="432" cy="120" rx="58" ry="30" fill="#e2e8f0"/>
                    <line x1="255" y1="255" x2="255" y2="155" stroke="#0f172a" stroke-width="5" marker-end="url(#arrow)"/>
                    <text x="290" y="220" font-family="Arial, sans-serif" font-size="40" font-weight="bold" fill="#0f172a">?</text>
                    <text x="105" y="325" text-anchor="middle" font-family="Arial, sans-serif" font-size="24" font-weight="bold" fill="#1e3a8a">Air laut</text>
                </svg>
                SVG,
            8 => <<<'SVG'
                <svg xmlns="http://www.w3.org/2000/svg" width="640" height="360" viewBox="0 0 640 360">
                    <rect width="640" height="360" fill="#ffffff"/>
                    <rect x="200" y="70" width="240" height="210" fill="#ffffff" stroke="#1e293b" stroke-width="4"/>
                    <line x1="280" y1="70" x2="280" y2="280" stroke="#1e293b" stroke-width="3"/>
                    <line x1="360" y1="70" x2="360" y2="280" stroke="#1e293b" stroke-width="3"/>
                    <line x1="200" y1="140" x2="440" y2="140" stroke="#1e293b" stroke-width="3"/>
                    <line x1="200" y1="210" x2="440" y2="210" stroke="#1e293b" stroke-width="3"/>
                    <g font-family="Arial, sans-serif" font-size="32" font-weight="bold" fill="#1e293b" text-anchor="middle">
                        <text x="240" y="118">2</text>
                        <text x="320" y="118">4</text>
                        <text x="400" y="118">6</text>
                        <text x="240" y="188">3</text>
                        <text x="320" y="188">6</text>
                        <text x="400" y="188">9</text>
                        <text x="240" y="258">4</text>
                        <text x="320" y="258">8</text>
                        <text x="400" y="260" fill="#dc2626">?</text>
                    </g>
                </svg>
                SVG,
            9 => <<<'SVG'
                <svg xmlns="http://www.w3.org/2000/svg" width="640" height="360" viewBox="0 0 640 360">
                    <rect width="640" height="360" fill="#ffffff"/>
                    <line x1="110" y1="260" x2="530" y2="260" stroke="#92400e" stroke-width="5"/>
                    <line x1="320" y1="260" x2="270" y2="325" stroke="#92400e" stroke-width="5"/>
                    <line x1="320" y1="260" x2="320" y2="335" stroke="#92400e" stroke-width="5"/>
                    <line x1="320" y1="260" x2="370" y2="325" stroke="#92400e" stroke-width="5"/>
                    <line x1="320" y1="260" x2="320" y2="115" stroke="#15803d" stroke-width="7"/>
                    <ellipse cx="268" cy="195" rx="58" ry="23" transform="rotate(-25 268 195)" fill="#86efac" stroke="#15803d" stroke-width="3"/>
                    <ellipse cx="372" cy="170" rx="58" ry="23" transform="rotate(25 372 170)" fill="#86efac" stroke="#15803d" stroke-width="3"/>
                    <circle cx="320" cy="95" r="22" fill="#fde047" stroke="#ca8a04" stroke-width="3"/>
                    <circle cx="320" cy="58" r="17" fill="#f9a8d4"/>
                    <circle cx="353" cy="76" r="17" fill="#f9a8d4"/>
                    <circle cx="353" cy="114" r="17" fill="#f9a8d4"/>
                    <circle cx="287" cy="114" r="17" fill="#f9a8d4"/>
                    <circle cx="287" cy="76" r="17" fill="#f9a8d4"/>
                    <circle cx="320" cy="95" r="22" fill="#fde047"/>
                    <text x="230" y="330" font-family="Arial, sans-serif" font-size="30" font-weight="bold" fill="#b91c1c">A</text>
                    <text x="338" y="230" font-family="Arial, sans-serif" font-size="26" font-weight="bold" fill="#1e293b">B</text>
                    <text x="190" y="160" font-family="Arial, sans-serif" font-size="26" font-weight="bold" fill="#1e293b">C</text>
                    <text x="385" y="85" font-family="Arial, sans-serif" font-size="26" font-weight="bold" fill="#1e293b">D</text>
                </svg>
                SVG,
            10 => <<<'SVG'
                <svg xmlns="http://www.w3.org/2000/svg" width="640" height="360" viewBox="0 0 640 360">
                    <rect width="640" height="360" fill="#ffffff"/>
                    <polygon points="170,130 250,70 530,70 450,130" fill="#bfdbfe" stroke="#1d4ed8" stroke-width="4"/>
                    <polygon points="450,130 530,70 530,220 450,280" fill="#93c5fd" stroke="#1d4ed8" stroke-width="4"/>
                    <rect x="170" y="130" width="280" height="150" fill="#dbeafe" stroke="#1d4ed8" stroke-width="4"/>
                    <text x="310" y="320" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" font-weight="bold" fill="#1e293b">5 cm</text>
                    <text x="135" y="215" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" font-weight="bold" fill="#1e293b">3 cm</text>
                    <text x="570" y="165" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" font-weight="bold" fill="#1e293b">4 cm</text>
                </svg>
                SVG,
        ];

        return $daftarGambar[$nomor] ?? '';
    }
}
