<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Alumni;
use Filament\Widgets\ChartWidget;

class AlumniPerAngkatanChart extends ChartWidget
{
    protected ?string $heading = 'Sebaran Alumni IKALLA per Tahun Angkatan';

    protected static ?int $sort = 2;

    protected ?string $maxHeight = '260px'; // <-- Membatasi tinggi grafik agar tidak memakan layar

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $data = Alumni::selectRaw('tahun_angkatan, count(*) as total')
            ->groupBy('tahun_angkatan')
            ->orderBy('tahun_angkatan', 'asc')
            ->pluck('total', 'tahun_angkatan')
            ->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Alumni Terdaftar',
                    'data' => array_values($data),
                    'backgroundColor' => '#f59e0b',
                    'borderColor' => '#d97706',
                    'borderRadius' => 6,
                    'maxBarThickness' => 48, // <-- Membatasi lebar batang agar tidak terlalu gemuk
                ],
            ],
            'labels' => array_keys($data),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 1, // <-- Agar angka sumbu Y bulat (0, 1, 2, 3), bukan desimal (2.5)
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}