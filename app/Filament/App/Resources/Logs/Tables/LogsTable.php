<?php

namespace App\Filament\App\Resources\Logs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('log_timestamp')
                    ->label('Timestamp')
                    ->dateTime('Y-m-d H:i:s')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('app_env')
                    ->label('Environment')
                    ->badge()
                    ->colors([
                        'primary' => 'production',
                        'warning' => 'staging',
                        'danger' => 'testing',
                        'success' => 'local',
                        'secondary' => 'development',
                    ])
                    ->sortable()
                    ->searchable(),

                TextColumn::make('level')
                    ->label('Level')
                    ->badge()
                    ->colors([
                        'primary' => 'info',
                        'warning' => 'yellow',
                        'danger' => 'red',
                        'success' => 'green',
                        'secondary' => 'gray',
                    ])
                    ->sortable()
                    ->searchable(),

                TextColumn::make('class_name')
                    ->label('Class')
                    ->limit(40)
                    ->tooltip(fn ($record) => $record->class_name)
                    ->sortable()
                    ->searchable(),

                TextColumn::make('method_name')
                    ->label('Method')
                    ->limit(30)
                    ->tooltip(fn ($record) => $record->method_name)
                    ->sortable()
                    ->searchable(),

                TextColumn::make('line_number')
                    ->label('Line')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('message')
                    ->label('Message')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->message)
                    ->searchable(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                //
            ])
            ->poll(10)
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
