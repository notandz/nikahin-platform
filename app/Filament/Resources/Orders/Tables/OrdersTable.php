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
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_number')
                    ->label('No. Pesanan')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold')
                    ->icon(Heroicon::OutlinedDocumentText),

                TextColumn::make('customer_name')
                    ->label('Nama Klien')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Order $record) => $record->customer_whatsapp ?: '-'),

                TextColumn::make('template.name')
                    ->label('Template')
                    ->badge()
                    ->color('gray')
                    ->icon(Heroicon::OutlinedPaintBrush),

                TextColumn::make('package.name')
                    ->label('Paket')
                    ->badge()
                    ->color('primary'),

                TextColumn::make('total_amount')
                    ->label('Total Biaya')
                    ->money('IDR')
                    ->sortable()
                    ->weight('semibold'),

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
                    ->placeholder('Belum Ada')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'gray')
                    ->url(fn (Order $record) => $record->invitation ? url('/u/' . $record->invitation->slug) : null)
                    ->openUrlInNewTab(),

                TextColumn::make('created_at')
                    ->label('Tanggal Order')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('payment_status')
                    ->label('Status Pembayaran')
                    ->options(collect(PaymentStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])),
                SelectFilter::make('order_status')
                    ->label('Status Pengerjaan')
                    ->options(collect(OrderStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])),
            ])
            ->recordActions([
                Action::make('verifyPayment')
                    ->label('Verifikasi')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->visible(fn (Order $record) => $record->payment_status !== PaymentStatus::Paid)
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Pembayaran Pesanan')
                    ->modalDescription(fn (Order $record) => "Apakah Anda yakin pembayaran sebesar Rp " . number_format($record->total_amount, 0, ',', '.') . " untuk {$record->customer_name} telah masuk ke rekening?")
                    ->action(function (Order $record) {
                        $record->verifyPayment(auth()->user());
                        Notification::make()
                            ->title('Pembayaran Terverifikasi')
                            ->body('Status pesanan berhasil diubah menjadi Paid (Lunas).')
                            ->success()
                            ->send();
                    }),

                Action::make('createWorkingCopy')
                    ->label('Buat Salinan')
                    ->icon(Heroicon::OutlinedDocumentDuplicate)
                    ->color('primary')
                    ->visible(fn (Order $record) => ! $record->invitation()->exists())
                    ->requiresConfirmation()
                    ->modalHeading('Gandakan Master Template')
                    ->modalDescription('Sistem akan membuat salinan kerja desain terpisah khusus untuk pesanan ini.')
                    ->action(function (Order $record) {
                        $invitation = $record->createWorkingCopyInvitation();
                        Notification::make()
                            ->title('Salinan Kerja Dibuat')
                            ->body('Undangan siap diedit di editor visual. Slug: ' . $invitation->slug)
                            ->success()
                            ->send();
                    }),

                Action::make('openEditor')
                    ->label('Editor Visual')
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
