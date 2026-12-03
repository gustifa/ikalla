<?php

namespace Database\Seeders;

use App\Models\Alumni;
use App\Models\Angkatan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        for ($tahun = 1986; $tahun <= 2026; $tahun++) {
            Angkatan::firstOrCreate(['tahun' => $tahun]);
        }

        User::updateOrCreate(['email' => 'admin@ikalla.org'], [
            'name' => 'Admin Sekretariat IKALLA',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'jabatan_organisasi' => 'Administrator Pusat',
        ]);

        $pejabat = User::updateOrCreate(['email' => 'ketua@ikalla.org'], [
            'name' => 'Ir. H. Ahmad Zulkarnain, M.T.',
            'password' => Hash::make('password123'),
            'role' => 'pejabat',
            'jabatan_organisasi' => 'Ketua Umum IKALLA',
        ]);

        $anggota = User::updateOrCreate(['email' => 'rizky@ikalla.org'], [
            'name' => 'Rizky Pratama, S.Tr.T.',
            'password' => Hash::make('password123'),
            'role' => 'anggota',
        ]);

        Alumni::firstOrCreate(['email' => 'ketua@ikalla.org'], [
            'user_id' => $pejabat->id,
            'nama_lengkap' => 'Ir. H. Ahmad Zulkarnain, M.T.',
            'tahun_angkatan' => 1986,
            'konsentrasi_jurusan' => 'Teknik Tenaga Listrik',
            'no_hp' => '081234567890',
            'pekerjaan' => 'Senior Electrical Consultant',
            'instansi_perusahaan' => 'PT PLN (Persero)',
            'alamat_domisili' => 'Jl. Sudirman No. 45',
            'kota_domisili' => 'Padang',
            'status_verifikasi' => 'aktif',
        ]);

        Alumni::firstOrCreate(['email' => 'rizky@ikalla.org'], [
            'user_id' => $anggota->id,
            'nama_lengkap' => 'Rizky Pratama, S.Tr.T.',
            'tahun_angkatan' => 2026,
            'konsentrasi_jurusan' => 'Otomasi Industri',
            'no_hp' => '082111223344',
            'pekerjaan' => 'Junior Automation Engineer',
            'instansi_perusahaan' => 'PT Schneider Electric',
            'alamat_domisili' => 'Jl. Khatib Sulaiman No. 12',
            'kota_domisili' => 'Jakarta',
            'status_verifikasi' => 'aktif',
        ]);
    }
}