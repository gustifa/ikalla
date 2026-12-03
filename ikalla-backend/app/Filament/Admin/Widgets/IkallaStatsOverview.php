<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Agenda;
use App\Models\Alumni;
use App\Models\JobVacancy;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class IkallaStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalAlumni = Alumni::count();
        $ktaAktif = Alumni::where('status_verifikasi', 'aktif')->count();
        $pendingVerifikasi = Alumni::where('status_verifikasi', 'pending')->count();
        $totalLowongan = JobVacancy::count();
        $agendaMendatang = Agenda::where('waktu_mulai', '>=', now())->count();

        return [
            Stat::make('Total Alumni Terdata', number_format($totalAlumni) . ' Orang')
                ->description('Lintas Angkatan 1978 – 2026')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('primary'),

            Stat::make('KTA Aktif Terverifikasi', number_format($ktaAktif) . ' Anggota')
                ->description($pendingVerifikasi . ' menunggu verifikasi')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color($pendingVerifikasi > 0 ? 'warning' : 'success'),

            Stat::make('Bursa Kerja & Agenda', $totalLowongan . ' Loker • ' . $agendaMendatang . ' Agenda')
                ->description('Lowongan & jadwal reuni mendatang')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('info'),
        ];
    }
}