<?php

namespace App\Filament\Admin\Resources\JobVacancies\Schemas;

use App\Models\Alumni;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class JobVacancyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Lowongan Kerja / Proyek')
                ->schema([
                    Select::make('alumni_id')
                        ->label('Alumni Pemberi Info')
                        ->options(fn () => Alumni::pluck('nama_lengkap', 'id')->toArray())
                        ->searchable()
                        ->required(),
                    TextInput::make('judul_pekerjaan')
                        ->label('Posisi / Judul Pekerjaan')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('nama_perusahaan')
                        ->label('Nama Perusahaan / Instansi')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('lokasi')
                        ->label('Kota / Lokasi Penempatan')
                        ->required()
                        ->maxLength(255),
                    Select::make('tipe_pekerjaan')
                        ->label('Tipe Pekerjaan')
                        ->options([
                            'Full-time' => 'Full-time',
                            'Part-time' => 'Part-time',
                            'Kontrak' => 'Kontrak',
                            'Proyek' => 'Proyek / Freelance',
                        ])
                        ->default('Full-time')
                        ->required(),
                    DatePicker::make('batas_lamaran')
                        ->label('Batas Akhir Lamaran'),
                    TextInput::make('kontak_lamaran')
                        ->label('Kontak / Email / Link Lamaran')
                        ->required()
                        ->columnSpanFull(),
                    Textarea::make('deskripsi')
                        ->label('Kualifikasi & Deskripsi Pekerjaan')
                        ->required()
                        ->rows(4)
                        ->columnSpanFull(),
                ])
                ->columns(2)
                ->columnSpanFull(), // <-- Membuat kotak form melebar penuh ke kanan
        ]);
    }
}