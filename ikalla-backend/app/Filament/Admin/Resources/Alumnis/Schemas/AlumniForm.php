<?php

namespace App\Filament\Admin\Resources\Alumnis\Schemas;

use App\Models\Angkatan;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AlumniForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identitas & Angkatan')->schema([
                TextInput::make('nomor_anggota')
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('Otomatis: IKALLA-TAHUN-XXXX'),
                TextInput::make('nama_lengkap')
                    ->required()
                    ->maxLength(255),
                Select::make('tahun_angkatan')
                    ->options(fn () => Angkatan::pluck('tahun', 'tahun')->toArray())
                    ->searchable()
                    ->required(),
                TextInput::make('konsentrasi_jurusan')
                    ->default('Teknik Instalasi Tenaga Listrik'),
                Select::make('status_verifikasi')
                    ->options([
                        'pending' => 'Pending (Menunggu Verifikasi)',
                        'aktif' => 'Aktif (KTA Sah)',
                        'nonaktif' => 'Nonaktif',
                    ])
                    ->default('aktif')
                    ->required(),
            ])->columns(2),

            Section::make('Kontak & Pekerjaan Terkini')->schema([
                TextInput::make('no_hp')
                    ->tel()
                    ->required(),
                TextInput::make('email')
                    ->email(),
                TextInput::make('pekerjaan')
                    ->label('Pekerjaan / Jabatan'),
                TextInput::make('instansi_perusahaan')
                    ->label('Perusahaan / Instansi'),
                TextInput::make('kota_domisili')
                    ->required(),
                FileUpload::make('foto')
                    ->image()
                    ->directory('alumni-photos'),
                Textarea::make('alamat_domisili')
                    ->columnSpanFull(),
            ])->columns(2),
        ]);
    }
}