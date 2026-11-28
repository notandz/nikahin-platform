<?php

namespace App\Filament\Resources\Packages\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PackagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('price', 'asc')
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Paket')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('price')
                    ->label('Tarif Harga')
                    ->money('IDR')
                    ->sortable()
                    ->weight('semibold')
                    ->color('primary'),

                TextColumn::make('max_photos')
                    ->label('Maks Foto')
                    ->alignCenter()
                    ->suffix(' foto'),

                TextColumn::make('max_revisions')
                    ->label('Maks Revisi')
                    ->alignCenter()
                    ->suffix('x'),

                IconColumn::make('has_music')
                    ->label('Musik')
                    ->boolean()
                    ->alignCenter(),

                IconColumn::make('has_rsvp')
                    ->label('RSVP')
                    ->boolean()
                    ->alignCenter(),

                IconColumn::make('has_guestbook')
                    ->label('Ucapan')
                    ->boolean()
                    ->alignCenter(),

                IconColumn::make('is_active')
                    ->label('Status Aktif')
                    ->boolean()
                    ->alignCenter(),

                TextColumn::make('orders_count')
                    ->label('Total Order')
                    ->counts('orders')
                    ->suffix(' order')
                    ->badge()
                    ->color('info')
                    ->alignCenter(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
