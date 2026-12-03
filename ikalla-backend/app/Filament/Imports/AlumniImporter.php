<?php

namespace App\Filament\Imports;

use App\Models\Alumni;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;

class AlumniImporter extends Importer
{
    protected static ?string $model = Alumni::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('nama_lengkap')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('tahun_angkatan')
                ->requiredMapping()
                ->numeric()
                ->rules(['required', 'integer', 'min:1986', 'max:2026']),
            ImportColumn::make('konsentrasi_jurusan')
                ->rules(['nullable', 'max:100']),
            ImportColumn::make('no_hp')
                ->rules(['nullable', 'max:20']),
            ImportColumn::make('email')
                ->rules(['nullable', 'email']),
            ImportColumn::make('pekerjaan')
                ->rules(['nullable', 'max:150']),
            ImportColumn::make('instansi_perusahaan')
                ->rules(['nullable', 'max:150']),
            ImportColumn::make('kota_domisili')
                ->rules(['nullable', 'max:100']),
            ImportColumn::make('alamat_domisili')
                ->rules(['nullable']),
        ];
    }

    public function resolveRecord(): ?Alumni
    {
        return new Alumni([
            'status_verifikasi' => 'aktif',
        ]);
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Import data alumni selesai: ' . number_format($import->successful_rows) . ' baris berhasil dimasukkan.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' baris gagal diimpor.';
        }

        return $body;
    }
}