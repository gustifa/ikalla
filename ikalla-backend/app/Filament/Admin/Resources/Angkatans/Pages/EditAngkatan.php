<?php

namespace App\Filament\Admin\Resources\Angkatans\Pages;

use App\Filament\Admin\Resources\Angkatans\AngkatanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAngkatan extends EditRecord
{
    protected static string $resource = AngkatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
