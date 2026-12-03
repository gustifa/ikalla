<?php

namespace App\Filament\Admin\Resources\Alumnis\Pages;

use App\Filament\Admin\Resources\Alumnis\AlumniResource;
use App\Filament\Imports\AlumniImporter;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListAlumnis extends ListRecords
{
    protected static string $resource = AlumniResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ImportAction::make()
                ->importer(AlumniImporter::class)
                ->label('Import CSV Kelas XII')
                ->color('success')
                ->icon('heroicon-o-arrow-up-tray'),
            CreateAction::make()
                ->label('Tambah Alumni'),
        ];
    }
}