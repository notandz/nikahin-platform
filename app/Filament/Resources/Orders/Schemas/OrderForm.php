<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Models\Package;
use App\Models\Template;
use App\Models\User;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Klien & Pemesan')
                    ->description('Masukkan data calon pengantin atau pilih akun klien yang sudah terdaftar.')
                    ->icon('heroicon-o-user-group')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('order_number')
                                ->label('Nomor Pesanan')
                                ->default(fn () => 'ORD-' . date('Ym') . '-' . strtoupper(Str::random(6)))
                                ->readOnly()
                                ->helperText('Nomor referensi unik yang dihasilkan otomatis oleh sistem.'),

                            Select::make('customer_id')
                                ->label('Akun Klien Terdaftar (Opsional)')
                                ->relationship('customer', 'name', fn ($query) => $query->where('role', UserRole::Customer))
                                ->searchable()
                                ->preload()
                                ->nullable()
                                ->helperText('Pilih akun pengguna yang sudah ada atau klik icon + untuk buat baru.')
                                ->createOptionForm([
                                    TextInput::make('name')
                                        ->label('Nama Lengkap')
                                        ->required()
                                        ->maxLength(255),
                                    TextInput::make('email')
                                        ->label('Alamat Email')
                                        ->email()
                                        ->required()
                                        ->unique('users', 'email'),
                                    TextInput::make('password')
                                        ->label('Kata Sandi')
                                        ->password()
                                        ->default('password123')
                                        ->helperText('Kata sandi awal klien (bisa diubah nanti).'),
                                ])
                                ->createOptionUsing(function (array $data): int {
                                    $user = User::create([
                                        'name' => $data['name'],
                                        'email' => $data['email'],
                                        'password' => bcrypt($data['password'] ?? 'password123'),
                                        'role' => UserRole::Customer,
                                        'must_change_password' => true,
                                    ]);
                                    return $user->id;
                                })
                                ->live()
                                ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                    if ($state && empty($get('customer_name'))) {
                                        $user = User::find($state);
                                        if ($user) {
                                            $set('customer_name', $user->name);
                                        }
                                    }
                                }),

                            TextInput::make('customer_name')
                                ->label('Nama Pemesan / Pengantin')
                                ->placeholder('Contoh: Rangga & Cinta')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('customer_whatsapp')
                                ->label('Nomor WhatsApp Aktif')
                                ->placeholder('Contoh: 081234567890')
                                ->tel()
                                ->required()
                                ->maxLength(50)
                                ->helperText('Digunakan untuk konfirmasi pesanan dan pengiriman tautan undangan.'),
                        ]),
                    ]),

                Section::make('Pilihan Template & Paket Layanan')
                    ->description('Tentukan cetak biru desain dan paket fitur yang diinginkan pemesan.')
                    ->icon('heroicon-o-paint-brush')
                    ->schema([
                        Grid::make(3)->schema([
                            Select::make('template_id')
                                ->label('Master Template Desain')
                                ->relationship('template', 'name')
                                ->searchable()
                                ->preload()
                                ->required()
                                ->helperText('Template dasar yang akan digandakan ke salinan kerja.'),

                            Select::make('package_id')
                                ->label('Paket Layanan')
                                ->relationship('package', 'name')
                                ->searchable()
                                ->preload()
                                ->required()
                                ->live()
                                ->afterStateUpdated(function ($state, callable $set) {
                                    $package = Package::find($state);
                                    if ($package) {
                                        $set('total_amount', $package->price);
                                    }
                                })
                                ->helperText('Total biaya akan otomatis terisi sesuai harga paket.'),

                            TextInput::make('total_amount')
                                ->label('Total Biaya Pesanan')
                                ->numeric()
                                ->prefix('Rp')
                                ->required()
                                ->helperText('Dapat disesuaikan jika ada diskon atau biaya tambahan.'),
                        ]),
                    ]),

                Section::make('Status Pembayaran & Pengerjaan')
                    ->description('Kelola progres verifikasi dana dan status pengerjaan tim desain.')
                    ->icon('heroicon-o-check-badge')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('payment_status')
                                ->label('Status Pembayaran')
                                ->options(collect(PaymentStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()]))
                                ->default(PaymentStatus::Unpaid->value)
                                ->required()
                                ->helperText('Ubah ke "Lunas (Paid)" jika dana sudah masuk ke rekening.'),

                            Select::make('order_status')
                                ->label('Status Pengerjaan')
                                ->options(collect(OrderStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()]))
                                ->default(OrderStatus::PendingPayment->value)
                                ->required(),
                        ]),

                        Textarea::make('notes')
                            ->label('Catatan Khusus Pesanan')
                            ->placeholder('Tambahkan catatan seperti request font, preferensi warna, atau batas tanggal pengerjaan...')
                            ->rows(3)
                            ->nullable(),
                    ]),
            ]);
    }
}
