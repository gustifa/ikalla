<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Alumni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlumniController extends Controller
{
    public function index(Request $request)
    {
        $query = Alumni::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama_lengkap', 'like', "%{$s}%")
                  ->orWhere('nomor_anggota', 'like', "%{$s}%")
                  ->orWhere('kota_domisili', 'like', "%{$s}%")
                  ->orWhere('instansi_perusahaan', 'like', "%{$s}%");
            });
        }

        if ($request->filled('angkatan')) {
            $query->where('tahun_angkatan', $request->angkatan);
        }

        return response()->json(
            $query->orderBy('tahun_angkatan', 'asc')
                  ->orderBy('nama_lengkap', 'asc')
                  ->paginate(12)
        );
    }

    public function stats()
    {
        return response()->json([
            'total_alumni' => Alumni::count(),
            'total_aktif' => Alumni::where('status_verifikasi', 'aktif')->count(),
            'per_angkatan' => Alumni::selectRaw('tahun_angkatan, count(*) as total')
                ->groupBy('tahun_angkatan')
                ->orderBy('tahun_angkatan', 'asc')
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'tahun_angkatan' => 'required|integer|min:1986|max:2026',
            'konsentrasi_jurusan' => 'nullable|string|max:100',
            'no_hp' => 'required|string|max:20',
            'email' => 'nullable|email|unique:alumnis,email',
            'pekerjaan' => 'nullable|string|max:150',
            'instansi_perusahaan' => 'nullable|string|max:150',
            'alamat_domisili' => 'required|string',
            'kota_domisili' => 'required|string|max:100',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('alumni-photos', 'public');
        }
        $validated['status_verifikasi'] = 'aktif';

        $alumni = Alumni::create($validated);
        return response()->json(['message' => 'Alumni berhasil ditambahkan!', 'data' => $alumni], 201);
    }

    public function update(Request $request, Alumni $alumni)
    {
        $user = $request->user();
        if ($user->role === 'anggota' && $alumni->user_id !== $user->id) {
            return response()->json(['message' => 'Tidak diizinkan mengedit profil anggota lain.'], 403);
        }

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'tahun_angkatan' => 'required|integer|min:1986|max:2026',
            'konsentrasi_jurusan' => 'nullable|string|max:100',
            'no_hp' => 'required|string|max:20',
            'email' => 'nullable|email|unique:alumnis,email,' . $alumni->id,
            'pekerjaan' => 'nullable|string|max:150',
            'instansi_perusahaan' => 'nullable|string|max:150',
            'alamat_domisili' => 'required|string',
            'kota_domisili' => 'required|string|max:100',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($alumni->foto) Storage::disk('public')->delete($alumni->foto);
            $validated['foto'] = $request->file('foto')->store('alumni-photos', 'public');
        }

        $alumni->update($validated);
        return response()->json(['message' => 'Data berhasil diperbarui!', 'data' => $alumni]);
    }

    public function verifikasi(Alumni $alumni)
    {
        $alumni->update(['status_verifikasi' => 'aktif']);
        return response()->json(['message' => 'Status anggota berhasil diaktifkan!', 'data' => $alumni]);
    }

    public function destroy(Alumni $alumni)
    {
        if ($alumni->foto) Storage::disk('public')->delete($alumni->foto);
        $alumni->delete();
        return response()->json(['message' => 'Data alumni berhasil dihapus.']);
    }

    public function verifyPublic($nomor_anggota)
    {
        $alumni = Alumni::where('nomor_anggota', $nomor_anggota)->firstOrFail();
        return response()->json([
            'valid' => $alumni->status_verifikasi === 'aktif',
            'nomor_anggota' => $alumni->nomor_anggota,
            'nama_lengkap' => $alumni->nama_lengkap,
            'tahun_angkatan' => $alumni->tahun_angkatan,
            'konsentrasi_jurusan' => $alumni->konsentrasi_jurusan,
            'status_verifikasi' => $alumni->status_verifikasi,
            'foto_url' => $alumni->foto_url,
        ]);
    }
}