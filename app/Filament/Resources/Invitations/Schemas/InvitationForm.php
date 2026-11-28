<?php

namespace App\Filament\Resources\Invitations\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class InvitationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Undangan & Pemesan')
                    ->description('Tautkan undangan ini dengan pesanan klien dan tentukan URL akses publik.')
                    ->icon('heroicon-o-envelope-open')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('order_id')
                                ->label('Tautkan ke Pesanan')
                                ->relationship('order', 'order_number')
                                ->searchable()
                                ->preload()
                                ->required()
                                ->helperText('Nomor pesanan yang terkait dengan undangan ini.'),

                            Select::make('customer_id')
                                ->label('Akun Klien Pemilik (Opsional)')
                                ->relationship('customer', 'name')
                                ->searchable()
                                ->preload()
                                ->nullable()
                                ->helperText('Pengguna yang memiliki hak akses mengelola undangan ini.'),

                            TextInput::make('title')
                                ->label('Judul Undangan')
                                ->placeholder('Contoh: The Wedding of Romeo & Juliet')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('slug')
                                ->label('Slug Tautan Publik (/u/slug)')
                                ->placeholder('romeo-juliet-wedding')
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(255)
                                ->helperText('Alamat tautan yang akan disebarkan kepada para tamu undangan.'),
                        ]),
                    ]),

                Section::make('Status Publikasi & Batas Waktu')
                    ->description('Pengaturan status aktif dan masa kedaluwarsa undangan.')
                    ->icon('heroicon-o-clock')
                    ->schema([
                        Grid::make(3)->schema([
                            Toggle::make('is_active')
                                ->label('Status Undangan Aktif')
                                ->helperText('Jika dinonaktifkan, halaman undangan tidak dapat dibuka oleh tamu.')
                                ->default(true),

                            DateTimePicker::make('published_at')
                                ->label('Waktu Publikasi Awal')
                                ->helperText('Tanggal pertama kali undangan resmi dipublikasikan.'),

                            DateTimePicker::make('expires_at')
                                ->label('Kedaluwarsa Pada (Opsional)')
                                ->helperText('Setelah tanggal ini, undangan akan otomatis tidak dapat diakses.'),
                        ]),
                    ]),
            ]);
    }
}
