<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestOrdersWidget extends TableWidget
{
    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = '📋 Pesanan Terbaru & Status Kerja';

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Order::query()->with(['template', 'package', 'invitation'])->latest()->limit(8))
            ->columns([
                TextColumn::make('order_number')
                    ->label('No. Pesanan')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold')
                    ->icon(Heroicon::OutlinedDocumentText),

                TextColumn::make('customer_name')
                    ->label('Klien / Pengantin')
                    ->searchable()
                    ->weight('medium'),

                TextColumn::make('customer_whatsapp')
                    ->label('WhatsApp')
                    ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                    ->color('gray'),

                TextColumn::make('package.name')
                    ->label('Paket')
                    ->badge()
                    ->color('primary'),

                TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('IDR')
                    ->sortable(),

                TextColumn::make('payment_status')
                    ->label('Pembayaran')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof PaymentStatus ? $state->label() : PaymentStatus::tryFrom($state)?->label() ?? $state)
                    ->color(fn ($state) => ($state instanceof PaymentStatus ? $state : PaymentStatus::tryFrom($state))?->color() ?? 'gray'),

                TextColumn::make('order_status')
                    ->label('Status Pengerjaan')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof OrderStatus ? $state->label() : OrderStatus::tryFrom($state)?->label() ?? $state)
                    ->color(fn ($state) => ($state instanceof OrderStatus ? $state : OrderStatus::tryFrom($state))?->color() ?? 'gray'),

                TextColumn::make('created_at')
                    ->label('Dipesan')
                    ->since()
                    ->color('gray'),
            ])
            ->recordActions([
                Action::make('verifyPayment')
                    ->label('Verifikasi')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->button()
                    ->size('xs')
                    ->visible(fn (Order $record) => $record->payment_status !== PaymentStatus::Paid)
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Pembayaran Manual')
                    ->modalDescription('Apakah pembayaran untuk pesanan ini telah masuk ke rekening?')
                    ->action(function (Order $record) {
                        $record->verifyPayment(auth()->user());
                        Notification::make()
                            ->title('Pembayaran Terverifikasi')
                            ->body('Status pesanan telah diubah menjadi Lunas / Paid.')
                            ->success()
                            ->send();
                    }),

                Action::make('createCopy')
                    ->label('Buat Undangan')
                    ->icon(Heroicon::OutlinedSparkles)
                    ->color('warning')
                    ->button()
                    ->size('xs')
                    ->visible(fn (Order $record) => ! $record->invitation()->exists())
                    ->action(function (Order $record) {
                        $invitation = $record->createWorkingCopyInvitation();
                        Notification::make()
                            ->title('Undangan Dibuat')
                            ->body('Salinan kerja siap dikustomisasi: ' . $invitation->slug)
                            ->success()
                            ->send();
                    }),

                Action::make('openEditor')
                    ->label('Editor')
                    ->icon(Heroicon::OutlinedPaintBrush)
                    ->color('info')
                    ->button()
                    ->size('xs')
                    ->visible(fn (Order $record) => $record->invitation()->exists())
                    ->url(fn (Order $record) => route('admin.editor', $record->invitation))
                    ->openUrlInNewTab(),
            ])
            ->headerActions([
                Action::make('createOrder')
                    ->label('Tambah Pesanan')
                    ->icon(Heroicon::OutlinedPlus)
                    ->color('primary')
                    ->url(fn () => route('filament.admin.resources.orders.create')),
            ]);
    }
}
