<?php

namespace App\Filament\Admin\Resources\Alumnis\Pages;

use App\Filament\Admin\Resources\Alumnis\AlumniResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAlumni extends EditRecord
{
    protected static string $resource = AlumniResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(fn (): bool => auth()->user()?->role === 'admin'),
        ];
    }
}