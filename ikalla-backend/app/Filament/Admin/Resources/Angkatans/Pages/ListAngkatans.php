<?php

namespace App\Filament\Admin\Resources\Angkatans\Pages;

use App\Filament\Admin\Resources\Angkatans\AngkatanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAngkatans extends ListRecords
{
    protected static string $resource = AngkatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
