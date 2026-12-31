<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\AuditLog;
use App\Models\EmployeeProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $user->load([
            'employeeProfile.classroomsAsWali',
            'studentProfile.currentEnrollment.classroom.waliKelas',
        ]);

        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->safe()->only(['name', 'email']));

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        // Update profil pegawai jika terkait
        if ($user->employeeProfile) {
            $user->employeeProfile->update([
                ...$request->safe()->only(['no_hp', 'alamat']),
                'nama_lengkap' => $this->nameWithoutTitles($user->name, $user->employeeProfile),
            ]);
        }

        // Update profil siswa jika terkait
        if ($user->studentProfile) {
            $user->studentProfile->update([
                ...$request->safe()->only(['no_hp', 'alamat', 'no_hp_ortu']),
                'nama_lengkap' => $user->name,
            ]);
        }

        AuditLog::catat('update_profile', $user, [
            'name' => $user->name,
            'email' => $user->email,
        ]);

        return Redirect::route('profile.edit')->with('success', 'Profil dan informasi akun Anda berhasil diperbarui.');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        AuditLog::catat('delete_account', $user);

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Ambil nama lengkap tanpa gelar agar tidak terjadi duplikasi gelar
     * saat nama akun disinkronkan ke profil pegawai.
     */
    private function nameWithoutTitles(string $name, EmployeeProfile $profile): string
    {
        $name = trim($name);

        foreach ([$profile->gelar_depan, $profile->gelar_belakang] as $title) {
            $title = trim((string) $title);

            if ($title === '') {
                continue;
            }

            $name = trim(str_ireplace($title, '', $name));
        }

        $name = trim($name, " \t\n\r\0\x0B,");

        return $name !== '' ? $name : trim((string) $profile->nama_lengkap);
    }
}
