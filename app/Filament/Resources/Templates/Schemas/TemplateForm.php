<?php

namespace App\Filament\Resources\Templates\Schemas;

use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class TemplateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Master Template')
                    ->description('Cetak biru master desain (tidak akan berubah saat salinan kerja pesanan klien diedit).')
                    ->icon('heroicon-o-paint-brush')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nama Template')
                                ->placeholder('Contoh: Royal Javanese Elegance')
                                ->required()
                                ->maxLength(150)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                    if (empty($get('slug')) && !empty($state)) {
                                        $set('slug', Str::slug($state));
                                    }
                                }),

                            TextInput::make('slug')
                                ->label('Slug Tautan')
                                ->placeholder('royal-javanese-elegance')
                                ->unique(ignoreRecord: true)
                                ->required()
                                ->maxLength(150)
                                ->helperText('Alamat URL unik untuk demo pratinjau (otomatis dibuat dari nama).'),

                            Select::make('category')
                                ->label('Kategori Tema')
                                ->options([
                                    'Modern' => 'Modern Minimalis',
                                    'Tradisional' => 'Adat / Tradisional',
                                    'Islami' => 'Nuansa Islami',
                                    'Floral' => 'Floral & Botanical',
                                    'Rustic' => 'Rustic / Vintage',
                                    'Luxury' => 'Luxury & Elegant',
                                ])
                                ->default('Modern')
                                ->required(),

                            Toggle::make('is_active')
                                ->label('Tampilkan di Katalog Publik')
                                ->helperText('Jika nonaktif, template tidak dapat dipilih oleh calon pengantin.')
                                ->default(true),
                        ]),
                    ]),

                Section::make('Visual & Pratinjau Demo')
                    ->description('Tautan gambar thumbnail katalog dan halaman live demo.')
                    ->icon('heroicon-o-photo')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('thumbnail_url')
                                ->label('URL Gambar Thumbnail')
                                ->placeholder('https://images.unsplash.com/... atau /storage/...')
                                ->maxLength(500)
                                ->helperText('Gambar sampul depan template untuk ditampilkan di katalog.'),

                            TextInput::make('demo_url')
                                ->label('URL Demo Interaktif (Opsional)')
                                ->placeholder('/demo/royal-javanese-elegance')
                                ->maxLength(500)
                                ->helperText('Biarkan kosong jika menggunakan sistem pratinjau otomatis.'),
                        ]),
                    ]),

                Section::make('Blueprint Struktur Desain (GrapesJS JSON)')
                    ->description('Struktur blok komponen visual awal yang akan digandakan ke setiap pesanan.')
                    ->icon('heroicon-o-code-bracket')
                    ->schema([
                        Select::make('starter_preset')
                            ->label('💡 Muat Template JSON Siap Pakai (Preset)')
                            ->options([
                                'modern' => '🌟 Modern Romantic (Cover + Salam + Pasangan + Acara + RSVP)',
                                'jawa' => '👑 Royal Javanese (Gunungan + Aksara + Wayang Ornamen)',
                                'islami' => '🌙 Islami Syar\'i (Basmalah + Ayat Ar-Rum + Akad & Walimah)',
                            ])
                            ->dehydrated(false)
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state === 'modern') {
                                    $set('design_data', json_encode([
                                        'pages' => [[
                                            'component' => [
                                                'type' => 'wrapper',
                                                'components' => [
                                                    ['type' => 'wedding-cover-lock', 'attributes' => ['class' => 'w-full min-h-screen']],
                                                    ['type' => 'wedding-couple', 'attributes' => ['class' => 'py-16 text-center']],
                                                    ['type' => 'wedding-countdown', 'attributes' => ['class' => 'py-12']],
                                                    ['type' => 'wedding-gallery', 'attributes' => ['class' => 'py-16']],
                                                    ['type' => 'wedding-rsvp', 'attributes' => ['class' => 'py-16']],
                                                ]
                                            ]
                                        ]],
                                        'styles' => []
                                    ], JSON_PRETTY_PRINT));
                                } elseif ($state === 'jawa') {
                                    $set('design_data', json_encode([
                                        'pages' => [[
                                            'component' => [
                                                'type' => 'wrapper',
                                                'components' => [
                                                    ['type' => 'wedding-cover-lock', 'attributes' => ['data-theme' => 'jawa']],
                                                    ['type' => 'wedding-quran-verse', 'attributes' => ['class' => 'py-12']],
                                                    ['type' => 'wedding-couple', 'attributes' => ['class' => 'py-16']],
                                                    ['type' => 'wedding-event-details', 'attributes' => ['class' => 'py-16']],
                                                    ['type' => 'wedding-bank-gift', 'attributes' => ['class' => 'py-16']],
                                                ]
                                            ]
                                        ]],
                                        'styles' => []
                                    ], JSON_PRETTY_PRINT));
                                } elseif ($state === 'islami') {
                                    $set('design_data', json_encode([
                                        'pages' => [[
                                            'component' => [
                                                'type' => 'wrapper',
                                                'components' => [
                                                    ['type' => 'wedding-cover-lock', 'attributes' => ['data-theme' => 'islami']],
                                                    ['type' => 'wedding-quran-verse', 'attributes' => ['class' => 'py-16']],
                                                    ['type' => 'wedding-couple', 'attributes' => ['class' => 'py-16']],
                                                    ['type' => 'wedding-event-details', 'attributes' => ['class' => 'py-16']],
                                                    ['type' => 'wedding-rsvp', 'attributes' => ['class' => 'py-16']],
                                                ]
                                            ]
                                        ]],
                                        'styles' => []
                                    ], JSON_PRETTY_PRINT));
                                }
                            })
                            ->helperText('Pilih preset untuk mengisi struktur blueprint secara otomatis.'),

                        Textarea::make('design_data')
                            ->label('Master Design JSON')
                            ->rows(8)
                            ->helperText('Jika dibiarkan kosong, sistem akan menggunakan skema default standar.')
                            ->nullable(),
                    ]),
            ]);
    }
}
