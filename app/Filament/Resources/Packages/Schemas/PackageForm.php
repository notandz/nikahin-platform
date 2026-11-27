<?php

namespace App\Filament\Resources\Packages\Schemas;

use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Paket')
                    ->description('Detail spesifikasi dan harga paket layanan')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nama Paket')
                                ->required()
                                ->maxLength(100)
                                ->placeholder('Contoh: Bronze, Silver, Gold'),
                            TextInput::make('slug')
                                ->label('Slug')
                                ->unique(ignoreRecord: true)
                                ->maxLength(100)
                                ->helperText('Biarkan kosong untuk generate otomatis dari nama'),
                            TextInput::make('price')
                                ->label('Harga Paket')
                                ->required()
                                ->numeric()
                                ->prefix('Rp')
                                ->default(150000),
                            TextInput::make('max_photos')
                                ->label('Batas Maksimal Foto')
                                ->numeric()
                                ->default(10),
                            TextInput::make('max_revisions')
                                ->label('Batas Revisi Desain')
                                ->numeric()
                                ->default(3),
                        ]),
                    ]),

                Section::make('Fitur Paket')
                    ->schema([
                        Grid::make(3)->schema([
                            Toggle::make('has_music')
                                ->label('Fitur Musik Latar')
                                ->default(true),
                            Toggle::make('has_rsvp')
                                ->label('Fitur Konfirmasi RSVP')
                                ->default(true),
                            Toggle::make('has_guestbook')
                                ->label('Fitur Buku Tamu / Ucapan')
                                ->default(true),
                            Toggle::make('is_active')
                                ->label('Tampilkan di Katalog Publik')
                                ->default(true),
                        ]),
                    ]),
            ]);
    }
}
