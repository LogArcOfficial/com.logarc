<?php

namespace App\Filament\App\Resources\Logs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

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
                    ->searchable()
                    ->description(fn ($record) => 'Logged at')
                    ->weight('medium'),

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
                    ->searchable()
                    ->icon(fn (string $state): string => match ($state) {
                        'production' => 'heroicon-o-server',
                        'staging' => 'heroicon-o-beaker',
                        'testing' => 'heroicon-o-bug-ant',
                        'local' => 'heroicon-o-computer-desktop',
                        'development' => 'heroicon-o-code-bracket',
                        default => 'heroicon-o-question-mark-circle',
                    }),

                TextColumn::make('level')
                    ->label('LevelEnum')
                    ->badge()
                    ->colors([
                        'info' => 'info',
                        'warning' => 'warning',
                        'error' => 'danger',
                        'debug' => 'gray',
                        'critical' => 'danger',
                        'alert' => 'danger',
                        'emergency' => 'danger',
                        'notice' => 'success',
                    ])
                    ->icons([
                        'info' => 'heroicon-o-information-circle',
                        'warning' => 'heroicon-o-exclamation-triangle',
                        'error' => 'heroicon-o-x-circle',
                        'debug' => 'heroicon-o-code-bracket',
                        'critical' => 'heroicon-o-bolt',
                        'alert' => 'heroicon-o-bell-alert',
                        'emergency' => 'heroicon-o-fire',
                        'notice' => 'heroicon-o-bell',
                    ])
                    ->sortable()
                    ->searchable(),

                TextColumn::make('class_name')
                    ->label('Class')
                    ->limit(40)
                    ->tooltip(fn ($record) => $record->class_name)
                    ->sortable()
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Class name copied')
                    ->copyMessageDuration(1500),

                TextColumn::make('method_name')
                    ->label('Method')
                    ->limit(30)
                    ->tooltip(fn ($record) => $record->method_name)
                    ->sortable()
                    ->searchable()
                    ->copyable(),

                TextColumn::make('line_number')
                    ->label('Line')
                    ->numeric()
                    ->sortable()
                    ->color('primary')
                    ->weight('bold'),

                TextColumn::make('message')
                    ->label('Message')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->message)
                    ->searchable()
                    ->wrap(),
            ])
            ->defaultSort('log_timestamp', 'desc')
            ->filters([
                SelectFilter::make('app_env')
                    ->label('Environment')
                    ->options([
                        'production' => 'Production',
                        'staging' => 'Staging',
                        'testing' => 'Testing',
                        'local' => 'Local',
                        'development' => 'Development',
                    ])
                    ->multiple()
                    ->searchable(),

                SelectFilter::make('level')
                    ->label('Log LevelEnum')
                    ->options([
                        'info' => 'Info',
                        'warning' => 'Warning',
                        'error' => 'Error',
                        'debug' => 'Debug',
                        'critical' => 'Critical',
                        'alert' => 'Alert',
                        'emergency' => 'Emergency',
                        'notice' => 'Notice',
                    ])
                    ->multiple()
                    ->searchable(),

                Filter::make('recent_logs')
                    ->label('Recent Logs')
                    ->query(fn (Builder $query): Builder => $query->where('log_timestamp', '>=', now()->subDay()))
                    ->indicator('Last 24 hours'),

                Filter::make('error_logs')
                    ->label('Error Logs Only')
                    ->query(fn (Builder $query): Builder => $query->whereIn('level', ['error', 'critical', 'alert', 'emergency']))
                    ->indicator('Error Logs'),
            ])
            ->poll(10)
            ->recordActions([
                ViewAction::make()
                    ->icon('heroicon-o-eye')
                    ->color('primary'),
                DeleteAction::make()
                    ->icon('heroicon-o-trash')
                    ->color('danger'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->icon('heroicon-o-trash')
                        ->label('Delete Selected'),
                ])->label('Bulk Actions'),
            ])
            ->striped()
            ->deferLoading()
            ->persistFiltersInSession()
            ->persistSearchInSession();
    }
}
