<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_number')
                    ->label('No. Pesanan')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold'),
                TextColumn::make('customer_name')
                    ->label('Nama Klien')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer_whatsapp')
                    ->label('WhatsApp')
                    ->searchable(),
                TextColumn::make('template.name')
                    ->label('Template')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('package.name')
                    ->label('Paket')
                    ->badge(),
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
                    ->label('Status Kerja')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof OrderStatus ? $state->label() : OrderStatus::tryFrom($state)?->label() ?? $state)
                    ->color(fn ($state) => ($state instanceof OrderStatus ? $state : OrderStatus::tryFrom($state))?->color() ?? 'gray'),
                TextColumn::make('invitation.slug')
                    ->label('Salinan Kerja')
                    ->placeholder('Belum Dibuat')
                    ->badge()
                    ->color('success'),
            ])
            ->filters([
                SelectFilter::make('payment_status')
                    ->label('Filter Pembayaran')
                    ->options(collect(PaymentStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])),
                SelectFilter::make('order_status')
                    ->label('Filter Status Kerja')
                    ->options(collect(OrderStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])),
            ])
            ->recordActions([
                Action::make('verifyPayment')
                    ->label('Verifikasi Bayar')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->visible(fn (Order $record) => $record->payment_status !== PaymentStatus::Paid)
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Pembayaran Manual')
                    ->modalDescription('Apakah Anda yakin mutasi dana untuk pesanan ini telah diterima?')
                    ->action(function (Order $record) {
                        $record->verifyPayment(auth()->user());
                        Notification::make()
                            ->title('Pembayaran Terverifikasi')
                            ->body('Status pesanan telah diubah menjadi Paid.')
                            ->success()
                            ->send();
                    }),

                Action::make('createWorkingCopy')
                    ->label('Buat Salinan Desain')
                    ->icon(Heroicon::OutlinedDocumentDuplicate)
                    ->color('primary')
                    ->visible(fn (Order $record) => ! $record->invitation()->exists())
                    ->requiresConfirmation()
                    ->modalHeading('Gandakan Master Template')
                    ->modalDescription('Sistem akan membuat salinan kerja desain dari master template khusus untuk pesanan ini.')
                    ->action(function (Order $record) {
                        $invitation = $record->createWorkingCopyInvitation();
                        Notification::make()
                            ->title('Salinan Kerja Dibuat')
                            ->body('Undangan siap diedit di editor visual. Slug: ' . $invitation->slug)
                            ->success()
                            ->send();
                    }),

                Action::make('openEditor')
                    ->label('Buka Editor Desain')
                    ->icon(Heroicon::OutlinedPaintBrush)
                    ->color('warning')
                    ->visible(fn (Order $record) => $record->invitation()->exists())
                    ->url(fn (Order $record) => route('admin.editor', $record->invitation))
                    ->openUrlInNewTab(),

                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
