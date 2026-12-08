<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PrivateMediaUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'nama'           => ['nullable', 'string', 'max:255', 'regex:/^[^<>]+$/u'],
            'username'       => [
                'required',
                'string',
                'min:3',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'email'          => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'nomor_whatsapp' => 'nullable|string|max:20',
        ], [
            'nama.regex' => 'Nama tidak boleh mengandung karakter HTML (< atau >).',
        ]);

        if ($request->filled('nama')) {
            $user->name = trim((string) $request->nama);
        }
        $user->username = $request->username;
        if ($request->has('email')) {
            $user->email = $request->email;
        }
        if ($request->has('nomor_whatsapp')) {
            $user->nomor_whatsapp = $request->nomor_whatsapp;
        }
        $user->save();

        $user->load('unitKerja');

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui.',
            'data'    => $this->formatUser($user),
        ], 200);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password'     => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'new_password.min'       => 'Kata sandi baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['success' => false, 'message' => 'Password saat ini salah.'], 422);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        // Cabut token Sanctum lain (aman juga saat dipanggil dari WebMobileController guard web)
        $currentToken = method_exists($user, 'currentAccessToken') ? $user->currentAccessToken() : null;
        if ($currentToken && isset($currentToken->id)) {
            $user->tokens()->where('id', '!=', $currentToken->id)->delete();
        } else {
            $user->tokens()->delete();
        }

        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diganti.',
        ], 200);
    }

    public function updateFoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = $request->user();

        if ($user->foto_profil) {
            if (Storage::disk('local')->exists($user->foto_profil)) {
                Storage::disk('local')->delete($user->foto_profil);
            }
            if (Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }
        }

        $path = $request->file('foto')->store('foto-profil', 'local');

        $user->foto_profil = $path;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Foto profil berhasil diperbarui.',
            'data' => [
                'foto_profil' => $path,
                'foto_url'    => PrivateMediaUrl::make($path),
            ],
        ], 200);
    }

    private function formatUser($user)
    {
        return [
            'id'              => $user->id,
            'nik'             => $user->nik,
            'username'        => $user->username,
            'nama'            => $user->name,
            'email'           => $user->email,
            'nomor_whatsapp'  => $user->nomor_whatsapp,
            'unit_kerja'      => $user->unitKerja?->nama_unit,
            'role'            => $user->role,
            'foto_profil'     => PrivateMediaUrl::make($user->foto_profil),
        ];
    }
}
