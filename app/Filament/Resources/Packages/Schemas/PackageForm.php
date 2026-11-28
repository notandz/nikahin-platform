<?php

namespace App\Filament\Resources\Packages\Schemas;

use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi & Spesifikasi Paket')
                    ->description('Detail penamaan, tarif harga, dan batasan aset untuk paket undangan.')
                    ->icon('heroicon-o-cube')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nama Paket')
                                ->placeholder('Contoh: Silver Romance / Gold Luxury')
                                ->required()
                                ->maxLength(100)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                    if (empty($get('slug')) && !empty($state)) {
                                        $set('slug', Str::slug($state));
                                    }
                                }),

                            TextInput::make('slug')
                                ->label('Slug Unik')
                                ->placeholder('silver-romance')
                                ->unique(ignoreRecord: true)
                                ->required()
                                ->maxLength(100)
                                ->helperText('Identitas URL paket (otomatis terisi dari nama).'),

                            TextInput::make('price')
                                ->label('Harga Paket')
                                ->required()
                                ->numeric()
                                ->prefix('Rp')
                                ->default(150000)
                                ->helperText('Tarif normal pesanan untuk paket ini.'),

                            TextInput::make('max_photos')
                                ->label('Batas Maksimal Galeri Foto')
                                ->numeric()
                                ->default(10)
                                ->minValue(1)
                                ->maxValue(20)
                                ->helperText('Jumlah slot foto yang diperbolehkan di galeri (standar 1-10 foto).'),

                            TextInput::make('max_revisions')
                                ->label('Batas Revisi Desain')
                                ->numeric()
                                ->default(3)
                                ->minValue(0)
                                ->helperText('Berapa kali klien dapat meminta perubahan desain.'),
                        ]),
                    ]),

                Section::make('Fitur Interaktif & Visibilitas')
                    ->description('Aktifkan atau nonaktifkan fitur interaktif yang didapatkan klien pada paket ini.')
                    ->icon('heroicon-o-sparkles')
                    ->schema([
                        Grid::make(2)->schema([
                            Toggle::make('has_music')
                                ->label('🎵 Fitur Musik Latar & SoundCloud')
                                ->helperText('Mengizinkan pemutaran musik latar otomatis dan SoundCloud widget.')
                                ->default(true),

                            Toggle::make('has_rsvp')
                                ->label('💌 Fitur Konfirmasi Kehadiran (RSVP)')
                                ->helperText('Formulir konfirmasi kehadiran tamu secara online.')
                                ->default(true),

                            Toggle::make('has_guestbook')
                                ->label('💬 Fitur Buku Tamu & Doa Ucapan')
                                ->helperText('Kolom kirim doa restu dan ucapan selamat dari tamu.')
                                ->default(true),

                            Toggle::make('is_active')
                                ->label('🌟 Tampilkan di Katalog Layanan')
                                ->helperText('Paket dapat dipilih oleh klien saat melakukan pemesanan baru.')
                                ->default(true),
                        ]),
                    ]),
            ]);
    }
}
