<?php

use App\Models\LandingPage;
use App\Models\PpdbCommittee;
use App\Models\PpdbExam;
use App\Models\PpdbExamAssignment;
use App\Models\PpdbQuestion;
use App\Models\PpdbRegistration;
use App\Models\User;
use App\Services\PpdbExamService;
use App\Services\PpdbScheduleService;
use App\Services\PpdbStudentConversionService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

function buatPendaftaranTerverifikasi(): PpdbRegistration
{
    return PpdbRegistration::factory()->terverifikasi()->create();
}

function buatPaketTesTerbit(): PpdbExam
{
    return PpdbExam::factory()->terbit()->create();
}

function buatSoal(PpdbExam $exam, string $jawabanBenar = 'A', int $skor = 10): PpdbQuestion
{
    return PpdbQuestion::factory()->create([
        'ppdb_exam_id' => $exam->id,
        'pertanyaan' => 'Berapakah hasil dari 2 + 2?',
        'pilihan' => ['A' => '4', 'B' => '3', 'C' => '5', 'D' => '6'],
        'jawaban_benar' => $jawabanBenar,
        'skor' => $skor,
        'urutan' => 1,
    ]);
}

/**
 * Isi kuota tes harian dengan calon siswa terverifikasi.
 */
function isiKuotaHarian(PpdbExam $exam, Carbon $tanggal, int $jumlah = 30): void
{
    $registrations = PpdbRegistration::factory()->count($jumlah)->create([
        'status' => 'terverifikasi',
        'verified_at' => now(),
    ]);

    foreach ($registrations as $registration) {
        PpdbExamAssignment::factory()->create([
            'ppdb_registration_id' => $registration->id,
            'ppdb_exam_id' => $exam->id,
            'dijadwalkan_mulai' => $tanggal->copy()->setTime(9, 0),
            'dijadwalkan_selesai' => $tanggal->copy()->setTime(10, 0),
        ]);
    }
}

test('calon siswa dapat mendaftar PPDB secara mandiri dan langsung login', function () {
    $response = $this->post(route('ppdb.register.store'), [
        'nama_lengkap' => 'Aisyah Putri',
        'email' => 'aisyah@example.test',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'nisn' => '0099887766',
        'nik' => '3516010101010002',
        'jenis_kelamin' => 'P',
        'tempat_lahir' => 'Mojokerto',
        'tanggal_lahir' => '2012-02-02',
        'agama' => 'Islam',
        'alamat' => 'Jl. Pendidikan No. 2',
        'no_hp' => '081234567891',
        'asal_sekolah' => 'SD Negeri Mojokerto 1',
        'nama_ayah' => 'Ahmad',
        'pekerjaan_ayah' => 'Petani',
        'nama_ibu' => 'Siti',
        'pekerjaan_ibu' => 'Ibu Rumah Tangga',
        'no_hp_ortu' => '081234567892',
    ]);

    $response->assertRedirect(route('calon-siswa.dashboard'));
    $this->assertAuthenticated();

    $user = User::where('email', 'aisyah@example.test')->firstOrFail();
    $registration = $user->ppdbRegistration;

    expect($user->role)->toBe('calon_siswa');
    expect($registration)->not->toBeNull();
    expect($registration->nama_lengkap)->toBe('Aisyah Putri');
    expect($registration->status)->toBe('menunggu_verifikasi');
    expect($registration->nomor_pendaftaran)->toStartWith('PPDB-');
});

test('usia pendaftar disimpan otomatis dari tanggal lahir saat mendaftar', function () {
    $this->travelTo(Carbon::parse('2026-07-01 10:00:00'));

    $this->post(route('ppdb.register.store'), [
        'nama_lengkap' => 'Aisyah Putri',
        'email' => 'aisyah@example.test',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
        'jenis_kelamin' => 'P',
        'tanggal_lahir' => '2012-08-15',
        'agama' => 'Islam',
        'no_hp' => '081234567891',
        'asal_sekolah' => 'SD Negeri Mojokerto 1',
    ])->assertRedirect(route('calon-siswa.dashboard'));

    $registration = PpdbRegistration::query()->where('nama_lengkap', 'Aisyah Putri')->firstOrFail();

    expect($registration->usia)->toBe(13);
});

test('usia pendaftar diperbarui saat data tanggal lahir diperbaiki', function () {
    $this->travelTo(Carbon::parse('2026-07-01 10:00:00'));

    $registration = PpdbRegistration::factory()->create([
        'status' => 'ditolak',
        'tanggal_lahir' => '2012-08-15',
        'usia' => 13,
    ]);

    $this->actingAs($registration->user)
        ->put(route('calon-siswa.registration.update'), [
            'email' => $registration->user->email,
            'nama_lengkap' => $registration->nama_lengkap,
            'jenis_kelamin' => $registration->jenis_kelamin,
            'tanggal_lahir' => '2012-05-10',
            'agama' => $registration->agama,
            'no_hp' => $registration->no_hp,
            'asal_sekolah' => $registration->asal_sekolah,
        ])->assertRedirect(route('calon-siswa.dashboard'));

    expect($registration->fresh()->usia)->toBe(14);
});

test('calon siswa dapat membuka dashboard portal PPDB', function () {
    $registration = PpdbRegistration::factory()->create();

    $response = $this->actingAs($registration->user)->get(route('calon-siswa.dashboard'));

    $response->assertOk();
    $response->assertSee('Portal Calon Siswa PPDB');
    $response->assertSee($registration->nomor_pendaftaran);
});

test('hanya admin dan guru panitia yang dapat mengakses pengelolaan PPDB', function () {
    $admin = User::factory()->admin()->create();
    $guru = User::factory()->guru()->create();
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    $this->actingAs($admin)->get(route('ppdb.manage.registrations.index'))->assertOk();
    $this->actingAs($panitia)->get(route('ppdb.manage.registrations.index'))->assertOk();
    $this->actingAs($guru)->get(route('ppdb.manage.registrations.index'))->assertForbidden();
    $this->actingAs(User::factory()->siswa()->create())
        ->get(route('ppdb.manage.registrations.index'))
        ->assertForbidden();
});

test('admin dapat menunjuk guru sebagai panitia PPDB', function () {
    $admin = User::factory()->admin()->create();
    $guru = User::factory()->guru()->create();

    $response = $this->actingAs($admin)->post(route('admin.ppdb-committees.store'), [
        'user_id' => $guru->id,
        'jabatan' => 'Sekretaris',
        'is_active' => true,
    ]);

    $response->assertRedirect(route('admin.ppdb-committees.index'));
    $this->assertDatabaseHas('ppdb_committees', [
        'user_id' => $guru->id,
        'jabatan' => 'Sekretaris',
    ]);

    $guru->refresh();
    expect($guru->isPpdbPanitia())->toBeTrue();
    expect($guru->canManagePpdb())->toBeTrue();
});

test('admin tidak dapat menunjuk akun non-guru sebagai panitia PPDB', function () {
    $admin = User::factory()->admin()->create();
    $siswa = User::factory()->siswa()->create();

    $response = $this->actingAs($admin)->post(route('admin.ppdb-committees.store'), [
        'user_id' => $siswa->id,
        'jabatan' => 'Anggota',
    ]);

    $response->assertSessionHasErrors('user_id');
    $this->assertDatabaseMissing('ppdb_committees', ['user_id' => $siswa->id]);
});

test('guru panitia dapat membuat soal dan menerbitkan paket tes', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    $this->actingAs($panitia)->post(route('ppdb.manage.exams.store'), [
        'nama' => 'Tes Akademik Gelombang 1',
        'mata_pelajaran' => 'Matematika',
        'deskripsi' => 'Tes dasar matematika.',
        'instruksi' => 'Kerjakan dengan teliti.',
        'durasi_menit' => 45,
        'nilai_minimal' => 70,
    ])->assertRedirect();

    $exam = PpdbExam::where('nama', 'Tes Akademik Gelombang 1')->firstOrFail();
    expect($exam->status)->toBe('draft');
    expect($exam->created_by)->toBe($panitia->id);

    $this->actingAs($panitia)->post(route('ppdb.manage.questions.store', $exam), [
        'pertanyaan' => 'Berapakah 3 x 4?',
        'pilihan' => ['A' => '7', 'B' => '12', 'C' => '15', 'D' => '9'],
        'jawaban_benar' => 'B',
        'skor' => 5,
        'urutan' => 1,
    ])->assertRedirect(route('ppdb.manage.exams.edit', $exam));

    expect($exam->questions()->count())->toBe(1);

    $this->actingAs($panitia)
        ->post(route('ppdb.manage.exams.publish', $exam))
        ->assertRedirect(route('ppdb.manage.exams.edit', $exam));

    expect($exam->fresh()->status)->toBe('terbit');
});

test('paket tes tanpa soal tidak dapat diterbitkan', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    $exam = PpdbExam::factory()->create(['created_by' => $panitia->id]);

    $response = $this->actingAs($panitia)->post(route('ppdb.manage.exams.publish', $exam));

    $response->assertRedirect(route('ppdb.manage.exams.edit', $exam));
    $response->assertSessionHas('error');
    expect($exam->fresh()->status)->toBe('draft');
});

test('panitia dapat memverifikasi pendaftaran dan menjadwalkan tes', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    $registration = PpdbRegistration::factory()->create();
    $exam = buatPaketTesTerbit();
    buatSoal($exam);

    $this->actingAs($panitia)
        ->post(route('ppdb.manage.registrations.verify', $registration))
        ->assertRedirect(route('ppdb.manage.registrations.show', $registration));

    expect($registration->fresh()->status)->toBe('terverifikasi');

    $response = $this->actingAs($panitia)->post(route('ppdb.manage.assignments.store'), [
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => now()->format('Y-m-d\TH:i'),
        'dijadwalkan_selesai' => now()->addHour()->format('Y-m-d\TH:i'),
    ]);

    $response->assertRedirect(route('ppdb.manage.assignments.index'));
    $this->assertDatabaseHas('ppdb_exam_assignments', [
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
        'status' => 'terjadwal',
    ]);
});

test('panitia dapat menjadwalkan beberapa calon siswa sekaligus', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    $exam = buatPaketTesTerbit();
    buatSoal($exam);

    $registrations = PpdbRegistration::factory()->count(3)->terverifikasi()->create();

    $response = $this->actingAs($panitia)->post(route('ppdb.manage.assignments.store'), [
        'ppdb_registration_ids' => $registrations->pluck('id')->all(),
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => now()->addDay()->setTime(9, 0)->format('Y-m-d\TH:i'),
        'dijadwalkan_selesai' => now()->addDay()->setTime(10, 0)->format('Y-m-d\TH:i'),
    ]);

    $response->assertRedirect(route('ppdb.manage.assignments.index'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success', '3 jadwal tes berhasil ditambahkan.');

    foreach ($registrations as $registration) {
        $this->assertDatabaseHas('ppdb_exam_assignments', [
            'ppdb_registration_id' => $registration->id,
            'ppdb_exam_id' => $exam->id,
            'status' => 'terjadwal',
        ]);
    }
});

test('panitia tidak dapat menjadwalkan ulang calon siswa pada paket tes yang sama', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    $exam = buatPaketTesTerbit();
    buatSoal($exam);
    $registration = buatPendaftaranTerverifikasi();

    PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
    ]);

    $response = $this->actingAs($panitia)->post(route('ppdb.manage.assignments.store'), [
        'ppdb_registration_ids' => [$registration->id],
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => now()->addDay()->setTime(9, 0)->format('Y-m-d\TH:i'),
        'dijadwalkan_selesai' => now()->addDay()->setTime(10, 0)->format('Y-m-d\TH:i'),
    ]);

    $response->assertSessionHasErrors('ppdb_registration_ids');

    expect(session('errors')->first('ppdb_registration_ids'))
        ->toContain($registration->nama_lengkap)
        ->toContain('sudah dijadwalkan')
        ->and(PpdbExamAssignment::query()
            ->where('ppdb_registration_id', $registration->id)
            ->where('ppdb_exam_id', $exam->id)
            ->count())->toBe(1);
});

test('panitia tetap dapat menjadwalkan calon siswa yang sama pada paket tes berbeda', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    $examLama = buatPaketTesTerbit();
    $examBaru = buatPaketTesTerbit();
    buatSoal($examBaru);
    $registration = buatPendaftaranTerverifikasi();

    PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $examLama->id,
    ]);

    $this->actingAs($panitia)->post(route('ppdb.manage.assignments.store'), [
        'ppdb_registration_ids' => [$registration->id],
        'ppdb_exam_id' => $examBaru->id,
        'dijadwalkan_mulai' => now()->addDay()->setTime(9, 0)->format('Y-m-d\TH:i'),
        'dijadwalkan_selesai' => now()->addDay()->setTime(10, 0)->format('Y-m-d\TH:i'),
    ])->assertRedirect(route('ppdb.manage.assignments.index'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success');

    expect(PpdbExamAssignment::query()->where('ppdb_registration_id', $registration->id)->count())->toBe(2);
});

test('layanan jadwal menolak penjadwalan ganda pada paket tes yang sama', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    $exam = buatPaketTesTerbit();
    $registration = buatPendaftaranTerverifikasi();

    PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
    ]);

    $tanggal = now()->addDay()->setTime(9, 0);

    expect(fn () => app(PpdbScheduleService::class)->buatJadwalBanyak(
        [$registration->id],
        $exam->id,
        $tanggal->format('Y-m-d\TH:i'),
        $tanggal->copy()->addHour()->format('Y-m-d\TH:i'),
        $panitia->id,
    ))->toThrow(ValidationException::class);

    expect(PpdbExamAssignment::query()
        ->where('ppdb_registration_id', $registration->id)
        ->where('ppdb_exam_id', $exam->id)
        ->count())->toBe(1);
});

test('halaman jadwal menandai calon siswa yang sudah dijadwalkan pada paket tes terpilih', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    $exam = buatPaketTesTerbit();
    $sudahDijadwalkan = buatPendaftaranTerverifikasi();
    $belumDijadwalkan = buatPendaftaranTerverifikasi();

    PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $sudahDijadwalkan->id,
        'ppdb_exam_id' => $exam->id,
    ]);

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.assignments.index'))
        ->assertOk()
        ->assertSee('Sudah dijadwalkan pada paket ini')
        ->assertSee('sudahDijadwalkan('.$sudahDijadwalkan->id.')', false)
        ->assertSee('sudahDijadwalkan('.$belumDijadwalkan->id.')', false)
        ->assertSee('terjadwalPerPaket', false)
        ->assertSee('\u0022'.$exam->id.'\u0022:['.$sudahDijadwalkan->id.']}', false);
});

test('halaman detail pendaftar menonaktifkan paket tes yang sudah dijadwalkan', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    $exam = buatPaketTesTerbit();
    $registration = buatPendaftaranTerverifikasi();

    PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
    ]);

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.registrations.show', $registration))
        ->assertOk()
        ->assertSee('— Sudah dijadwalkan');
});

test('panitia tidak dapat menjadwalkan banyak calon siswa melebihi sisa kuota harian', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    $exam = buatPaketTesTerbit();
    buatSoal($exam);

    $tanggal = now()->addDay()->startOfDay();
    isiKuotaHarian($exam, $tanggal, 29);

    $calonBaru = PpdbRegistration::factory()->count(2)->create([
        'status' => 'terverifikasi',
        'verified_at' => now(),
    ]);

    $response = $this->actingAs($panitia)->post(route('ppdb.manage.assignments.store'), [
        'ppdb_registration_ids' => $calonBaru->pluck('id')->all(),
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => $tanggal->copy()->setTime(9, 0)->format('Y-m-d\TH:i'),
        'dijadwalkan_selesai' => $tanggal->copy()->setTime(10, 0)->format('Y-m-d\TH:i'),
    ]);

    $response->assertSessionHasErrors('dijadwalkan_mulai');

    expect(session('errors')->first('dijadwalkan_mulai'))
        ->toContain('hanya tersisa 1 calon siswa')
        ->toContain('memilih 2 calon siswa baru')
        ->and(PpdbExamAssignment::whereIn('ppdb_registration_id', $calonBaru->pluck('id'))->count())->toBe(0);
});

test('halaman jadwal menyediakan pilihan semua calon siswa', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    PpdbRegistration::factory()->count(2)->terverifikasi()->create();
    buatPaketTesTerbit();

    $response = $this->actingAs($panitia)->get(route('ppdb.manage.assignments.index'));

    $response->assertOk()
        ->assertSee('Pilih Semua (2)')
        ->assertSee('name="ppdb_registration_ids[]"', false)
        ->assertSee('x-model.number="terpilih"', false)
        ->assertSeeInOrder(['name="ppdb_exam_id"', 'id="pemicu-calon-siswa"'], false);
});

test('panitia tidak dapat menolak pendaftaran yang sudah dijadwalkan tes', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    $registration = buatPendaftaranTerverifikasi();
    $exam = buatPaketTesTerbit();

    PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
    ]);

    $response = $this->actingAs($panitia)->post(route('ppdb.manage.registrations.reject', $registration), [
        'catatan_verifikasi' => 'Berkas tidak lengkap.',
    ]);

    $response->assertRedirect(route('ppdb.manage.registrations.show', $registration));
    $response->assertSessionHas('error');
    expect($registration->fresh()->status)->toBe('terverifikasi')
        ->and($registration->fresh()->catatan_verifikasi)->toBeNull();

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.registrations.show', $registration))
        ->assertOk()
        ->assertSee('Pendaftaran tidak dapat ditolak karena calon siswa sudah dijadwalkan tes.')
        ->assertSee('disabled>Tolak Pendaftaran</button>', false)
        ->assertDontSee(route('ppdb.manage.registrations.reject', $registration), false);
});

test('panitia tetap dapat menolak pendaftaran yang belum dijadwalkan tes', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    $registration = buatPendaftaranTerverifikasi();

    $this->actingAs($panitia)->post(route('ppdb.manage.registrations.reject', $registration), [
        'catatan_verifikasi' => 'Berkas tidak lengkap.',
    ])->assertRedirect(route('ppdb.manage.registrations.show', $registration));

    expect($registration->fresh()->status)->toBe('ditolak')
        ->and($registration->fresh()->catatan_verifikasi)->toBe('Berkas tidak lengkap.');
});

test('panitia tidak dapat menjadwalkan lebih dari 30 calon siswa pada hari yang sama', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    $exam = buatPaketTesTerbit();
    buatSoal($exam);

    $tanggal = now()->addDay()->startOfDay();
    isiKuotaHarian($exam, $tanggal);

    $calonBaru = PpdbRegistration::factory()->create([
        'status' => 'terverifikasi',
        'verified_at' => now(),
    ]);

    $response = $this->actingAs($panitia)->post(route('ppdb.manage.assignments.store'), [
        'ppdb_registration_id' => $calonBaru->id,
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => $tanggal->copy()->setTime(9, 0)->format('Y-m-d\TH:i'),
        'dijadwalkan_selesai' => $tanggal->copy()->setTime(10, 0)->format('Y-m-d\TH:i'),
    ]);

    $response->assertSessionHasErrors('dijadwalkan_mulai');

    expect(session('errors')->first('dijadwalkan_mulai'))->toContain('penuh')
        ->and(PpdbExamAssignment::where('ppdb_registration_id', $calonBaru->id)->exists())->toBeFalse();
});

test('panitia dapat menjadwalkan calon siswa pada hari lain saat kuota tanggal penuh', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    $exam = buatPaketTesTerbit();
    buatSoal($exam);

    $tanggalPenuh = now()->addDay()->startOfDay();
    isiKuotaHarian($exam, $tanggalPenuh);

    $calonBaru = PpdbRegistration::factory()->create([
        'status' => 'terverifikasi',
        'verified_at' => now(),
    ]);

    $tanggalLain = $tanggalPenuh->copy()->addDay();

    $response = $this->actingAs($panitia)->post(route('ppdb.manage.assignments.store'), [
        'ppdb_registration_id' => $calonBaru->id,
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => $tanggalLain->copy()->setTime(9, 0)->format('Y-m-d\TH:i'),
        'dijadwalkan_selesai' => $tanggalLain->copy()->setTime(10, 0)->format('Y-m-d\TH:i'),
    ]);

    $response->assertRedirect(route('ppdb.manage.assignments.index'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success');

    $this->assertDatabaseHas('ppdb_exam_assignments', [
        'ppdb_registration_id' => $calonBaru->id,
        'ppdb_exam_id' => $exam->id,
        'status' => 'terjadwal',
    ]);
});

test('halaman jadwal menampilkan kuota harian dan tanggal yang dapat dipilih', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    PpdbRegistration::factory()->terverifikasi()->create();
    buatPaketTesTerbit();

    $tanggal = now()->addDays(2)->startOfDay();

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.assignments.index', ['tanggal' => $tanggal->toDateString()]))
        ->assertOk()
        ->assertSee('Kuota Harian Tes')
        ->assertSee('0/30 calon siswa')
        ->assertSee('Form di bawah terisi otomatis', false)
        ->assertSee('data-persistent', false)
        ->assertSee('Pilih Tanggal')
        ->assertSee('value="'.$tanggal->toDateString().'T09:00"', false);
});

test('menu kelola ppdb menyediakan akses ke penjadwalan tes', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.registrations.index'))
        ->assertOk()
        ->assertSee('Menu Kelola PPDB')
        ->assertSee('Jadwal Tes')
        ->assertSee(route('ppdb.manage.assignments.index'), false);

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.assignments.index'))
        ->assertOk()
        ->assertSee('Kuota Harian Tes')
        ->assertSee('Maksimal 30 calon siswa per hari.')
        ->assertSee('Form di bawah terisi otomatis', false);

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.results.index'))
        ->assertOk()
        ->assertSee('Menu Kelola PPDB');
});

test('halaman hasil tes memuat tabel perangkingan secara server-side dari tertinggi ke terendah', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    $exam = buatPaketTesTerbit();

    $nilai = [
        'Nilai Tertinggi' => 95,
        'Nilai Sedang' => 80,
        'Nilai Terendah' => 60,
    ];

    foreach ($nilai as $nama => $skor) {
        $registration = PpdbRegistration::factory()->terverifikasi()->create([
            'nama_lengkap' => $nama,
        ]);

        PpdbExamAssignment::factory()->selesai($skor)->create([
            'ppdb_registration_id' => $registration->id,
            'ppdb_exam_id' => $exam->id,
        ]);
    }

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.results.index'))
        ->assertOk()
        ->assertSee('Peringkat')
        ->assertSee(route('ppdb.manage.results.datatable'), false)
        ->assertSee('Peserta Berperingkat');

    $response = $this->actingAs($panitia)
        ->getJson(route('ppdb.manage.results.datatable', [
            'draw' => 1,
            'start' => 0,
            'length' => 25,
            'order' => [
                ['column' => 0, 'dir' => 'asc'],
            ],
            'columns' => [
                ['data' => 'peringkat', 'name' => 'peringkat', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'nama_lengkap', 'name' => 'nama_lengkap', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'asal_sekolah', 'name' => 'asal_sekolah', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'jumlah_tes', 'name' => 'jumlah_tes', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'total_nilai', 'name' => 'total_nilai', 'searchable' => 'true', 'orderable' => 'true'],
                ['data' => 'status_kelulusan', 'name' => 'status_kelulusan', 'searchable' => 'true', 'orderable' => 'false'],
            ],
        ]))
        ->assertOk()
        ->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'data']);

    $response->assertJsonPath('recordsTotal', 3);

    $nama = array_map(
        fn (string $html): ?string => trim(strip_tags(explode("\n", $html)[0])),
        array_column($response->json('data'), 'nama_lengkap'),
    );
    $peringkat = array_column($response->json('data'), 'peringkat');

    expect($nama)->toBe(['Nilai Tertinggi', 'Nilai Sedang', 'Nilai Terendah']);

    foreach ($peringkat as $index => $badge) {
        expect($badge)->toContain('#'.($index + 1));
    }
});

test('rincian hasil per calon siswa menampilkan detail tes beserta nilainya', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    $registration = PpdbRegistration::factory()->terverifikasi()->create([
        'nama_lengkap' => 'Calon Siswa Rincian',
    ]);

    $examMatematika = PpdbExam::factory()->terbit()->create(['nama' => 'Tes Matematika']);
    $examIpa = PpdbExam::factory()->terbit()->create(['nama' => 'Tes IPA']);

    PpdbExamAssignment::factory()->selesai(85)->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $examMatematika->id,
    ]);
    PpdbExamAssignment::factory()->selesai(70)->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $examIpa->id,
    ]);

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.results.index', ['q' => 'Calon Siswa Rincian']))
        ->assertOk()
        ->assertSee('Rincian Hasil per Calon Siswa')
        ->assertSee('2 tes')
        ->assertSee('155,00')
        ->assertSee(route('ppdb.manage.results.student', $registration), false);

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.results.student', $registration))
        ->assertOk()
        ->assertSee('Detail Tes yang Diikuti')
        ->assertSeeInOrder(['Tes Matematika', 'Tes IPA'])
        ->assertSee('85,00')
        ->assertSee('70,00');
});

test('panitia dapat memilih tanggal tes secara bebas di luar ringkasan 14 hari', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    $registration = PpdbRegistration::factory()->terverifikasi()->create();
    $exam = buatPaketTesTerbit();
    buatSoal($exam);

    $tanggal = now()->addDays(40)->startOfDay();

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.assignments.index', ['tanggal' => $tanggal->toDateString()]))
        ->assertOk()
        ->assertSee('Pilih Tanggal Tes')
        ->assertSee('Dipilih: '.$tanggal->translatedFormat('d M Y'))
        ->assertSee('value="'.$tanggal->toDateString().'"', false)
        ->assertSee('value="'.$tanggal->toDateString().'T09:00"', false)
        ->assertSee('0/30 calon siswa');

    $this->actingAs($panitia)->post(route('ppdb.manage.assignments.store'), [
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => $tanggal->copy()->setTime(9, 0)->format('Y-m-d\TH:i'),
        'dijadwalkan_selesai' => $tanggal->copy()->setTime(10, 0)->format('Y-m-d\TH:i'),
    ])
        ->assertRedirect(route('ppdb.manage.assignments.index'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success');
});

test('pesan kuota penuh menyarankan tanggal setelah tanggal yang dipilih', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    $exam = buatPaketTesTerbit();
    buatSoal($exam);

    $tanggalPenuh = now()->addDays(20)->startOfDay();
    isiKuotaHarian($exam, $tanggalPenuh);

    $calonBaru = PpdbRegistration::factory()->create([
        'status' => 'terverifikasi',
        'verified_at' => now(),
    ]);

    $response = $this->actingAs($panitia)->post(route('ppdb.manage.assignments.store'), [
        'ppdb_registration_id' => $calonBaru->id,
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => $tanggalPenuh->copy()->setTime(9, 0)->format('Y-m-d\TH:i'),
        'dijadwalkan_selesai' => $tanggalPenuh->copy()->setTime(10, 0)->format('Y-m-d\TH:i'),
    ]);

    $response->assertSessionHasErrors('dijadwalkan_mulai');

    expect(session('errors')->first('dijadwalkan_mulai'))
        ->toContain($tanggalPenuh->copy()->addDay()->translatedFormat('d M Y'));
});

test('calon siswa terverifikasi dapat mengerjakan tes sesuai jadwal dan mendapat nilai otomatis', function () {
    $registration = buatPendaftaranTerverifikasi();
    $exam = buatPaketTesTerbit();
    $question = buatSoal($exam);

    $assignment = PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => now()->subMinutes(10),
        'dijadwalkan_selesai' => now()->addHour(),
        'status' => 'terjadwal',
    ]);

    $this->actingAs($registration->user)
        ->get(route('calon-siswa.exams.show', $assignment))
        ->assertOk()
        ->assertSee('Mulai Mengerjakan Tes');

    $this->actingAs($registration->user)
        ->post(route('calon-siswa.exams.start', $assignment))
        ->assertRedirect(route('calon-siswa.exams.work', $assignment));

    expect($assignment->fresh()->status)->toBe('berlangsung');

    $this->actingAs($registration->user)
        ->get(route('calon-siswa.exams.work', $assignment))
        ->assertOk()
        ->assertSee('Berapakah hasil dari 2 + 2?');

    $assignment->refresh();
    $labelBenar = app(PpdbExamService::class)->kunciTampilan($assignment, $question);

    $this->actingAs($registration->user)
        ->post(route('calon-siswa.exams.submit', $assignment), [
            'answers' => [$question->id => $labelBenar],
        ])
        ->assertRedirect(route('calon-siswa.exams.result', $assignment));

    $assignment->refresh();

    expect($assignment->status)->toBe('selesai');
    expect($assignment->nilai)->toBe(100.0);
    expect($assignment->jumlah_benar)->toBe(1);
    expect($assignment->jumlah_salah)->toBe(0);
    expect($assignment->lulus())->toBeTrue();
});

test('memulai tes mengaktifkan mode layar penuh dan halaman pengerjaan terkunci sampai jawaban dikumpulkan', function () {
    $registration = buatPendaftaranTerverifikasi();
    $exam = buatPaketTesTerbit();
    buatSoal($exam);

    $assignment = PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => now()->subMinutes(10),
        'dijadwalkan_selesai' => now()->addHour(),
        'status' => 'terjadwal',
    ]);

    $this->actingAs($registration->user)
        ->get(route('calon-siswa.exams.show', $assignment))
        ->assertOk()
        ->assertSee('id="startExamForm"', false)
        ->assertSee('requestFullscreen', false);

    $this->actingAs($registration->user)
        ->post(route('calon-siswa.exams.start', $assignment))
        ->assertRedirect(route('calon-siswa.exams.work', $assignment));

    $this->actingAs($registration->user)
        ->get(route('calon-siswa.exams.work', $assignment))
        ->assertOk()
        ->assertSee('id="examFullscreenGuard"', false)
        ->assertSee('Masuk Layar Penuh')
        ->assertSee('requestFullscreen', false)
        ->assertSee('fullscreenchange', false)
        ->assertSee('beforeunload', false)
        ->assertSee('exitFullscreen', false);
});

test('halaman pengerjaan tes menampilkan gambar soal yang diunggah', function () {
    Storage::fake('public');

    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);
    $exam = buatPaketTesTerbit();

    $this->actingAs($panitia)->post(route('ppdb.manage.questions.store', $exam), [
        'pertanyaan' => 'Perhatikan gambar berikut.',
        'pilihan' => ['A' => '1', 'B' => '2', 'C' => '3', 'D' => '4'],
        'jawaban_benar' => 'A',
        'skor' => 10,
        'urutan' => 1,
        'gambar' => UploadedFile::fake()->image('soal.png', 400, 300),
    ])->assertRedirect(route('ppdb.manage.exams.edit', $exam));

    $question = $exam->questions()->firstOrFail();

    expect($question->gambar_url)->not->toBeNull();
    Storage::disk('public')->assertExists($question->gambar_path);

    $registration = buatPendaftaranTerverifikasi();
    $assignment = PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => now()->subMinutes(10),
        'dijadwalkan_selesai' => now()->addHour(),
        'status' => 'berlangsung',
        'started_at' => now()->subMinute(),
    ]);

    $this->actingAs($registration->user)
        ->get(route('calon-siswa.exams.work', $assignment))
        ->assertOk()
        ->assertSee('exam-timer-wrapper', false)
        ->assertSee('data-exam-image-zoom', false)
        ->assertSee('examImageModal', false)
        ->assertSee('Perhatikan gambar berikut.')
        ->assertSee($question->gambar_url, false);
});

test('jawaban calon siswa tersimpan otomatis dan tetap terpilih setelah halaman di-refresh', function () {
    $registration = buatPendaftaranTerverifikasi();
    $exam = buatPaketTesTerbit();
    $question = buatSoal($exam);

    $assignment = PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => now()->subMinutes(10),
        'dijadwalkan_selesai' => now()->addHour(),
        'status' => 'berlangsung',
        'started_at' => now()->subMinute(),
    ]);

    $this->actingAs($registration->user)
        ->postJson(route('calon-siswa.exams.answers.save', $assignment), [
            'ppdb_question_id' => $question->id,
            'jawaban' => 'A',
        ])
        ->assertOk()
        ->assertJson(['saved' => true]);

    $this->assertDatabaseHas('ppdb_exam_answers', [
        'ppdb_exam_assignment_id' => $assignment->id,
        'ppdb_question_id' => $question->id,
        'jawaban' => 'A',
    ]);

    $this->actingAs($registration->user)
        ->get(route('calon-siswa.exams.work', $assignment))
        ->assertOk()
        ->assertSee('value="A" checked', false)
        ->assertSee('Jawaban disimpan otomatis saat dipilih.');

    $this->actingAs($registration->user)
        ->postJson(route('calon-siswa.exams.answers.save', $assignment), [
            'ppdb_question_id' => $question->id,
            'jawaban' => 'B',
        ])
        ->assertOk();

    $this->assertDatabaseHas('ppdb_exam_answers', [
        'ppdb_exam_assignment_id' => $assignment->id,
        'ppdb_question_id' => $question->id,
        'jawaban' => 'B',
    ]);
});

test('jawaban soal dari paket tes lain tidak dapat disimpan', function () {
    $registration = buatPendaftaranTerverifikasi();
    $exam = buatPaketTesTerbit();
    $soalLain = buatSoal(buatPaketTesTerbit());

    $assignment = PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => now()->subMinutes(10),
        'dijadwalkan_selesai' => now()->addHour(),
        'status' => 'berlangsung',
        'started_at' => now()->subMinute(),
    ]);

    $this->actingAs($registration->user)
        ->postJson(route('calon-siswa.exams.answers.save', $assignment), [
            'ppdb_question_id' => $soalLain->id,
            'jawaban' => 'A',
        ])
        ->assertStatus(422);

    $this->assertDatabaseMissing('ppdb_exam_answers', [
        'ppdb_exam_assignment_id' => $assignment->id,
        'ppdb_question_id' => $soalLain->id,
    ]);
});

test('panitia dapat mengatur opsi acak soal pada paket tes', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    $payload = [
        'nama' => 'Tes Akademik Gelombang 2',
        'mata_pelajaran' => 'Matematika',
        'durasi_menit' => 60,
        'nilai_minimal' => 70,
    ];

    $this->actingAs($panitia)
        ->post(route('ppdb.manage.exams.store'), [...$payload, 'acak_soal' => '0'])
        ->assertRedirect();

    $exam = PpdbExam::where('nama', 'Tes Akademik Gelombang 2')->firstOrFail();
    expect($exam->acak_soal)->toBeFalse();

    $this->actingAs($panitia)
        ->patch(route('ppdb.manage.exams.update', $exam), [...$payload, 'acak_soal' => '1'])
        ->assertRedirect(route('ppdb.manage.exams.edit', $exam));

    expect($exam->fresh()->acak_soal)->toBeTrue();

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.exams.edit', $exam))
        ->assertOk()
        ->assertSee('Acak urutan nomor soal dan pilihan jawaban untuk setiap calon siswa');
});

test('setiap calon siswa mendapat token dan urutan pilihan jawaban berbeda saat tes dimulai', function () {
    $exam = buatPaketTesTerbit();

    $questions = collect(range(1, 5))->map(fn (int $nomor): PpdbQuestion => PpdbQuestion::factory()->create([
        'ppdb_exam_id' => $exam->id,
        'pertanyaan' => 'Soal nomor '.$nomor,
        'pilihan' => [
            'A' => 'Opsi A soal '.$nomor,
            'B' => 'Opsi B soal '.$nomor,
            'C' => 'Opsi C soal '.$nomor,
            'D' => 'Opsi D soal '.$nomor,
        ],
        'jawaban_benar' => 'A',
        'urutan' => $nomor,
    ]));

    $registrations = PpdbRegistration::factory()->count(2)->create([
        'status' => 'terverifikasi',
        'verified_at' => now(),
    ]);

    $assignments = $registrations->map(fn (PpdbRegistration $registration): PpdbExamAssignment => PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => now()->subMinutes(10),
        'dijadwalkan_selesai' => now()->addHour(),
        'status' => 'terjadwal',
    ]));

    foreach ($registrations as $index => $registration) {
        $assignment = $assignments[$index];

        $this->actingAs($registration->user)
            ->post(route('calon-siswa.exams.start', $assignment))
            ->assertRedirect(route('calon-siswa.exams.work', $assignment));

        $assignment->refresh();

        expect($assignment->token_soal)->not->toBeEmpty();
        expect($assignment->urutan_pilihan)->toHaveCount(5);
        expect($assignment->urutan_soal)->toHaveCount(5);

        $idSoalTerurut = $assignment->urutan_soal;
        sort($idSoalTerurut);
        $idSoalAsli = $questions->pluck('id')->map(fn ($id): int => (int) $id)->all();
        sort($idSoalAsli);

        expect($idSoalTerurut)->toBe($idSoalAsli);

        foreach ($questions as $question) {
            $urutan = $assignment->urutan_pilihan[$question->id]
                ?? $assignment->urutan_pilihan[(string) $question->id]
                ?? null;

            expect($urutan)->toBeArray();

            $terurut = $urutan;
            sort($terurut);

            expect($terurut)->toBe(['A', 'B', 'C', 'D']);
        }
    }

    $pertama = $assignments[0]->fresh();
    $kedua = $assignments[1]->fresh();

    expect($pertama->token_soal)->not->toBe($kedua->token_soal);
    expect($pertama->urutan_soal)->not->toBe($kedua->urutan_soal);

    foreach ($questions as $question) {
        $urutanPertama = $pertama->urutan_pilihan[$question->id];
        $urutanKedua = $kedua->urutan_pilihan[$question->id];

        foreach ($urutanPertama as $posisi => $kunci) {
            expect($urutanKedua[$posisi])->not->toBe($kunci);
        }
    }

    $pertanyaanTampil = collect($pertama->urutan_soal)
        ->map(fn (int $id): string => $questions->firstWhere('id', $id)->pertanyaan)
        ->all();

    $teksPilihanTampil = collect($pertama->urutan_soal)->flatMap(function (int $id) use ($questions, $pertama): array {
        $question = $questions->firstWhere('id', $id);
        $urutan = $pertama->urutan_pilihan[$question->id];

        return collect($urutan)
            ->map(fn (string $kunci): string => $question->pilihan[$kunci])
            ->all();
    })->all();

    $this->actingAs($registrations[0]->user)
        ->get(route('calon-siswa.exams.work', $assignments[0]))
        ->assertOk()
        ->assertSeeInOrder($pertanyaanTampil)
        ->assertSeeInOrder($teksPilihanTampil);

    expect($assignments[0]->fresh()->urutan_pilihan)->toBe($pertama->urutan_pilihan)
        ->and($assignments[0]->fresh()->urutan_soal)->toBe($pertama->urutan_soal);

    $jawabanBenarTampil = $questions->mapWithKeys(function (PpdbQuestion $question) use ($pertama): array {
        $urutan = $pertama->urutan_pilihan[$question->id];
        $posisi = array_search($question->jawaban_benar, $urutan, true);

        return [$question->id => PpdbQuestion::LABEL_PILIHAN[$posisi]];
    })->all();

    $this->actingAs($registrations[0]->user)
        ->post(route('calon-siswa.exams.submit', $assignments[0]), ['answers' => $jawabanBenarTampil])
        ->assertRedirect(route('calon-siswa.exams.result', $assignments[0]));

    expect($assignments[0]->fresh()->nilai)->toBe(100.0)
        ->and($assignments[0]->fresh()->jumlah_benar)->toBe(5)
        ->and($assignments[0]->fresh()->jumlah_salah)->toBe(0);

    $jawabanBenarUrutTampil = collect($pertama->urutan_soal)
        ->map(fn (int $id): string => $jawabanBenarTampil[$id])
        ->all();

    $this->actingAs($registrations[0]->user)
        ->get(route('calon-siswa.exams.result', $assignments[0]))
        ->assertOk()
        ->assertSeeInOrder($pertanyaanTampil)
        ->assertSeeInOrder($jawabanBenarUrutTampil);
});

test('urutan nomor soal setiap calon siswa berbeda dan tetap sama saat halaman dimuat ulang', function () {
    $exam = buatPaketTesTerbit();
    $questions = collect(range(1, 6))->map(fn (int $nomor): PpdbQuestion => PpdbQuestion::factory()->create([
        'ppdb_exam_id' => $exam->id,
        'pertanyaan' => 'Soal nomor '.$nomor,
        'pilihan' => ['A' => 'A'.$nomor, 'B' => 'B'.$nomor, 'C' => 'C'.$nomor, 'D' => 'D'.$nomor],
        'jawaban_benar' => 'A',
        'urutan' => $nomor,
    ]));

    $registrations = PpdbRegistration::factory()->count(4)->create([
        'status' => 'terverifikasi',
        'verified_at' => now(),
    ]);

    $assignments = $registrations->map(fn (PpdbRegistration $registration): PpdbExamAssignment => PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => now()->subMinutes(10),
        'dijadwalkan_selesai' => now()->addHour(),
        'status' => 'terjadwal',
    ]));

    foreach ($registrations as $index => $registration) {
        $assignment = $assignments[$index];

        $this->actingAs($registration->user)
            ->post(route('calon-siswa.exams.start', $assignment))
            ->assertRedirect(route('calon-siswa.exams.work', $assignment));

        $this->actingAs($registration->user)
            ->get(route('calon-siswa.exams.work', $assignment))
            ->assertOk();
    }

    $urutanSoal = $assignments
        ->map(fn (PpdbExamAssignment $assignment): array => $assignment->fresh()->urutan_soal)
        ->all();

    foreach ($urutanSoal as $urutan) {
        expect($urutan)->toHaveCount(6);

        $terurut = $urutan;
        sort($terurut);
        $idSoal = $questions->pluck('id')->map(fn ($id): int => (int) $id)->all();
        sort($idSoal);

        expect($terurut)->toBe($idSoal);
    }

    expect(collect($urutanSoal)->map(fn (array $urutan): string => implode(',', $urutan))->unique())->toHaveCount(4);

    foreach ($assignments as $assignment) {
        $awal = $assignment->fresh()->urutan_soal;

        $this->actingAs($assignment->registration->user)
            ->get(route('calon-siswa.exams.work', $assignment))
            ->assertOk();

        expect($assignment->fresh()->urutan_soal)->toBe($awal);
    }
});

test('jawaban yang dipilih berdasarkan urutan pilihan acak tersimpan dan dinilai dengan benar', function () {
    $registration = buatPendaftaranTerverifikasi();
    $exam = buatPaketTesTerbit();
    $question = buatSoal($exam);

    $assignment = PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => now()->subMinutes(10),
        'dijadwalkan_selesai' => now()->addHour(),
        'status' => 'terjadwal',
    ]);

    $this->actingAs($registration->user)
        ->post(route('calon-siswa.exams.start', $assignment))
        ->assertRedirect(route('calon-siswa.exams.work', $assignment));

    $assignment->refresh();
    $urutan = $assignment->urutan_pilihan[$question->id];
    $posisiBenar = array_search($question->jawaban_benar, $urutan, true);
    $posisiSalah = $posisiBenar === 0 ? 1 : 0;
    $labelSalah = PpdbQuestion::LABEL_PILIHAN[$posisiSalah];
    $labelBenar = PpdbQuestion::LABEL_PILIHAN[$posisiBenar];

    $this->actingAs($registration->user)
        ->postJson(route('calon-siswa.exams.answers.save', $assignment), [
            'ppdb_question_id' => $question->id,
            'jawaban' => $labelSalah,
        ])
        ->assertOk()
        ->assertJson(['saved' => true]);

    $this->assertDatabaseHas('ppdb_exam_answers', [
        'ppdb_exam_assignment_id' => $assignment->id,
        'ppdb_question_id' => $question->id,
        'jawaban' => $labelSalah,
    ]);

    $this->actingAs($registration->user)
        ->get(route('calon-siswa.exams.work', $assignment))
        ->assertOk()
        ->assertSee('value="'.$labelSalah.'" checked', false);

    $this->actingAs($registration->user)
        ->post(route('calon-siswa.exams.submit', $assignment), [
            'answers' => [$question->id => $labelBenar],
        ])
        ->assertRedirect(route('calon-siswa.exams.result', $assignment));

    $assignment->refresh();

    expect($assignment->nilai)->toBe(100.0)
        ->and($assignment->jumlah_benar)->toBe(1)
        ->and($assignment->jumlah_salah)->toBe(0);

    $this->assertDatabaseHas('ppdb_exam_answers', [
        'ppdb_exam_assignment_id' => $assignment->id,
        'ppdb_question_id' => $question->id,
        'jawaban' => $labelBenar,
        'is_benar' => true,
        'skor_didapat' => 10,
    ]);

    $this->actingAs($registration->user)
        ->get(route('calon-siswa.exams.result', $assignment))
        ->assertOk()
        ->assertSee($labelBenar);
});

test('paket tes dengan pengacakan pilihan nonaktif menampilkan urutan pilihan dari panitia', function () {
    $registration = buatPendaftaranTerverifikasi();
    $exam = PpdbExam::factory()->terbit()->create(['acak_soal' => false]);

    collect(range(1, 3))->each(fn (int $nomor) => PpdbQuestion::factory()->create([
        'ppdb_exam_id' => $exam->id,
        'pertanyaan' => 'Soal urut '.$nomor,
        'pilihan' => [
            'A' => 'Pilihan A soal '.$nomor,
            'B' => 'Pilihan B soal '.$nomor,
            'C' => 'Pilihan C soal '.$nomor,
            'D' => 'Pilihan D soal '.$nomor,
        ],
        'jawaban_benar' => 'A',
        'urutan' => $nomor,
    ]));

    $assignment = PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => now()->subMinutes(10),
        'dijadwalkan_selesai' => now()->addHour(),
        'status' => 'terjadwal',
    ]);

    $this->actingAs($registration->user)
        ->post(route('calon-siswa.exams.start', $assignment))
        ->assertRedirect(route('calon-siswa.exams.work', $assignment));

    expect($assignment->fresh()->urutan_pilihan)->toBeNull()
        ->and($assignment->fresh()->urutan_soal)->toBeNull();

    $this->actingAs($registration->user)
        ->get(route('calon-siswa.exams.work', $assignment))
        ->assertOk()
        ->assertSeeInOrder([
            'Soal urut 1', 'Pilihan A soal 1', 'Pilihan B soal 1', 'Pilihan C soal 1', 'Pilihan D soal 1',
            'Soal urut 2', 'Pilihan A soal 2', 'Pilihan B soal 2', 'Pilihan C soal 2', 'Pilihan D soal 2',
            'Soal urut 3', 'Pilihan A soal 3', 'Pilihan B soal 3', 'Pilihan C soal 3', 'Pilihan D soal 3',
        ]);
});

test('zona waktu aplikasi mengikuti WIB agar jadwal tes tidak meleset', function () {
    expect(config('app.timezone'))->toBe('Asia/Jakarta');
});

test('dashboard calon siswa menampilkan tombol mulai saat jadwal tes sudah dimulai', function () {
    $registration = buatPendaftaranTerverifikasi();
    $exam = buatPaketTesTerbit();
    buatSoal($exam);

    PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => now()->subMinutes(10),
        'dijadwalkan_selesai' => now()->addHour(),
        'status' => 'terjadwal',
    ]);

    $this->actingAs($registration->user)
        ->get(route('calon-siswa.dashboard'))
        ->assertOk()
        ->assertSee('Siap Dikerjakan')
        ->assertSee('Mulai Mengerjakan');

    $this->actingAs($registration->user)
        ->get(route('calon-siswa.exams.index'))
        ->assertOk()
        ->assertSee('Siap Dikerjakan')
        ->assertSee('Mulai');
});

test('calon siswa tidak dapat memulai tes sebelum jadwal dimulai', function () {
    $registration = buatPendaftaranTerverifikasi();
    $exam = buatPaketTesTerbit();
    buatSoal($exam);

    $assignment = PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => now()->addHour(),
        'dijadwalkan_selesai' => now()->addHours(2),
        'status' => 'terjadwal',
    ]);

    $this->actingAs($registration->user)
        ->get(route('calon-siswa.exams.show', $assignment))
        ->assertOk()
        ->assertSee('Tes belum dimulai');

    $response = $this->actingAs($registration->user)
        ->post(route('calon-siswa.exams.start', $assignment));

    $response->assertRedirect(route('calon-siswa.exams.show', $assignment));
    $response->assertSessionHas('error');
    expect($assignment->fresh()->status)->toBe('terjadwal');
});

test('calon siswa tidak dapat mengakses jadwal tes milik calon siswa lain', function () {
    $pemilik = buatPendaftaranTerverifikasi();
    $lain = buatPendaftaranTerverifikasi();
    $exam = buatPaketTesTerbit();
    buatSoal($exam);

    $assignment = PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $pemilik->id,
        'ppdb_exam_id' => $exam->id,
    ]);

    $this->actingAs($lain->user)
        ->get(route('calon-siswa.exams.show', $assignment))
        ->assertForbidden();
});

test('calon siswa yang belum terverifikasi tidak dapat mengerjakan tes', function () {
    $registration = PpdbRegistration::factory()->create();
    $exam = buatPaketTesTerbit();
    buatSoal($exam);

    $assignment = PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => now()->subMinutes(10),
        'dijadwalkan_selesai' => now()->addHour(),
    ]);

    $this->actingAs($registration->user)
        ->get(route('calon-siswa.exams.show', $assignment))
        ->assertOk()
        ->assertSee('Pendaftaran Anda belum diverifikasi');

    $this->actingAs($registration->user)
        ->post(route('calon-siswa.exams.start', $assignment))
        ->assertRedirect(route('calon-siswa.exams.show', $assignment));

    expect($assignment->fresh()->status)->toBe('terjadwal');
});

test('halaman publik PPDB dapat diakses tanpa login', function () {
    $this->get(route('ppdb.landing'))
        ->assertOk()
        ->assertSee('PPDB MTsN 3 Mojokerto')
        ->assertDontSee('PPDB CoreSys Matsanega')
        ->assertSee('Penerimaan Peserta Didik Baru');

    $this->get(route('ppdb.register'))
        ->assertOk()
        ->assertSee('Formulir Pendaftaran Calon Siswa');
});

test('formulir pendaftaran menampilkan input usia yang disabled dan terhitung dari tanggal lahir', function () {
    $response = $this->get(route('ppdb.register'));

    $response->assertOk()
        ->assertSee('id="usia"', false)
        ->assertSee('name="usia"', false)
        ->assertSee('disabled', false)
        ->assertSee('hitungUsia', false)
        ->assertSee("getElementById('tanggal_lahir')", false);
});

test('halaman publik PPDB menampilkan perangkingan live score akumulasi nilai', function () {
    $examPertama = buatPaketTesTerbit();
    $examKedua = PpdbExam::factory()->terbit()->create();

    $nilaiTinggi = PpdbRegistration::factory()->terverifikasi()->create([
        'nama_lengkap' => 'Akumulasi Tertinggi',
        'asal_sekolah' => 'SD Negeri Mojokerto 1',
    ]);
    $nilaiRendah = PpdbRegistration::factory()->terverifikasi()->create([
        'nama_lengkap' => 'Akumulasi Terendah',
        'asal_sekolah' => 'SD Negeri Mojokerto 2',
    ]);

    PpdbExamAssignment::factory()->selesai(90)->create([
        'ppdb_registration_id' => $nilaiTinggi->id,
        'ppdb_exam_id' => $examPertama->id,
    ]);
    PpdbExamAssignment::factory()->selesai(80)->create([
        'ppdb_registration_id' => $nilaiTinggi->id,
        'ppdb_exam_id' => $examKedua->id,
    ]);
    PpdbExamAssignment::factory()->selesai(60)->create([
        'ppdb_registration_id' => $nilaiRendah->id,
        'ppdb_exam_id' => $examPertama->id,
    ]);

    $this->get(route('ppdb.landing'))
        ->assertOk()
        ->assertSee('Live Score PPDB')
        ->assertSee('Cari calon siswa')
        ->assertSee('id="live-score-search"', false)
        ->assertSeeInOrder(['Akumulasi Tertinggi', 'Akumulasi Terendah'])
        ->assertSee('170,00')
        ->assertSee('Asal Sekolah')
        ->assertSee('SD Negeri Mojokerto 1')
        ->assertSee('SD Negeri Mojokerto 2');

    $this->getJson(route('ppdb.live-score'))
        ->assertOk()
        ->assertJsonPath('scores.0.nama_lengkap', 'Akumulasi Tertinggi')
        ->assertJsonPath('scores.0.total_nilai', 170)
        ->assertJsonPath('scores.0.jumlah_tes', 2)
        ->assertJsonPath('scores.0.asal_sekolah', 'SD Negeri Mojokerto 1')
        ->assertJsonPath('scores.1.nama_lengkap', 'Akumulasi Terendah')
        ->assertJsonPath('scores.1.total_nilai', 60)
        ->assertJsonPath('scores.1.asal_sekolah', 'SD Negeri Mojokerto 2');
});

test('panitia dapat mengatur kuota dan menetapkan kelulusan berdasarkan peringkat akumulasi', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    LandingPage::factory()->create([
        'ppdb_status' => 'buka',
        'ppdb_kuota' => null,
    ]);

    $examPertama = buatPaketTesTerbit();
    $examKedua = PpdbExam::factory()->terbit()->create();

    $peringkatSatu = PpdbRegistration::factory()->terverifikasi()->create(['nama_lengkap' => 'Peringkat Satu']);
    $peringkatDua = PpdbRegistration::factory()->terverifikasi()->create(['nama_lengkap' => 'Peringkat Dua']);
    $peringkatTiga = PpdbRegistration::factory()->terverifikasi()->create(['nama_lengkap' => 'Peringkat Tiga']);

    PpdbExamAssignment::factory()->selesai(90)->create([
        'ppdb_registration_id' => $peringkatSatu->id,
        'ppdb_exam_id' => $examPertama->id,
    ]);
    PpdbExamAssignment::factory()->selesai(80)->create([
        'ppdb_registration_id' => $peringkatSatu->id,
        'ppdb_exam_id' => $examKedua->id,
    ]);
    PpdbExamAssignment::factory()->selesai(80)->create([
        'ppdb_registration_id' => $peringkatDua->id,
        'ppdb_exam_id' => $examPertama->id,
    ]);
    PpdbExamAssignment::factory()->selesai(60)->create([
        'ppdb_registration_id' => $peringkatTiga->id,
        'ppdb_exam_id' => $examPertama->id,
    ]);

    $this->actingAs($panitia)
        ->patch(route('ppdb.manage.results.kuota'), ['kuota' => 2])
        ->assertRedirect()
        ->assertSessionHasNoErrors();

    expect(LandingPage::query()->first()->ppdb_kuota)->toBe(2);

    $this->actingAs($panitia)
        ->post(route('ppdb.manage.results.kelulusan'))
        ->assertRedirect()
        ->assertSessionHas('success');

    expect($peringkatSatu->fresh()->status_kelulusan)->toBe('lolos')
        ->and($peringkatSatu->fresh()->peringkat_kelulusan)->toBe(1)
        ->and($peringkatDua->fresh()->status_kelulusan)->toBe('lolos')
        ->and($peringkatDua->fresh()->peringkat_kelulusan)->toBe(2)
        ->and($peringkatTiga->fresh()->status_kelulusan)->toBe('tidak_lolos')
        ->and($peringkatTiga->fresh()->peringkat_kelulusan)->toBe(3);

    $landing = LandingPage::query()->first();
    expect($landing->ppdb_status)->toBe('tutup')
        ->and($landing->ppdb_kelulusan_ditetapkan_at)->not->toBeNull();
});

test('panitia dapat menjadwalkan pengumuman kelulusan ppdb', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    LandingPage::factory()->create([
        'ppdb_status' => 'tutup',
        'ppdb_kuota' => 1,
    ]);

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.results.index'))
        ->assertOk()
        ->assertSee('Tanggal &amp; Jam Pengumuman Kelulusan', false);

    $this->actingAs($panitia)
        ->patch(route('ppdb.manage.results.pengumuman'), [
            'pengumuman_at' => '2026-12-31T10:00',
        ])
        ->assertRedirect()
        ->assertSessionHas('success')
        ->assertSessionHasNoErrors();

    $pengumuman = LandingPage::query()->first()->ppdb_pengumuman_kelulusan_pada;

    expect($pengumuman)->not->toBeNull()
        ->and($pengumuman->format('Y-m-d H:i'))->toBe('2026-12-31 10:00');
});

test('banner lolos dan tombol daftar ulang baru tampil setelah tanggal pengumuman', function () {
    LandingPage::factory()->create([
        'ppdb_status' => 'tutup',
        'ppdb_kuota' => 1,
        'ppdb_pengumuman_kelulusan_pada' => now()->addDay(),
    ]);

    $registration = PpdbRegistration::factory()->terverifikasi()->create([
        'status_kelulusan' => 'lolos',
        'peringkat_kelulusan' => 1,
    ]);
    PpdbExamAssignment::factory()->selesai()->create([
        'ppdb_registration_id' => $registration->id,
    ]);

    $this->actingAs($registration->user)
        ->get(route('calon-siswa.dashboard'))
        ->assertOk()
        ->assertSee('Hasil kelulusan belum diumumkan')
        ->assertDontSee('Selamat, Anda dinyatakan LOLOS PPDB')
        ->assertDontSee('Daftar Ulang Sekarang')
        ->assertDontSee(route('calon-siswa.daftar-ulang.create'), false);

    LandingPage::query()->first()->update([
        'ppdb_pengumuman_kelulusan_pada' => now()->subMinute(),
    ]);

    $this->actingAs($registration->user)
        ->get(route('calon-siswa.dashboard'))
        ->assertOk()
        ->assertSee('Selamat, Anda dinyatakan LOLOS PPDB')
        ->assertSee('Daftar Ulang Sekarang')
        ->assertSee(route('calon-siswa.daftar-ulang.create'), false)
        ->assertDontSee('Hasil kelulusan belum diumumkan');
});

test('kelulusan ppdb ditetapkan otomatis saat pendaftaran ditutup', function () {
    LandingPage::factory()->ppdbTutup()->create(['ppdb_kuota' => 1]);
    $exam = buatPaketTesTerbit();

    $lolos = PpdbRegistration::factory()->terverifikasi()->create(['nama_lengkap' => 'Nilai Teratas']);
    $tidakLolos = PpdbRegistration::factory()->terverifikasi()->create(['nama_lengkap' => 'Nilai Bawah']);

    PpdbExamAssignment::factory()->selesai(95)->create([
        'ppdb_registration_id' => $lolos->id,
        'ppdb_exam_id' => $exam->id,
    ]);
    PpdbExamAssignment::factory()->selesai(40)->create([
        'ppdb_registration_id' => $tidakLolos->id,
        'ppdb_exam_id' => $exam->id,
    ]);

    $this->artisan('ppdb:tetapkan-kelulusan')->assertSuccessful();

    expect($lolos->fresh()->status_kelulusan)->toBe('lolos')
        ->and($tidakLolos->fresh()->status_kelulusan)->toBe('tidak_lolos')
        ->and(LandingPage::query()->first()->ppdb_kelulusan_ditetapkan_at)->not->toBeNull();
});

test('kelulusan ppdb ditetapkan otomatis saat jadwal pengumuman tiba', function () {
    LandingPage::factory()->create([
        'ppdb_status' => 'buka',
        'ppdb_kuota' => 1,
        'ppdb_pengumuman_kelulusan_pada' => now()->subMinute(),
    ]);
    $exam = buatPaketTesTerbit();

    $lolos = PpdbRegistration::factory()->terverifikasi()->create(['nama_lengkap' => 'Nilai Teratas']);
    $tidakLolos = PpdbRegistration::factory()->terverifikasi()->create(['nama_lengkap' => 'Nilai Bawah']);

    PpdbExamAssignment::factory()->selesai(95)->create([
        'ppdb_registration_id' => $lolos->id,
        'ppdb_exam_id' => $exam->id,
    ]);
    PpdbExamAssignment::factory()->selesai(40)->create([
        'ppdb_registration_id' => $tidakLolos->id,
        'ppdb_exam_id' => $exam->id,
    ]);

    $this->get(route('ppdb.landing'))->assertOk();

    expect($lolos->fresh()->status_kelulusan)->toBe('lolos')
        ->and($lolos->fresh()->peringkat_kelulusan)->toBe(1)
        ->and($tidakLolos->fresh()->status_kelulusan)->toBe('tidak_lolos')
        ->and($tidakLolos->fresh()->peringkat_kelulusan)->toBe(2)
        ->and(LandingPage::query()->first()->ppdb_status)->toBe('tutup');

    $this->getJson(route('ppdb.live-score'))
        ->assertOk()
        ->assertJsonPath('sudah_diumumkan', true)
        ->assertJsonPath('scores.0.nama_lengkap', 'Nilai Teratas')
        ->assertJsonPath('scores.0.status_kelulusan', 'lolos')
        ->assertJsonPath('scores.1.status_kelulusan', 'tidak_lolos');
});

test('kelulusan otomatis menunggu jadwal tes yang belum selesai', function () {
    LandingPage::factory()->ppdbTutup()->create([
        'ppdb_kuota' => 1,
        'ppdb_pengumuman_kelulusan_pada' => now()->subMinute(),
    ]);
    $exam = buatPaketTesTerbit();

    $nilaiRendah = PpdbRegistration::factory()->terverifikasi()->create(['nama_lengkap' => 'Nilai Rendah']);
    $nilaiTinggi = PpdbRegistration::factory()->terverifikasi()->create(['nama_lengkap' => 'Nilai Tinggi']);

    PpdbExamAssignment::factory()->selesai(10)->create([
        'ppdb_registration_id' => $nilaiRendah->id,
        'ppdb_exam_id' => $exam->id,
    ]);

    $belumSelesai = PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $nilaiTinggi->id,
        'ppdb_exam_id' => $exam->id,
        'dijadwalkan_mulai' => now()->addHour(),
        'dijadwalkan_selesai' => now()->addHours(2),
        'status' => 'terjadwal',
    ]);

    $this->getJson(route('ppdb.live-score'))
        ->assertOk()
        ->assertJsonPath('scores.0.status_kelulusan', null);

    expect(LandingPage::query()->first()->ppdb_kelulusan_ditetapkan_at)->toBeNull();

    $belumSelesai->update([
        'status' => 'selesai',
        'started_at' => now()->subMinutes(30),
        'finished_at' => now(),
        'nilai' => 95,
    ]);

    $this->getJson(route('ppdb.live-score'))
        ->assertOk()
        ->assertJsonPath('scores.0.nama_lengkap', 'Nilai Tinggi')
        ->assertJsonPath('scores.0.status_kelulusan', 'lolos')
        ->assertJsonPath('scores.1.nama_lengkap', 'Nilai Rendah')
        ->assertJsonPath('scores.1.status_kelulusan', 'tidak_lolos');

    expect(LandingPage::query()->first()->ppdb_kelulusan_ditetapkan_at)->not->toBeNull();
});

test('nilai tes baru setelah penetapan memperbarui peringkat dan status kelulusan live score', function () {
    $waktuTetap = now()->subHour();

    LandingPage::factory()->create([
        'ppdb_status' => 'tutup',
        'ppdb_kuota' => 1,
        'ppdb_kelulusan_ditetapkan_at' => $waktuTetap,
        'ppdb_pengumuman_kelulusan_pada' => $waktuTetap,
    ]);
    $exam = buatPaketTesTerbit();

    $nilaiLama = PpdbRegistration::factory()->terverifikasi()->create([
        'nama_lengkap' => 'Nilai Lama',
        'status_kelulusan' => 'lolos',
        'peringkat_kelulusan' => 1,
        'nilai_akumulasi' => 10,
    ]);
    $nilaiBaru = PpdbRegistration::factory()->terverifikasi()->create([
        'nama_lengkap' => 'Nilai Baru',
        'status_kelulusan' => 'tidak_lolos',
    ]);

    PpdbExamAssignment::factory()->selesai(10)->create([
        'ppdb_registration_id' => $nilaiLama->id,
        'ppdb_exam_id' => $exam->id,
        'finished_at' => now()->subHours(2),
    ]);
    PpdbExamAssignment::factory()->selesai(95)->create([
        'ppdb_registration_id' => $nilaiBaru->id,
        'ppdb_exam_id' => $exam->id,
        'finished_at' => now()->subMinutes(5),
    ]);

    $this->getJson(route('ppdb.live-score'))
        ->assertOk()
        ->assertJsonPath('scores.0.nama_lengkap', 'Nilai Baru')
        ->assertJsonPath('scores.0.peringkat', 1)
        ->assertJsonPath('scores.0.status_kelulusan', 'lolos')
        ->assertJsonPath('scores.1.nama_lengkap', 'Nilai Lama')
        ->assertJsonPath('scores.1.peringkat', 2)
        ->assertJsonPath('scores.1.status_kelulusan', 'tidak_lolos');

    expect($nilaiBaru->fresh()->status_kelulusan)->toBe('lolos')
        ->and($nilaiBaru->fresh()->peringkat_kelulusan)->toBe(1)
        ->and($nilaiLama->fresh()->status_kelulusan)->toBe('tidak_lolos')
        ->and($nilaiLama->fresh()->peringkat_kelulusan)->toBe(2);
});

test('halaman hasil panitia menetapkan kelulusan otomatis setelah jadwal pengumuman', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    LandingPage::factory()->create([
        'ppdb_status' => 'buka',
        'ppdb_kuota' => 1,
        'ppdb_pengumuman_kelulusan_pada' => now()->subMinute(),
    ]);
    $exam = buatPaketTesTerbit();

    $lolos = PpdbRegistration::factory()->terverifikasi()->create(['nama_lengkap' => 'Nilai Teratas']);
    $tidakLolos = PpdbRegistration::factory()->terverifikasi()->create(['nama_lengkap' => 'Nilai Bawah']);

    PpdbExamAssignment::factory()->selesai(95)->create([
        'ppdb_registration_id' => $lolos->id,
        'ppdb_exam_id' => $exam->id,
    ]);
    PpdbExamAssignment::factory()->selesai(40)->create([
        'ppdb_registration_id' => $tidakLolos->id,
        'ppdb_exam_id' => $exam->id,
    ]);

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.results.index'))
        ->assertOk()
        ->assertSee('Ditetapkan')
        ->assertSeeInOrder(['Nilai Teratas', 'Nilai Bawah'])
        ->assertDontSee('Hitung Ulang Kelulusan')
        ->assertDontSee(route('ppdb.manage.results.kelulusan'), false);

    expect($lolos->fresh()->status_kelulusan)->toBe('lolos')
        ->and($tidakLolos->fresh()->status_kelulusan)->toBe('tidak_lolos');
});

test('kelulusan tidak ditetapkan otomatis jika belum ada hasil tes', function () {
    LandingPage::factory()->create([
        'ppdb_status' => 'buka',
        'ppdb_kuota' => 1,
        'ppdb_pengumuman_kelulusan_pada' => now()->subMinute(),
    ]);

    $registration = PpdbRegistration::factory()->terverifikasi()->create();

    $this->get(route('ppdb.landing'))->assertOk();

    expect($registration->fresh()->status_kelulusan)->toBeNull()
        ->and(LandingPage::query()->first()->ppdb_kelulusan_ditetapkan_at)->toBeNull();
});

test('seluruh halaman pengelolaan PPDB dapat dibuka panitia', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    $registration = buatPendaftaranTerverifikasi();
    $exam = buatPaketTesTerbit();
    $question = buatSoal($exam);

    $assignment = PpdbExamAssignment::factory()->selesai()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
    ]);

    $assignment->answers()->create([
        'ppdb_question_id' => $question->id,
        'jawaban' => 'A',
        'is_benar' => true,
        'skor_didapat' => 10,
    ]);

    $routes = [
        'ppdb.manage.registrations.index',
        'ppdb.manage.exams.index',
        'ppdb.manage.exams.create',
        'ppdb.manage.assignments.index',
        'ppdb.manage.results.index',
    ];

    foreach ($routes as $route) {
        $this->actingAs($panitia)->get(route($route))->assertOk();
    }

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.registrations.show', $registration))
        ->assertOk();
    $this->actingAs($panitia)
        ->get(route('ppdb.manage.exams.edit', $exam))
        ->assertOk();
    $this->actingAs($panitia)
        ->get(route('ppdb.manage.results.show', $assignment))
        ->assertOk();
    $this->actingAs($registration->user)
        ->get(route('calon-siswa.exams.index'))
        ->assertOk();
});

test('admin dapat membuka halaman penunjukan panitia PPDB', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.ppdb-committees.index'))
        ->assertOk()
        ->assertSee('Panitia PPDB');
});

test('menu verifikasi kelulusan tampil di navigasi kelola ppdb dan dapat diakses panitia', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    LandingPage::factory()->create(['ppdb_status' => 'tutup', 'ppdb_kuota' => 1]);

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.results.index'))
        ->assertOk()
        ->assertSee('Verifikasi Kelulusan')
        ->assertSee(route('ppdb.manage.graduation-verifications.index'), false);

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.graduation-verifications.index'))
        ->assertOk()
        ->assertSee('Verifikasi Kelulusan PPDB')
        ->assertSee('Belum ada calon siswa yang berstatus lolos.');
});

test('halaman verifikasi kelulusan hanya menampilkan calon siswa yang lolos', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    LandingPage::factory()->create(['ppdb_status' => 'tutup', 'ppdb_kuota' => 2]);

    $lolos = PpdbRegistration::factory()->lolos(1)->create(['nama_lengkap' => 'Siswa Lolos']);
    PpdbRegistration::factory()->terverifikasi()->create([
        'nama_lengkap' => 'Siswa Tidak Lolos',
        'status_kelulusan' => 'tidak_lolos',
        'peringkat_kelulusan' => 5,
    ]);
    PpdbRegistration::factory()->terverifikasi()->create(['nama_lengkap' => 'Siswa Biasa']);

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.graduation-verifications.index'))
        ->assertOk()
        ->assertSee('Siswa Lolos')
        ->assertDontSee('Siswa Tidak Lolos')
        ->assertDontSee('Siswa Biasa');

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.graduation-verifications.show', $lolos))
        ->assertOk()
        ->assertSee('Belum Daftar Ulang');
});

test('calon siswa yang lolos melihat tombol daftar ulang di dashboard', function () {
    LandingPage::factory()->create(['ppdb_status' => 'tutup', 'ppdb_kuota' => 1]);

    $lolos = PpdbRegistration::factory()->lolos(1)->create();
    PpdbExamAssignment::factory()->selesai()->create([
        'ppdb_registration_id' => $lolos->id,
    ]);
    $tidakLolos = PpdbRegistration::factory()->terverifikasi()->create([
        'status_kelulusan' => 'tidak_lolos',
        'peringkat_kelulusan' => 2,
    ]);
    $belumDitetapkan = PpdbRegistration::factory()->terverifikasi()->create();

    $this->actingAs($lolos->user)
        ->get(route('calon-siswa.dashboard'))
        ->assertOk()
        ->assertSee('Daftar Ulang Sekarang')
        ->assertSee(route('calon-siswa.daftar-ulang.create'), false);

    $this->actingAs($tidakLolos->user)
        ->get(route('calon-siswa.dashboard'))
        ->assertOk()
        ->assertDontSee('Daftar Ulang Sekarang');

    $this->actingAs($belumDitetapkan->user)
        ->get(route('calon-siswa.dashboard'))
        ->assertOk()
        ->assertDontSee('Daftar Ulang Sekarang');
});

test('alert hasil kelulusan tidak tampil jika calon siswa belum mengerjakan tes', function () {
    LandingPage::factory()->create([
        'ppdb_status' => 'tutup',
        'ppdb_kuota' => 1,
        'ppdb_pengumuman_kelulusan_pada' => now()->subMinute(),
    ]);

    $registration = PpdbRegistration::factory()->terverifikasi()->create([
        'status_kelulusan' => 'lolos',
        'peringkat_kelulusan' => 1,
    ]);

    PpdbExamAssignment::factory()->create([
        'ppdb_registration_id' => $registration->id,
        'dijadwalkan_mulai' => now()->subMinutes(10),
        'dijadwalkan_selesai' => now()->addHour(),
        'status' => 'berlangsung',
        'started_at' => now()->subMinute(),
    ]);

    $this->actingAs($registration->user)
        ->get(route('calon-siswa.dashboard'))
        ->assertOk()
        ->assertDontSee('Selamat, Anda dinyatakan LOLOS PPDB')
        ->assertDontSee('Daftar Ulang Sekarang');
});

test('hasil tidak lolos tetap disembunyikan sampai jadwal pengumuman tiba', function () {
    LandingPage::factory()->create([
        'ppdb_status' => 'tutup',
        'ppdb_kuota' => 1,
        'ppdb_kelulusan_ditetapkan_at' => now()->subMinute(),
        'ppdb_pengumuman_kelulusan_pada' => now()->addDay(),
    ]);

    $tidakLolos = PpdbRegistration::factory()->terverifikasi()->create([
        'status_kelulusan' => 'tidak_lolos',
        'peringkat_kelulusan' => 2,
    ]);
    PpdbExamAssignment::factory()->selesai()->create([
        'ppdb_registration_id' => $tidakLolos->id,
    ]);

    $this->actingAs($tidakLolos->user)
        ->get(route('calon-siswa.dashboard'))
        ->assertOk()
        ->assertSee('Hasil kelulusan belum diumumkan')
        ->assertDontSee('Anda dinyatakan belum lolos PPDB');

    LandingPage::query()->first()->update([
        'ppdb_pengumuman_kelulusan_pada' => now()->subMinute(),
    ]);

    $this->actingAs($tidakLolos->user)
        ->get(route('calon-siswa.dashboard'))
        ->assertOk()
        ->assertSee('Anda dinyatakan belum lolos PPDB')
        ->assertDontSee('Hasil kelulusan belum diumumkan');
});

test('calon siswa yang lolos dapat mengirim daftar ulang', function () {
    Storage::fake('public');

    LandingPage::factory()->create([
        'ppdb_status' => 'tutup',
        'ppdb_kuota' => 1,
        'ppdb_daftar_ulang_info' => 'Bawa berkas asli.',
        'ppdb_daftar_ulang_mulai' => now()->subDay(),
        'ppdb_daftar_ulang_selesai' => now()->addDay(),
    ]);

    $lolos = PpdbRegistration::factory()->lolos(1)->create();

    $this->actingAs($lolos->user)
        ->get(route('calon-siswa.daftar-ulang.create'))
        ->assertOk()
        ->assertSee('Informasi Daftar Ulang')
        ->assertSee('Foto 4x6')
        ->assertSee('NPSN : 20582223')
        ->assertSee('Jl. Pendidikan No.2 Sumbertebu, Kec. Bangsal, Kab. Mojokerto 621381')
        ->assertSee('images/logo-mtsn-3.png', false)
        ->assertSee('images/logo-kemenag.png', false)
        ->assertSee('Kirim Daftar Ulang');

    $this->actingAs($lolos->user)
        ->post(route('calon-siswa.daftar-ulang.store'), [
            'nama_lengkap' => $lolos->nama_lengkap,
            'nisn' => $lolos->nisn,
            'jenis_kelamin' => $lolos->jenis_kelamin,
            'agama' => 'Islam',
            'alamat' => 'Alamat Baru No. 1',
            'no_hp' => '081234567890',
            'asal_sekolah' => $lolos->asal_sekolah,
            'nama_ayah' => 'Ayah Baru',
            'nama_ibu' => 'Ibu Baru',
            'no_hp_ortu' => '081234567899',
            'foto' => UploadedFile::fake()->image('foto.jpg', 400, 600),
        ])
        ->assertRedirect(route('calon-siswa.daftar-ulang.create'))
        ->assertSessionHas('success');

    $segar = $lolos->fresh();

    expect($segar->status)->toBe('daftar_ulang')
        ->and($segar->daftar_ulang_at)->not->toBeNull()
        ->and($segar->alamat)->toBe('Alamat Baru No. 1')
        ->and($segar->nama_ayah)->toBe('Ayah Baru')
        ->and($segar->foto_path)->not->toBeNull()
        ->and($segar->foto_url)->not->toBeNull()
        ->and($segar->sudahDaftarUlang())->toBeTrue();

    Storage::disk('public')->assertExists($segar->foto_path);

    $this->actingAs($lolos->user)
        ->post(route('calon-siswa.daftar-ulang.store'), [
            'nama_lengkap' => $lolos->nama_lengkap,
            'jenis_kelamin' => 'L',
            'agama' => 'Islam',
            'alamat' => 'Alamat Lain',
            'no_hp' => '081234567890',
            'asal_sekolah' => $lolos->asal_sekolah,
            'nama_ayah' => 'Ayah',
            'nama_ibu' => 'Ibu',
            'no_hp_ortu' => '081234567899',
            'foto' => UploadedFile::fake()->image('foto.jpg', 400, 600),
        ])
        ->assertSessionHas('error');

    expect($lolos->fresh()->alamat)->toBe('Alamat Baru No. 1');
});

test('calon siswa mendapat pesan error saat dokumen pendukung melebihi 3 MB', function () {
    Storage::fake('public');

    LandingPage::factory()->create([
        'ppdb_status' => 'tutup',
        'ppdb_kuota' => 1,
        'ppdb_daftar_ulang_mulai' => now()->subDay(),
        'ppdb_daftar_ulang_selesai' => now()->addDay(),
    ]);

    $lolos = PpdbRegistration::factory()->lolos(1)->create([
        'foto_path' => 'ppdb/foto/lama.jpg',
    ]);

    $this->actingAs($lolos->user)
        ->from(route('calon-siswa.daftar-ulang.create'))
        ->post(route('calon-siswa.daftar-ulang.store'), [
            'nama_lengkap' => $lolos->nama_lengkap,
            'nisn' => $lolos->nisn,
            'jenis_kelamin' => $lolos->jenis_kelamin,
            'agama' => 'Islam',
            'alamat' => 'Alamat Baru No. 1',
            'no_hp' => '081234567890',
            'asal_sekolah' => $lolos->asal_sekolah,
            'nama_ayah' => 'Ayah Baru',
            'nama_ibu' => 'Ibu Baru',
            'no_hp_ortu' => '081234567899',
            'kk' => UploadedFile::fake()->create('kk.pdf', 3073, 'application/pdf'),
        ])
        ->assertRedirect(route('calon-siswa.daftar-ulang.create'))
        ->assertSessionHasErrors('kk');

    expect($lolos->fresh()->kk_path)->toBeNull();
});

test('upload daftar ulang yang melebihi post_max_size dikembalikan ke formulir dengan pesan error', function () {
    LandingPage::factory()->create([
        'ppdb_status' => 'tutup',
        'ppdb_kuota' => 1,
        'ppdb_daftar_ulang_mulai' => now()->subDay(),
        'ppdb_daftar_ulang_selesai' => now()->addDay(),
    ]);

    $lolos = PpdbRegistration::factory()->lolos(1)->create();

    $this->actingAs($lolos->user)
        ->withServerVariables(['CONTENT_LENGTH' => 17 * 1024 * 1024])
        ->post(route('calon-siswa.daftar-ulang.store'))
        ->assertRedirect(route('calon-siswa.daftar-ulang.create').'?upload_error=1');

    $this->withServerVariables([]);

    $this->actingAs($lolos->user)
        ->get(route('calon-siswa.daftar-ulang.create', ['upload_error' => 1]))
        ->assertOk()
        ->assertSee('Upload Gagal')
        ->assertSee('Ukuran total file yang diunggah terlalu besar.');
});

test('calon siswa tidak dapat daftar ulang di luar periode daftar ulang', function () {
    LandingPage::factory()->create([
        'ppdb_status' => 'tutup',
        'ppdb_kuota' => 1,
        'ppdb_daftar_ulang_mulai' => now()->addDay(),
    ]);

    $lolos = PpdbRegistration::factory()->lolos(1)->create();

    $this->actingAs($lolos->user)
        ->get(route('calon-siswa.daftar-ulang.create'))
        ->assertOk()
        ->assertSee('Belum Dibuka')
        ->assertDontSee('Kirim Daftar Ulang');

    $this->actingAs($lolos->user)
        ->post(route('calon-siswa.daftar-ulang.store'), [
            'nama_lengkap' => $lolos->nama_lengkap,
            'jenis_kelamin' => 'L',
            'agama' => 'Islam',
            'alamat' => 'Alamat',
            'no_hp' => '081234567890',
            'asal_sekolah' => $lolos->asal_sekolah,
            'nama_ayah' => 'Ayah',
            'nama_ibu' => 'Ibu',
            'no_hp_ortu' => '081234567899',
            'foto' => UploadedFile::fake()->image('foto.jpg', 400, 600),
        ])
        ->assertSessionHas('error');

    expect($lolos->fresh()->status)->toBe('terverifikasi');
});

test('panitia dapat memverifikasi kelulusan calon siswa yang sudah daftar ulang', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    LandingPage::factory()->create(['ppdb_status' => 'tutup', 'ppdb_kuota' => 1]);

    $lolos = PpdbRegistration::factory()->lolos(1)->daftarUlang()->create();

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.graduation-verifications.index'))
        ->assertOk()
        ->assertSee('Menunggu Verifikasi');

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.graduation-verifications.show', $lolos))
        ->assertOk()
        ->assertSee('Verifikasi Kelulusan')
        ->assertSee('Calon siswa telah daftar ulang')
        ->assertSee('data-persistent', false);

    $this->actingAs($panitia)
        ->post(route('ppdb.manage.graduation-verifications.verify', $lolos))
        ->assertRedirect(route('ppdb.manage.graduation-verifications.show', $lolos))
        ->assertSessionHas('success');

    $segar = $lolos->fresh();

    expect($segar->kelulusanSudahDiverifikasi())->toBeTrue()
        ->and($segar->kelulusan_diverifikasi_by)->toBe($panitia->id);

    $this->actingAs($panitia)
        ->post(route('ppdb.manage.graduation-verifications.verify', $lolos))
        ->assertSessionHas('error');
});

test('verifikasi kelulusan mengubah akun calon siswa menjadi siswa tanpa membuat akun baru', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    LandingPage::factory()->create(['ppdb_status' => 'tutup', 'ppdb_kuota' => 1]);

    $lolos = PpdbRegistration::factory()->lolos(1)->daftarUlang()->create([
        'nama_lengkap' => 'Aisyah Putri',
        'nisn' => '0099887766',
        'nik' => '3516010101010002',
        'jenis_kelamin' => 'P',
        'tempat_lahir' => 'Mojokerto',
        'tanggal_lahir' => '2012-02-02',
        'agama' => 'Islam',
        'alamat' => 'Jl. Pendidikan No. 2',
        'no_hp' => '081234567891',
        'nama_ayah' => 'Ahmad',
        'pekerjaan_ayah' => 'Petani',
        'nama_ibu' => 'Siti',
        'pekerjaan_ibu' => 'Ibu Rumah Tangga',
        'no_hp_ortu' => '081234567892',
        'foto_path' => 'ppdb/foto/foto.jpg',
    ]);

    $user = $lolos->user;
    $jumlahUser = User::count();
    $passwordLama = $user->getAuthPassword();

    $this->actingAs($panitia)
        ->post(route('ppdb.manage.graduation-verifications.verify', $lolos))
        ->assertRedirect(route('ppdb.manage.graduation-verifications.show', $lolos))
        ->assertSessionHas('success');

    $user->refresh();
    $profile = $user->studentProfile;

    expect(User::count())->toBe($jumlahUser)
        ->and($user->role)->toBe('siswa')
        ->and($user->getAuthPassword())->toBe($passwordLama)
        ->and($profile)->not->toBeNull()
        ->and($profile->user_id)->toBe($user->id)
        ->and($profile->nis)->toMatch('/^\d{6}$/')
        ->and($profile->nisn)->toBe('0099887766')
        ->and($profile->nik)->toBe('3516010101010002')
        ->and($profile->nama_lengkap)->toBe('Aisyah Putri')
        ->and($profile->jenis_kelamin)->toBe('P')
        ->and($profile->tanggal_lahir->toDateString())->toBe('2012-02-02')
        ->and($profile->alamat)->toBe('Jl. Pendidikan No. 2')
        ->and($profile->foto_path)->toBe('ppdb/foto/foto.jpg')
        ->and($profile->status)->toBe('aktif');

    $this->actingAs($user)
        ->get(route('siswa.dashboard'))
        ->assertOk()
        ->assertSee('Aisyah Putri');
});

test('calon siswa yang belum diverifikasi atau tidak lolos tetap berstatus calon siswa', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    LandingPage::factory()->create(['ppdb_status' => 'tutup', 'ppdb_kuota' => 1]);

    $menunggu = PpdbRegistration::factory()->lolos(1)->daftarUlang()->create();
    $belumDaftarUlang = PpdbRegistration::factory()->lolos(2)->create();
    $tidakLolos = PpdbRegistration::factory()->terverifikasi()->create([
        'status' => 'daftar_ulang',
        'daftar_ulang_at' => now(),
        'status_kelulusan' => 'tidak_lolos',
    ]);

    $this->actingAs($panitia)
        ->post(route('ppdb.manage.graduation-verifications.verify', $tidakLolos))
        ->assertSessionHas('error');

    $this->actingAs($panitia)
        ->post(route('ppdb.manage.graduation-verifications.reject', $menunggu), [
            'alasan_penolakan_kelulusan' => 'Perlu perbaikan data.',
        ])
        ->assertSessionHas('success');

    expect($menunggu->user->fresh()->role)->toBe('calon_siswa')
        ->and($menunggu->user->fresh()->studentProfile)->toBeNull()
        ->and($belumDaftarUlang->user->fresh()->role)->toBe('calon_siswa')
        ->and($belumDaftarUlang->user->fresh()->studentProfile)->toBeNull()
        ->and($tidakLolos->user->fresh()->role)->toBe('calon_siswa')
        ->and($tidakLolos->user->fresh()->studentProfile)->toBeNull();
});

test('membatalkan verifikasi kelulusan mengembalikan akun menjadi calon siswa', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    LandingPage::factory()->create(['ppdb_status' => 'tutup', 'ppdb_kuota' => 1]);

    $lolos = PpdbRegistration::factory()->lolos(1)->daftarUlang()->create();
    $user = $lolos->user;

    $this->actingAs($panitia)
        ->post(route('ppdb.manage.graduation-verifications.verify', $lolos))
        ->assertSessionHas('success');

    expect($user->fresh()->role)->toBe('siswa')
        ->and($user->fresh()->studentProfile)->not->toBeNull();

    $this->actingAs($panitia)
        ->post(route('ppdb.manage.graduation-verifications.reset', $lolos))
        ->assertSessionHas('success');

    $user->refresh();

    expect($user->role)->toBe('calon_siswa')
        ->and($user->studentProfile)->toBeNull();
});

test('admin dapat mereset seluruh data PPDB kecuali calon siswa yang sudah jadi siswa', function () {
    $admin = User::factory()->admin()->create();

    $landing = LandingPage::factory()->create([
        'ppdb_status' => 'tutup',
        'ppdb_kuota' => 10,
        'ppdb_kelulusan_ditetapkan_at' => now(),
        'ppdb_pengumuman_kelulusan_pada' => now(),
    ]);

    // Data yang harus dihapus
    $exam = buatPaketTesTerbit();
    $question = buatSoal($exam);
    $calonSiswaUser = User::factory()->calonSiswa()->create();
    $registration = PpdbRegistration::factory()->create(['user_id' => $calonSiswaUser->id]);
    $assignment = PpdbExamAssignment::factory()->selesai()->create([
        'ppdb_registration_id' => $registration->id,
        'ppdb_exam_id' => $exam->id,
    ]);
    $assignment->answers()->create([
        'ppdb_question_id' => $question->id,
        'jawaban' => 'A',
        'is_benar' => true,
    ]);

    // Data yang harus dipertahankan (user siswa tetap ada, tapi registrasi PPDB-nya dihapus)
    $siswaUser = User::factory()->siswa()->create();
    $conversionService = app(PpdbStudentConversionService::class);
    $regSiswa = PpdbRegistration::factory()->lolos(1)->daftarUlang()->create();
    $conversionService->convert($regSiswa); // Ini bikin user.role jadi 'siswa'

    $this->actingAs($admin)
        ->post(route('ppdb.manage.reset'), [
            'password' => 'password', // Password default dari UserFactory
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    // Verifikasi penghapusan
    $this->assertDatabaseMissing('users', ['id' => $calonSiswaUser->id]);
    $this->assertDatabaseMissing('ppdb_registrations', ['id' => $registration->id]);
    $this->assertDatabaseMissing('ppdb_exams', ['id' => $exam->id]);
    $this->assertDatabaseMissing('ppdb_questions', ['id' => $question->id]);
    $this->assertDatabaseMissing('ppdb_exam_assignments', ['id' => $assignment->id]);
    $this->assertDatabaseMissing('ppdb_exam_answers', ['ppdb_exam_assignment_id' => $assignment->id]);

    // Verifikasi registrasi siswa yang sudah diverifikasi juga dihapus
    $this->assertDatabaseMissing('ppdb_registrations', ['id' => $regSiswa->id]);

    // Verifikasi akun siswa tetap dipertahankan
    $this->assertDatabaseHas('users', ['id' => $siswaUser->id, 'role' => 'siswa']);
    $this->assertDatabaseHas('users', ['id' => $regSiswa->user_id, 'role' => 'siswa']);

    // Verifikasi LandingPage direset
    $landing->refresh();
    expect($landing->ppdb_kelulusan_ditetapkan_at)->toBeNull()
        ->and($landing->ppdb_pengumuman_kelulusan_pada)->toBeNull();
});

test('sinkronisasi mengubah akun calon siswa yang sudah diverifikasi menjadi siswa', function () {
    $lolos = PpdbRegistration::factory()->lolos(1)->daftarUlang()->create([
        'kelulusan_diverifikasi_by' => User::factory()->admin()->create()->id,
        'kelulusan_diverifikasi_at' => now(),
    ]);

    $user = $lolos->user;

    expect($user->role)->toBe('calon_siswa')
        ->and($user->studentProfile)->toBeNull();

    $jumlah = app(PpdbStudentConversionService::class)->syncVerified();

    $user->refresh();

    expect($jumlah)->toBe(1)
        ->and($user->role)->toBe('siswa')
        ->and($user->studentProfile)->not->toBeNull()
        ->and($user->studentProfile->user_id)->toBe($user->id);
});

test('panitia dapat mencetak detail data calon siswa dengan desain formulir daftar ulang', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    LandingPage::factory()->create(['ppdb_status' => 'tutup', 'ppdb_kuota' => 1]);

    $lolos = PpdbRegistration::factory()->lolos(1)->daftarUlang()->create([
        'nama_lengkap' => 'Aisyah Putri',
        'nisn' => '0099887766',
        'nik' => '3516010101010002',
        'jenis_kelamin' => 'P',
        'tempat_lahir' => 'Mojokerto',
        'tanggal_lahir' => '2012-02-02',
        'agama' => 'Islam',
        'alamat' => 'Jl. Pendidikan No. 2',
        'no_hp' => '081234567891',
        'asal_sekolah' => 'SD Negeri Mojokerto 1',
        'nama_ayah' => 'Ahmad',
        'pekerjaan_ayah' => 'Petani',
        'nama_ibu' => 'Siti',
        'pekerjaan_ibu' => 'Ibu Rumah Tangga',
        'no_hp_ortu' => '081234567892',
        'kk_path' => 'ppdb/dokumen/kk.pdf',
        'akta_lahir_path' => 'ppdb/dokumen/akta.png',
        'ktp_ortu_path' => null,
    ]);

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.graduation-verifications.show', $lolos))
        ->assertOk()
        ->assertSee(route('ppdb.manage.graduation-verifications.cetak', $lolos), false)
        ->assertSee('pdf-icon', false)
        ->assertSee('Cetak PDF');

    $this->travelTo(Carbon::parse('2026-12-23 10:30:00'));

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.graduation-verifications.cetak', $lolos))
        ->assertOk()
        ->assertSee('Formulir Daftar Ulang Penerimaan Peserta Didik Baru (PPDB)')
        ->assertSee('pdf-icon', false)
        ->assertSee('Cetak PDF')
        ->assertSee('window.print()', false)
        ->assertSee('size: 215mm 330mm', false)
        ->assertSee('@page', false)
        ->assertSee('min-height: 313mm', false)
        ->assertSee('footer-cetak', false)
        ->assertSee('Dicetak dari')
        ->assertSee('Sistem PPDB')
        ->assertSee('No. Pendaftaran: '.$lolos->nomor_pendaftaran)
        ->assertSee('Dicetak oleh:')
        ->assertSee($panitia->name)
        ->assertSee('23 Desember 2026, 10:30 WIB')
        ->assertSee($lolos->nomor_pendaftaran)
        ->assertSee('Aisyah Putri')
        ->assertSee('0099887766')
        ->assertSee('3516010101010002')
        ->assertSee('Perempuan')
        ->assertSee('Mojokerto')
        ->assertSee('02 Februari 2012')
        ->assertSee('SD Negeri Mojokerto 1')
        ->assertSee('081234567891')
        ->assertSee($lolos->user->email)
        ->assertSee('Jl. Pendidikan No. 2')
        ->assertSee('Ahmad')
        ->assertSee('Petani')
        ->assertSee('Siti')
        ->assertSee('Ibu Rumah Tangga')
        ->assertSee('081234567892')
        ->assertSee('Kartu Keluarga (KK)')
        ->assertSee('Akta Kelahiran')
        ->assertSee('KTP Kedua Orang Tua')
        ->assertSee('Sudah diunggah')
        ->assertSee('Belum diunggah')
        ->assertSee('Pernyataan')
        ->assertSee('Kepala Madrasah');
});

test('halaman cetak data calon siswa hanya dapat diakses panitia dan hanya untuk pendaftar lolos', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    $lolos = PpdbRegistration::factory()->lolos(1)->daftarUlang()->create();
    $tidakLolos = PpdbRegistration::factory()->terverifikasi()->create([
        'status_kelulusan' => 'tidak_lolos',
    ]);

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.graduation-verifications.cetak', $tidakLolos))
        ->assertNotFound();

    $this->actingAs(User::factory()->guru()->create())
        ->get(route('ppdb.manage.graduation-verifications.cetak', $lolos))
        ->assertForbidden();
});

test('detail verifikasi kelulusan menampilkan dokumen pendukung untuk di-preview verifikator', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    LandingPage::factory()->create(['ppdb_status' => 'tutup', 'ppdb_kuota' => 1]);

    $lolos = PpdbRegistration::factory()->lolos(1)->daftarUlang()->create([
        'kk_path' => 'ppdb/dokumen/kk.pdf',
        'akta_lahir_path' => 'ppdb/dokumen/akta.png',
        'ktp_ortu_path' => null,
    ]);

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.graduation-verifications.show', $lolos))
        ->assertOk()
        ->assertSee('Dokumen Pendukung')
        ->assertSee('Kartu Keluarga (KK)')
        ->assertSee('Akta Kelahiran')
        ->assertSee('KTP Kedua Orang Tua')
        ->assertSee('/storage/ppdb/dokumen/kk.pdf', false)
        ->assertSee('/storage/ppdb/dokumen/akta.png', false)
        ->assertSee('Preview')
        ->assertSee('Unduh')
        ->assertSee('Belum diunggah');
});

test('panitia tidak dapat memverifikasi kelulusan sebelum calon siswa daftar ulang', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    LandingPage::factory()->create(['ppdb_status' => 'tutup', 'ppdb_kuota' => 1]);

    $lolos = PpdbRegistration::factory()->lolos(1)->create();

    $this->actingAs($panitia)
        ->post(route('ppdb.manage.graduation-verifications.verify', $lolos))
        ->assertSessionHas('error');

    expect($lolos->fresh()->kelulusanSudahDiverifikasi())->toBeFalse();
});

test('panitia dapat membatalkan verifikasi kelulusan untuk diperiksa ulang', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    LandingPage::factory()->create(['ppdb_status' => 'tutup', 'ppdb_kuota' => 1]);

    $lolos = PpdbRegistration::factory()->lolos(1)->daftarUlang()->create([
        'kelulusan_diverifikasi_by' => $panitia->id,
        'kelulusan_diverifikasi_at' => now(),
    ]);

    $this->actingAs($panitia)
        ->post(route('ppdb.manage.graduation-verifications.reset', $lolos))
        ->assertRedirect(route('ppdb.manage.graduation-verifications.show', $lolos))
        ->assertSessionHas('success');

    expect($lolos->fresh()->kelulusanSudahDiverifikasi())->toBeFalse();
});

test('panitia dapat menolak kelulusan calon siswa yang sudah daftar ulang dengan alasan', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    LandingPage::factory()->create(['ppdb_status' => 'tutup', 'ppdb_kuota' => 1]);

    $lolos = PpdbRegistration::factory()->lolos(1)->daftarUlang()->create();

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.graduation-verifications.show', $lolos))
        ->assertOk()
        ->assertSee('Tolak/Perbaikan data')
        ->assertSee('btn-warning', false)
        ->assertSee('id="btn-tolak-kelulusan"', false)
        ->assertSee('name="alasan_penolakan_kelulusan"', false)
        ->assertSee('mx-0!', false)
        ->assertSee('max-w-full!', false)
        ->assertSee(route('ppdb.manage.graduation-verifications.reject', $lolos), false);

    $this->actingAs($panitia)
        ->post(route('ppdb.manage.graduation-verifications.reject', $lolos), [
            'alasan_penolakan_kelulusan' => 'Berkas daftar ulang tidak sesuai.',
        ])
        ->assertRedirect(route('ppdb.manage.graduation-verifications.show', $lolos))
        ->assertSessionHas('success');

    $segar = $lolos->fresh();

    expect($segar->status_kelulusan)->toBe('lolos')
        ->and($segar->alasan_penolakan_kelulusan)->toBe('Berkas daftar ulang tidak sesuai.')
        ->and($segar->kelulusan_ditolak_by)->toBe($panitia->id)
        ->and($segar->kelulusan_ditolak_at)->not->toBeNull()
        ->and($segar->kelulusanSudahDitolak())->toBeTrue()
        ->and($segar->kelulusanSudahDiverifikasi())->toBeFalse();

    $this->actingAs($panitia)
        ->post(route('ppdb.manage.graduation-verifications.reject', $lolos), [
            'alasan_penolakan_kelulusan' => 'Alasan lain.',
        ])
        ->assertSessionHas('error');

    expect($lolos->fresh()->alasan_penolakan_kelulusan)->toBe('Berkas daftar ulang tidak sesuai.');

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.graduation-verifications.index'))
        ->assertOk()
        ->assertSee($lolos->nama_lengkap)
        ->assertSee('Ditolak / Perbaikan Data');

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.graduation-verifications.index', ['status' => 'ditolak']))
        ->assertOk()
        ->assertSee($lolos->nama_lengkap);

    $this->actingAs($panitia)
        ->get(route('ppdb.manage.graduation-verifications.show', $lolos))
        ->assertOk()
        ->assertSee('Ditolak / Perbaikan Data')
        ->assertSee('Berkas daftar ulang tidak sesuai.');
});

test('panitia tidak dapat menolak kelulusan tanpa alasan penolakan', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    LandingPage::factory()->create(['ppdb_status' => 'tutup', 'ppdb_kuota' => 1]);

    $lolos = PpdbRegistration::factory()->lolos(1)->daftarUlang()->create();

    $this->actingAs($panitia)
        ->post(route('ppdb.manage.graduation-verifications.reject', $lolos), [
            'alasan_penolakan_kelulusan' => '',
        ])
        ->assertSessionHasErrors('alasan_penolakan_kelulusan');

    $segar = $lolos->fresh();

    expect($segar->status_kelulusan)->toBe('lolos')
        ->and($segar->kelulusanSudahDitolak())->toBeFalse();
});

test('calon siswa yang ditolak verifikasinya dapat memperbaiki data daftar ulang', function () {
    $panitia = User::factory()->guru()->create();
    PpdbCommittee::factory()->create(['user_id' => $panitia->id]);

    LandingPage::factory()->create([
        'ppdb_status' => 'tutup',
        'ppdb_kuota' => 1,
        'ppdb_daftar_ulang_info' => 'Bawa berkas asli.',
        'ppdb_daftar_ulang_mulai' => now()->subDay(),
        'ppdb_daftar_ulang_selesai' => now()->addDay(),
    ]);

    $lolos = PpdbRegistration::factory()->lolos(1)->daftarUlang()->create([
        'alamat' => 'Alamat Lama',
        'foto_path' => 'ppdb/foto/lama.jpg',
        'kk_path' => 'ppdb/dokumen/kk-lama.pdf',
        'alasan_penolakan_kelulusan' => 'Berkas daftar ulang tidak sesuai.',
        'kelulusan_ditolak_by' => $panitia->id,
        'kelulusan_ditolak_at' => now(),
    ]);
    PpdbExamAssignment::factory()->selesai()->create([
        'ppdb_registration_id' => $lolos->id,
    ]);

    $this->actingAs($lolos->user)
        ->get(route('calon-siswa.dashboard'))
        ->assertOk()
        ->assertSee('Perbaiki Data Daftar Ulang')
        ->assertSee('Berkas daftar ulang tidak sesuai.');

    $this->actingAs($lolos->user)
        ->get(route('calon-siswa.daftar-ulang.create'))
        ->assertOk()
        ->assertSee('Data Daftar Ulang Ditolak / Perlu Perbaikan')
        ->assertSee('Berkas daftar ulang tidak sesuai.')
        ->assertSee('Kirim Perbaikan Data');

    $this->actingAs($lolos->user)
        ->post(route('calon-siswa.daftar-ulang.store'), [
            'nama_lengkap' => $lolos->nama_lengkap,
            'nisn' => $lolos->nisn,
            'jenis_kelamin' => $lolos->jenis_kelamin,
            'agama' => 'Islam',
            'alamat' => 'Alamat Perbaikan No. 2',
            'no_hp' => '081234567890',
            'asal_sekolah' => $lolos->asal_sekolah,
            'nama_ayah' => 'Ayah Baru',
            'nama_ibu' => 'Ibu Baru',
            'no_hp_ortu' => '081234567899',
        ])
        ->assertRedirect(route('calon-siswa.daftar-ulang.create'))
        ->assertSessionHas('success');

    $segar = $lolos->fresh();

    expect($segar->alamat)->toBe('Alamat Perbaikan No. 2')
        ->and($segar->foto_path)->toBe('ppdb/foto/lama.jpg')
        ->and($segar->kk_path)->toBe('ppdb/dokumen/kk-lama.pdf')
        ->and($segar->status_kelulusan)->toBe('lolos')
        ->and($segar->alasan_penolakan_kelulusan)->toBeNull()
        ->and($segar->kelulusanSudahDitolak())->toBeFalse()
        ->and($segar->daftar_ulang_at)->not->toBeNull();

    $this->actingAs($lolos->user)
        ->get(route('calon-siswa.daftar-ulang.create'))
        ->assertOk()
        ->assertSee('Daftar Ulang Terkirim')
        ->assertDontSee('Kirim Perbaikan Data');

    $this->actingAs($panitia)
        ->post(route('ppdb.manage.graduation-verifications.verify', $lolos))
        ->assertRedirect(route('ppdb.manage.graduation-verifications.show', $lolos))
        ->assertSessionHas('success');

    expect($lolos->fresh()->kelulusanSudahDiverifikasi())->toBeTrue();
});

test('calon siswa yang tidak lolos tidak dapat mengakses halaman daftar ulang', function () {
    LandingPage::factory()->create(['ppdb_status' => 'tutup', 'ppdb_kuota' => 1]);

    $tidakLolos = PpdbRegistration::factory()->terverifikasi()->create([
        'status_kelulusan' => 'tidak_lolos',
        'peringkat_kelulusan' => 3,
    ]);

    $this->actingAs($tidakLolos->user)
        ->get(route('calon-siswa.daftar-ulang.create'))
        ->assertRedirect(route('calon-siswa.dashboard'))
        ->assertSessionHas('error');

    $this->actingAs(User::factory()->siswa()->create())
        ->get(route('calon-siswa.daftar-ulang.create'))
        ->assertForbidden();
});
