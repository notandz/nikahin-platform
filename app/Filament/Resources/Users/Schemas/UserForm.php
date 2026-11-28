<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\UserRole;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Akun Pengguna')
                    ->description('Kelola identitas akun, kredensial login, dan peranan pengguna dalam sistem.')
                    ->icon('heroicon-o-user')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Nama Lengkap')
                                ->placeholder('Contoh: Melati Wijaya')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('email')
                                ->label('Alamat Email')
                                ->placeholder('nama@example.com')
                                ->email()
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(255),

                            Select::make('role')
                                ->label('Peran / Hak Akses')
                                ->options([
                                    UserRole::Customer->value => '💍 Klien / Calon Pengantin',
                                    UserRole::Admin->value => '🛡️ Administrator Sistem',
                                ])
                                ->default(UserRole::Customer->value)
                                ->required(),

                            TextInput::make('password')
                                ->label('Kata Sandi')
                                ->password()
                                ->required(fn (string $operation): bool => $operation === 'create')
                                ->dehydrated(fn (?string $state): bool => filled($state))
                                ->dehydrateStateUsing(fn (?string $state): ?string => filled($state) ? bcrypt($state) : null)
                                ->placeholder('Minimal 8 karakter')
                                ->helperText('Kosongkan jika tidak ingin mengubah kata sandi saat edit.'),

                            Toggle::make('must_change_password')
                                ->label('Wajib Mengubah Password saat Login Pertama')
                                ->helperText('Rekomendasi diaktifkan jika kata sandi awal diberikan oleh admin.')
                                ->default(true),
                        ]),
                    ]),
            ]);
    }
}
