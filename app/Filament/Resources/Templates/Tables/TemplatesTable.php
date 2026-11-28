<?php

namespace App\Filament\Resources\Templates\Tables;

use App\Models\Template;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TemplatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                ImageColumn::make('thumbnail_url')
                    ->label('Sampul')
                    ->circular()
                    ->defaultImageUrl('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=150&q=80'),

                TextColumn::make('name')
                    ->label('Nama Template')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (Template $record) => '/demo/' . $record->slug),

                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('orders_count')
                    ->label('Dipakai Klien')
                    ->counts('orders')
                    ->suffix(' kali')
                    ->alignCenter()
                    ->badge()
                    ->color('info'),

                IconColumn::make('is_active')
                    ->label('Status Aktif')
                    ->boolean()
                    ->alignCenter(),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->color('gray'),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Filter Kategori')
                    ->options([
                        'Modern' => 'Modern Minimalis',
                        'Tradisional' => 'Adat / Tradisional',
                        'Islami' => 'Nuansa Islami',
                        'Floral' => 'Floral & Botanical',
                        'Rustic' => 'Rustic / Vintage',
                        'Luxury' => 'Luxury & Elegant',
                    ]),
            ])
            ->recordActions([
                Action::make('preview')
                    ->label('Lihat Demo')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('info')
                    ->url(fn (Template $record) => url('/demo/' . $record->slug))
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
