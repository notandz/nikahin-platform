<?php

namespace App\Filament\Resources\Templates\Schemas;

use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TemplateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Master Template Desain')
                    ->description('Cetak biru master template (tidak akan pernah diubah saat pesanan diedit)')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nama Template')
                                ->required()
                                ->maxLength(150)
                                ->placeholder('Contoh: Royal Javanese Elegance'),
                            TextInput::make('slug')
                                ->label('Slug')
                                ->unique(ignoreRecord: true)
                                ->maxLength(150)
                                ->helperText('Biarkan kosong untuk generate otomatis dari nama'),
                            Select::make('category')
                                ->label('Kategori')
                                ->options([
                                    'Modern' => 'Modern Minimalis',
                                    'Tradisional' => 'Adat / Tradisional',
                                    'Islami' => 'Nuansa Islami',
                                    'Floral' => 'Floral & Botanical',
                                    'Rustic' => 'Rustic / Vintage',
                                    'Elegan' => 'Luxury & Elegant',
                                ])
                                ->default('Modern')
                                ->required(),
                            Toggle::make('is_active')
                                ->label('Aktif di Katalog Publik')
                                ->default(true),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('thumbnail_url')
                                ->label('URL Gambar Thumbnail')
                                ->placeholder('https://.../thumbnail.webp')
                                ->maxLength(500),
                            TextInput::make('demo_url')
                                ->label('URL Demo Interaktif')
                                ->placeholder('https://.../demo/royal-javanese')
                                ->maxLength(500),
                        ]),
                        Textarea::make('design_data')
                            ->label('Master Design JSON (GrapesJS)')
                            ->rows(8)
                            ->helperText('Struktur blok JSON awal yang akan disalin ke setiap pesanan.')
                            ->nullable(),
                    ]),
            ]);
    }
}
