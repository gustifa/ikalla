<?php

namespace App\Filament\Admin\Resources\Angkatans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AngkatansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tahun')
                    ->label('Tahun Angkatan')
                    ->badge()
                    ->sortable()
                    ->searchable(),
                TextColumn::make('ketua_angkatan')
                    ->label('Ketua Angkatan')
                    ->placeholder('Belum ditentukan')
                    ->searchable(),
                TextColumn::make('alumnis_count')
                    ->counts('alumnis')
                    ->label('Jumlah Alumni')
                    ->badge()
                    ->color('success')
                    ->sortable(),
                TextColumn::make('keterangan')
                    ->limit(40)
                    ->toggleable(),
            ])
            ->defaultSort('tahun', 'desc')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->visible(fn (): bool => auth()->user()?->role === 'admin'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn (): bool => auth()->user()?->role === 'admin'),
                ]),
            ]);
    }
}