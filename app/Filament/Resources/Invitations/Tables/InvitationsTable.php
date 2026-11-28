<?php

namespace App\Filament\Resources\Invitations\Tables;

use App\Models\Invitation;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class InvitationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('slug')
                    ->label('Tautan Undangan')
                    ->prefix('/u/')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->weight('bold')
                    ->color('primary')
                    ->icon(Heroicon::OutlinedLink)
                    ->url(fn (Invitation $record) => url('/u/' . $record->slug))
                    ->openUrlInNewTab(),

                TextColumn::make('title')
                    ->label('Judul Undangan')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Invitation $record) => $record->order ? ('Pesanan: ' . $record->order->order_number . ' (' . $record->order->customer_name . ')') : 'Tanpa pesanan'),

                TextColumn::make('versions_count')
                    ->label('Riwayat Revisi')
                    ->counts('versions')
                    ->suffix(' versi')
                    ->badge()
                    ->color('info')
                    ->alignCenter(),

                IconColumn::make('is_active')
                    ->label('Status Aktif')
                    ->boolean()
                    ->alignCenter(),

                TextColumn::make('published_at')
                    ->label('Diterbitkan')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->color('gray'),

                TextColumn::make('expires_at')
                    ->label('Kedaluwarsa')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->placeholder('Selamanya')
                    ->color('gray'),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status Aktif')
                    ->placeholder('Semua Status')
                    ->trueLabel('Hanya yang Aktif')
                    ->falseLabel('Hanya yang Nonaktif'),
            ])
            ->recordActions([
                Action::make('openEditor')
                    ->label('Editor Visual')
                    ->icon(Heroicon::OutlinedPaintBrush)
                    ->color('warning')
                    ->url(fn (Invitation $record) => route('admin.editor', $record))
                    ->openUrlInNewTab(),

                Action::make('openLive')
                    ->label('Buka Undangan')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('success')
                    ->url(fn (Invitation $record) => url('/u/' . $record->slug))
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
