<?php

namespace App\Filament\Admin\Resources\Alumnis;

use App\Filament\Admin\Resources\Alumnis\Pages\CreateAlumni;
use App\Filament\Admin\Resources\Alumnis\Pages\EditAlumni;
use App\Filament\Admin\Resources\Alumnis\Pages\ListAlumnis;
use App\Filament\Admin\Resources\Alumnis\Schemas\AlumniForm;
use App\Filament\Admin\Resources\Alumnis\Tables\AlumnisTable;
use App\Models\Alumni;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AlumniResource extends Resource
{
    protected static ?string $model = Alumni::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $navigationLabel = 'Data Alumni';

    protected static ?string $pluralModelLabel = 'Data Alumni';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return AlumniForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AlumnisTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAlumnis::route('/'),
            'create' => CreateAlumni::route('/create'),
            'edit' => EditAlumni::route('/{record}/edit'),
        ];
    }
}