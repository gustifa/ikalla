<?php

namespace App\Filament\Admin\Resources\Agendas\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AgendaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Detail Agenda & Reuni IKALLA')
                ->schema([
                    TextInput::make('judul_acara')
                        ->label('Nama Acara / Reuni')
                        ->required()
                        ->maxLength(255),
                    DateTimePicker::make('waktu_mulai')
                        ->label('Tanggal & Waktu Mulai')
                        ->required(),
                    TextInput::make('lokasi')
                        ->label('Lokasi / Tempat')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('link_pendaftaran')
                        ->label('Link Pendaftaran / Form RSVP')
                        ->url()
                        ->placeholder('https://...'),
                    Textarea::make('deskripsi')
                        ->label('Deskripsi & Susunan Acara')
                        ->required()
                        ->rows(4)
                        ->columnSpanFull(),
                ])
                ->columns(2)
                ->columnSpanFull(),
        ]);
    }
}