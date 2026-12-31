<?php

namespace App\Http\Controllers\Ppdb\Management;

use App\Http\Controllers\Controller;
use App\Models\PpdbExamAssignment;
use App\Models\PpdbRegistration;
use App\Services\PpdbExamService;
use App\Services\PpdbKelulusanService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ResultController extends Controller
{
    public function __construct(
        private readonly PpdbKelulusanService $kelulusanService,
        private readonly PpdbExamService $examService,
    ) {}

    /**
     * Daftar hasil tes akademik dan manajemen kelulusan.
     */
    public function index(Request $request): View
    {
        $this->kelulusanService->pastikanKelulusanDitetapkan();

        $students = PpdbRegistration::query()
            ->with(['examAssignments' => function ($query): void {
                $query->where('status', 'selesai')
                    ->with('exam')
                    ->orderBy('finished_at');
            }])
            ->whereHas('examAssignments', function ($query): void {
                $query->where('status', 'selesai');
            })
            ->when($request->filled('q'), function ($query) use ($request): void {
                $keyword = trim((string) $request->input('q'));

                $query->where(function ($sub) use ($keyword): void {
                    $sub->where('nama_lengkap', 'like', "%{$keyword}%")
                        ->orWhere('nomor_pendaftaran', 'like', "%{$keyword}%");
                });
            })
            ->withCount(['examAssignments as tes_selesai_count' => function ($query): void {
                $query->where('status', 'selesai');
            }])
            ->withSum(['examAssignments as total_nilai' => function ($query): void {
                $query->where('status', 'selesai');
            }], 'nilai')
            ->orderByDesc('total_nilai')
            ->orderBy('nama_lengkap')
            ->paginate(15)
            ->withQueryString();

        return view('ppdb.manage.results.index', [
            'students' => $students,
            'summary' => [
                'total' => PpdbExamAssignment::where('status', 'selesai')->count(),
            ],
            'pesertaBerperingkat' => PpdbRegistration::query()
                ->where('status', '!=', 'ditolak')
                ->whereHas('examAssignments', fn (Builder $query) => $query->where('status', 'selesai'))
                ->count(),
            'kelulusan' => $this->kelulusanService->ringkasan(),
        ]);
    }

    /**
     * Sumber data server-side untuk tabel perangkingan akumulasi nilai & kelulusan.
     */
    public function datatable(): JsonResponse
    {
        // Agregasi nilai & jumlah tes selesai per pendaftar (dipakai ulang sebagai derived table).
        $totals = function ($query): void {
            $query->from('ppdb_exam_assignments')
                ->select('ppdb_registration_id')
                ->selectRaw('SUM(nilai) as total_nilai')
                ->selectRaw('COUNT(*) as jumlah_tes')
                ->where('status', 'selesai')
                ->groupBy('ppdb_registration_id');
        };

        // Peringkat kompetisi per baris: 1 + jumlah peserta lain dengan total nilai lebih tinggi.
        $peringkat = DB::query()
            ->selectRaw('COUNT(*) + 1')
            ->fromSub(
                PpdbRegistration::query()
                    ->select('lebih_tinggi.total_nilai')
                    ->joinSub($totals, 'lebih_tinggi', 'lebih_tinggi.ppdb_registration_id', '=', 'ppdb_registrations.id')
                    ->where('ppdb_registrations.status', '!=', 'ditolak'),
                'lebih_tinggi',
            )
            ->whereColumn('lebih_tinggi.total_nilai', '>', 'peringkat_sumber.total_nilai');

        $query = PpdbRegistration::query()
            ->select([
                'ppdb_registrations.id',
                'ppdb_registrations.nomor_pendaftaran',
                'ppdb_registrations.nama_lengkap',
                'ppdb_registrations.asal_sekolah',
                'ppdb_registrations.peringkat_kelulusan',
                'ppdb_registrations.status_kelulusan',
                'peringkat_sumber.total_nilai',
                'peringkat_sumber.jumlah_tes',
            ])
            ->selectSub($peringkat, 'peringkat')
            ->joinSub($totals, 'peringkat_sumber', 'peringkat_sumber.ppdb_registration_id', '=', 'ppdb_registrations.id')
            ->where('ppdb_registrations.status', '!=', 'ditolak');

        return DataTables::eloquent($query)
            ->editColumn('peringkat', fn (PpdbRegistration $peserta): string => view('ppdb.manage.results.partials.peringkat', [
                'peringkat' => (int) $peserta->peringkat,
            ])->render())
            ->editColumn('nama_lengkap', fn (PpdbRegistration $peserta): string => view('ppdb.manage.results.partials.peserta', ['peserta' => $peserta])->render())
            ->editColumn('asal_sekolah', fn (PpdbRegistration $peserta): string => $peserta->asal_sekolah ?: '-')
            ->editColumn('jumlah_tes', fn (PpdbRegistration $peserta): string => ((int) $peserta->jumlah_tes).' tes')
            ->editColumn('total_nilai', fn (PpdbRegistration $peserta): string => number_format((float) ($peserta->total_nilai ?? 0), 2, ',', '.'))
            ->editColumn('status_kelulusan', fn (PpdbRegistration $peserta): string => view('ppdb.manage.results.partials.status-kelulusan', ['peserta' => $peserta])->render())
            ->filterColumn('nama_lengkap', function ($query, string $keyword): void {
                $query->where(function ($sub) use ($keyword): void {
                    $sub->where('nama_lengkap', 'like', "%{$keyword}%")
                        ->orWhere('nomor_pendaftaran', 'like', "%{$keyword}%");
                });
            })
            ->orderColumn('peringkat', function ($query, string $direction): void {
                // 'asc' pada kolom Peringkat berarti peringkat 1 dulu (nilai tertinggi di atas).
                $arahNilai = $direction === 'asc' ? 'desc' : 'asc';

                $query->orderByRaw("peringkat_sumber.total_nilai {$arahNilai}, ppdb_registrations.nama_lengkap asc");
            })
            ->rawColumns(['peringkat', 'nama_lengkap', 'status_kelulusan'])
            ->toJson();
    }

    /**
     * Simpan kuota PPDB untuk penetapan kelulusan.
     */
    public function simpanKuota(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kuota' => ['required', 'integer', 'min:1', 'max:100000'],
        ]);

        $this->kelulusanService->simpanKuota((int) $validated['kuota']);

        return back()->with('success', 'Kuota PPDB berhasil disimpan.');
    }

    /**
     * Simpan jadwal pengumuman kelulusan.
     */
    public function simpanPengumuman(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pengumuman_at' => ['required', 'date'],
        ]);

        $this->kelulusanService->simpanPengumuman($validated['pengumuman_at']);

        return back()->with('success', 'Jadwal pengumuman kelulusan berhasil disimpan.');
    }

    /**
     * Tetapkan status kelulusan berdasarkan peringkat akumulasi nilai.
     */
    public function tetapkanKelulusan(): RedirectResponse
    {
        if ($this->kelulusanService->kuota() === null) {
            return back()->with('error', 'Atur kuota PPDB terlebih dahulu sebelum menetapkan kelulusan.');
        }

        $jumlah = $this->kelulusanService->tetapkan();

        return back()->with(
            'success',
            "Kelulusan berhasil ditetapkan untuk {$jumlah} calon siswa yang memiliki nilai. Pendaftaran PPDB ditutup.",
        );
    }

    /**
     * Daftar tes yang diikuti calon siswa beserta masing-masing nilainya.
     */
    public function student(PpdbRegistration $registration): View
    {
        $registration->load(['examAssignments' => function ($query): void {
            $query->where('status', 'selesai')
                ->with('exam')
                ->orderBy('finished_at');
        }]);

        return view('ppdb.manage.results.student', compact('registration'));
    }

    /**
     * Detail jawaban dan nilai calon siswa.
     */
    public function show(PpdbExamAssignment $assignment): View
    {
        $assignment->load(['registration', 'exam', 'answers.question']);

        $posisiSoal = $assignment->exam?->questions()->pluck('id')->flip() ?? collect();
        $answers = $assignment->answers
            ->sortBy(fn ($answer): int => $posisiSoal[$answer->ppdb_question_id] ?? PHP_INT_MAX)
            ->values();

        $kunciTampilan = $answers->mapWithKeys(fn ($answer): array => [
            $answer->id => $answer->question
                ? $this->examService->kunciTampilan($assignment, $answer->question)
                : null,
        ]);

        return view('ppdb.manage.results.show', compact('assignment', 'answers', 'kunciTampilan'));
    }
}
