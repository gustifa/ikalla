<?php

namespace App\Filament\Admin\Resources\Angkatans;

use App\Filament\Admin\Resources\Angkatans\Pages\CreateAngkatan;
use App\Filament\Admin\Resources\Angkatans\Pages\EditAngkatan;
use App\Filament\Admin\Resources\Angkatans\Pages\ListAngkatans;
use App\Filament\Admin\Resources\Angkatans\Schemas\AngkatanForm;
use App\Filament\Admin\Resources\Angkatans\Tables\AngkatansTable;
use App\Models\Angkatan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AngkatanResource extends Resource
{
    protected static ?string $model = Angkatan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendar;

    protected static ?string $navigationLabel = 'Master Angkatan';

    protected static ?string $pluralModelLabel = 'Master Angkatan';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return AngkatanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AngkatansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAngkatans::route('/'),
            'create' => CreateAngkatan::route('/create'),
            'edit' => EditAngkatan::route('/{record}/edit'),
        ];
    }
}