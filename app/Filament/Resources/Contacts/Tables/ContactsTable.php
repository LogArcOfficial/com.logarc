<?php

namespace App\Filament\Resources\Contacts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Name')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->sortable()
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-o-envelope'),

                TextColumn::make('company')
                    ->label('Company')
                    ->toggleable(),

                TextColumn::make('subject')
                    ->label('Subject')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->subject)
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Received At')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('subject')
                    ->label('Subject')
                    ->options([
                        'general' => 'General Inquiry',
                        'support' => 'Technical Support',
                        'integration' => 'Integration Help',
                        'sponsorship' => 'Sponsorship Opportunity',
                        'partnership' => 'Partnership Inquiry',
                        'feedback' => 'Feedback & Suggestions',
                        'other' => 'Other',
                    ])
                    ->placeholder('All subjects')
                    ->multiple()
                    ->searchable(),
                    
                Filter::make('recent')
                    ->label('Received in last 7 days')
                    ->query(fn ($query) => $query->where('created_at', '>=', now()->subDays(7))),
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);

    }
}
