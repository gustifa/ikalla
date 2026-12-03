<?php

namespace App\Filament\Admin\Resources\Alumnis\Tables;

use App\Models\Alumni;
use App\Models\Angkatan;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AlumnisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    ->circular(),
                TextColumn::make('nomor_anggota')
                    ->label('No. Anggota')
                    ->searchable()
                    ->sortable()
                    ->copyable(),
                TextColumn::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tahun_angkatan')
                    ->label('Angkatan')
                    ->badge()
                    ->sortable(),
                TextColumn::make('konsentrasi_jurusan')
                    ->label('Jurusan')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('no_hp')
                    ->label('No. HP / WA')
                    ->searchable(),
                TextColumn::make('pekerjaan')
                    ->searchable(),
                TextColumn::make('instansi_perusahaan')
                    ->label('Instansi / Perusahaan')
                    ->searchable(),
                TextColumn::make('kota_domisili')
                    ->label('Domisili')
                    ->searchable(),
                TextColumn::make('status_verifikasi')
                    ->label('Status KTA')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'aktif' => 'success',
                        'nonaktif' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('tahun_angkatan')
                    ->label('Filter Angkatan')
                    ->options(fn () => Angkatan::pluck('tahun', 'tahun')->toArray()),
                SelectFilter::make('status_verifikasi')
                    ->label('Status Verifikasi')
                    ->options([
                        'pending' => 'Pending',
                        'aktif' => 'Aktif',
                        'nonaktif' => 'Nonaktif',
                    ]),
            ])
            ->recordActions([
                Action::make('verifikasi')
                    ->label('Aktifkan KTA')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Alumni $record): bool => $record->status_verifikasi !== 'aktif')
                    ->requiresConfirmation()
                    ->action(fn (Alumni $record) => $record->update(['status_verifikasi' => 'aktif'])),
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