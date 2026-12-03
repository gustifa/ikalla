<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::with('alumni')->where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        $token = $user->createToken('ikalla-token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil!',
            'token' => $token,
            'user' => $user,
        ]);
    }

    public function registerAlumni(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|unique:alumnis,email',
            'password' => 'required|min:6|confirmed',
            'tahun_angkatan' => 'required|integer|min:1986|max:2026',
            'konsentrasi_jurusan' => 'nullable|string|max:100',
            'no_hp' => 'required|string|max:20',
            'pekerjaan' => 'nullable|string|max:150',
            'instansi_perusahaan' => 'nullable|string|max:150',
            'alamat_domisili' => 'required|string',
            'kota_domisili' => 'required|string|max:100',
        ]);

        return DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'anggota',
            ]);

            Alumni::create([
                'user_id' => $user->id,
                'nama_lengkap' => $validated['nama_lengkap'],
                'tahun_angkatan' => $validated['tahun_angkatan'],
                'konsentrasi_jurusan' => $validated['konsentrasi_jurusan'],
                'no_hp' => $validated['no_hp'],
                'email' => $validated['email'],
                'pekerjaan' => $validated['pekerjaan'],
                'instansi_perusahaan' => $validated['instansi_perusahaan'],
                'alamat_domisili' => $validated['alamat_domisili'],
                'kota_domisili' => $validated['kota_domisili'],
                'status_verifikasi' => 'pending',
            ]);

            $token = $user->createToken('ikalla-token')->plainTextToken;

            return response()->json([
                'message' => 'Registrasi berhasil! Menunggu verifikasi pengurus.',
                'token' => $token,
                'user' => $user->load('alumni'),
            ], 201);
        });
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Berhasil keluar.']);
    }
}