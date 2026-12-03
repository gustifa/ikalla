<?php

namespace App\Filament\Admin\Resources\Angkatans\Schemas;

use App\Models\Alumni;
use App\Models\Angkatan;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class AngkatanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Master Tahun Angkatan')
                ->schema([
                    TextInput::make('tahun')
                        ->label('Tahun Angkatan')
                        ->numeric()
                        ->minValue(1978)
                        ->maxValue(2050)
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->live()
                        ->disabled(fn (string $operation): bool => $operation === 'edit'),

                    Select::make('ketua_angkatan')
                        ->label('Nama Ketua Angkatan')
                        ->placeholder('Pilih Ketua dari Alumni Angkatan Ini')
                        ->searchable()
                        ->preload()
                        ->options(function (Get $get, ?Angkatan $record): array {
                            $tahun = $record?->tahun ?? $get('tahun');

                            if (! $tahun) {
                                return [];
                            }

                            return Alumni::where('tahun_angkatan', $tahun)
                                ->orderBy('nama_lengkap')
                                ->pluck('nama_lengkap', 'nama_lengkap')
                                ->toArray();
                        })
                        ->helperText('Daftar nama otomatis difilter dari database alumni sesuai tahun angkatan di samping.'),

                    Textarea::make('keterangan')
                        ->label('Catatan / Keterangan Angkatan')
                        ->rows(3)
                        ->columnSpanFull(),
                ])
                ->columns(2)
                ->columnSpanFull(), // <-- Tambahkan baris ini agar form melebar penuh ke kanan
        ]);
    }
}