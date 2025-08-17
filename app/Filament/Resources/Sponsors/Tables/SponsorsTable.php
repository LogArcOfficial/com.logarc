<?php

namespace App\Filament\Resources\Sponsors\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SponsorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('logo')
                    ->label('Logo')
                    ->collection('logo')
                    ->circular()
                    ->tooltip(fn ($record) => $record->name),
                TextColumn::make('name')
                    ->label('Organization')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record) => str($record->description)->limit(40)) // preview text
                    ->icon('heroicon-o-building-office'),

                TextColumn::make('tier')
                    ->label('Tier')
                    ->sortable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'community' => 'success',
                        'featured' => 'warning',
                        'premium' => 'danger',
                        default => 'gray',
                    })
                    ->searchable(),

                TextColumn::make('url')
                    ->label('Website')
                    ->url(fn ($record) => $record->url, true) // clickable
                    ->icon('heroicon-o-link')
                    ->copyable()
                    ->limit(30)
                    ->tooltip(fn ($record) => $record->url),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->since() // shows "2 hours ago"
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at','desc')
            ->filters([
                SelectFilter::make('tier')
                    ->options([
                        'community' => 'Community',
                        'featured' => 'Featured',
                        'premium' => 'Premium',
                    ])
                    ->label('Filter by Tier'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);

    }
}
