<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PpdbCommitteeRequest;
use App\Models\AuditLog;
use App\Models\PpdbCommittee;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PpdbCommitteeController extends Controller
{
    /**
     * Daftar guru yang ditunjuk sebagai panitia PPDB.
     */
    public function index(): View
    {
        $committees = PpdbCommittee::query()
            ->with('user.employeeProfile')
            ->latest()
            ->get();

        $guru = User::query()
            ->where('role', 'guru')
            ->where('is_active', true)
            ->whereNotIn('id', $committees->pluck('user_id'))
            ->orderBy('name')
            ->get();

        return view('admin.ppdb-committees.index', [
            'committees' => $committees,
            'guru' => $guru,
        ]);
    }

    /**
     * Tunjuk guru sebagai panitia PPDB.
     */
    public function store(PpdbCommitteeRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $committee = PpdbCommittee::create([
            'user_id' => $data['user_id'],
            'jabatan' => $data['jabatan'] ?: 'Anggota',
            'is_active' => $request->boolean('is_active', true),
        ]);

        AuditLog::catat('create_ppdb_committee', $committee, [
            'user_id' => $committee->user_id,
            'jabatan' => $committee->jabatan,
        ]);

        return redirect()
            ->route('admin.ppdb-committees.index')
            ->with('success', 'Guru berhasil ditunjuk sebagai panitia PPDB.');
    }

    /**
     * Cabut penunjukan panitia PPDB.
     */
    public function destroy(PpdbCommittee $ppdbCommittee): RedirectResponse
    {
        $userId = $ppdbCommittee->user_id;
        $ppdbCommittee->delete();

        AuditLog::catat('delete_ppdb_committee', null, ['user_id' => $userId]);

        return redirect()
            ->route('admin.ppdb-committees.index')
            ->with('success', 'Penunjukan panitia PPDB dicabut.');
    }
}
