<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman profil
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update profil mahasiswa
     */
    public function update(
        ProfileUpdateRequest $request
    ): RedirectResponse {

        $user = $request->user();

        // Update data profil
        $user->name      = $request->name;
        $user->email     = $request->email;
        $user->nim       = $request->nim;
        $user->jurusan   = $request->jurusan;
        $user->semester  = $request->semester;
        $user->angkatan  = $request->angkatan;

        /**
         * Upload Foto Profil
         */
        if ($request->hasFile('foto')) {

            // hapus foto lama
            if (
                $user->foto &&
                Storage::disk('public')->exists($user->foto)
            ) {
                Storage::disk('public')
                    ->delete($user->foto);
            }

            // simpan foto baru
            $path = $request
                ->file('foto')
                ->store(
                    'foto-profil',
                    'public'
                );

            $user->foto = $path;
        }

        /**
         * Jika email berubah
         */
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route(
            'profile.edit'
        )->with(
            'success',
            'Profil berhasil diperbarui'
        );
    }

    /**
     * Hapus akun
     */
    public function destroy(
        Request $request
    ): RedirectResponse {

        $request->validateWithBag(
            'userDeletion',
            [
                'password' => [
                    'required',
                    'current_password',
                ],
            ]
        );

        $user = $request->user();

        // hapus foto profil jika ada
        if (
            $user->foto &&
            Storage::disk('public')->exists($user->foto)
        ) {
            Storage::disk('public')
                ->delete($user->foto);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}