<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Package;
use App\Models\Template;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pesanan & Klien')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('order_number')
                                ->label('Nomor Pesanan')
                                ->disabled()
                                ->placeholder('Dibuat otomatis oleh sistem'),
                            Select::make('customer_id')
                                ->label('Akun Pengguna (Opsional)')
                                ->relationship('customer', 'name')
                                ->searchable()
                                ->nullable(),
                            TextInput::make('customer_name')
                                ->label('Nama Pemesan / Pengantin')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('customer_whatsapp')
                                ->label('Nomor WhatsApp')
                                ->required()
                                ->tel()
                                ->placeholder('0812xxxxxxxx')
                                ->maxLength(50),
                        ]),
                    ]),

                Section::make('Template & Paket Dipilih')
                    ->schema([
                        Grid::make(3)->schema([
                            Select::make('template_id')
                                ->label('Pilihan Master Template')
                                ->relationship('template', 'name')
                                ->required()
                                ->searchable(),
                            Select::make('package_id')
                                ->label('Pilihan Paket Layanan')
                                ->relationship('package', 'name')
                                ->required()
                                ->reactive()
                                ->afterStateUpdated(function ($state, callable $set) {
                                    $package = Package::find($state);
                                    if ($package) {
                                        $set('total_amount', $package->price);
                                    }
                                }),
                            TextInput::make('total_amount')
                                ->label('Total Biaya')
                                ->numeric()
                                ->prefix('Rp')
                                ->required(),
                        ]),
                    ]),

                Section::make('Status Pembayaran & Pengerjaan')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('payment_status')
                                ->label('Status Pembayaran')
                                ->options(collect(PaymentStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()]))
                                ->default(PaymentStatus::Unpaid->value)
                                ->required(),
                            Select::make('order_status')
                                ->label('Status Pengerjaan')
                                ->options(collect(OrderStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()]))
                                ->default(OrderStatus::PendingPayment->value)
                                ->required(),
                        ]),
                        Textarea::make('notes')
                            ->label('Catatan Khusus Admin')
                            ->rows(3)
                            ->nullable(),
                    ]),
            ]);
    }
}
