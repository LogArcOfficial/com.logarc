<?php

namespace App\Filament\App\Resources\Logs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Log Overview')
                    ->description('Core details about this log entry')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        TextEntry::make('log_timestamp')
                            ->label('Timestamp')
                            ->dateTime('Y-m-d H:i:s')
                            ->weight('medium')
                            ->color('primary')
                            ->icon('heroicon-o-clock')
                            ->columnSpanFull(),

                        TextEntry::make('app_env')
                            ->label('Environment')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'production' => 'danger',
                                'staging' => 'warning',
                                'testing' => 'info',
                                'local' => 'success',
                                'development' => 'primary',
                                default => 'gray',
                            })
                            ->icon(fn (string $state): string => match ($state) {
                                'production' => 'heroicon-o-server',
                                'staging' => 'heroicon-o-beaker',
                                'testing' => 'heroicon-o-bug-ant',
                                'local' => 'heroicon-o-computer-desktop',
                                'development' => 'heroicon-o-code-bracket',
                                default => 'heroicon-o-question-mark-circle',
                            }),

                        TextEntry::make('level')
                            ->label('Log LevelEnum')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'info' => 'info',
                                'warning' => 'warning',
                                'error', 'critical', 'alert', 'emergency' => 'danger',
                                'notice' => 'success',
                                default => 'gray',
                            })
                            ->icon(fn (string $state): string => match ($state) {
                                'info' => 'heroicon-o-information-circle',
                                'warning' => 'heroicon-o-exclamation-triangle',
                                'error' => 'heroicon-o-x-circle',
                                'debug' => 'heroicon-o-code-bracket',
                                'critical' => 'heroicon-o-bolt',
                                'alert' => 'heroicon-o-bell-alert',
                                'emergency' => 'heroicon-o-fire',
                                'notice' => 'heroicon-o-bell',
                                default => 'heroicon-o-question-mark-circle',
                            }),
                    ])
                    ->columns(3)
                    ->collapsible(),
                Section::make('Payload')
                    ->description('Extra data attached to this log')
                    ->icon('heroicon-o-code-bracket')
                    ->schema([
                        ViewEntry::make('data')
                            ->label('Data')
                            ->view('filament.infolists.json-viewer', ['type' => 'data'])
                            ->columnSpanFull(),

                        ViewEntry::make('user')
                            ->label('User Info')
                            ->view('filament.infolists.json-viewer',['type'=>'user'])
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),
                Section::make('Message')
                    ->description('The log message content')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->schema([
                        TextEntry::make('message')
                            ->label('Log Message')
                            ->copyable()
                            ->columnSpanFull()
                            ->color('gray')
                            ->extraAttributes(['class' => 'bg-gray-50 p-3 rounded-md text-sm font-mono whitespace-pre-wrap']),
                    ])
                    ->collapsible(),

                Section::make('Code Location')
                    ->description('Where in the code this log originated')
                    ->icon('heroicon-o-cpu-chip')
                    ->schema([
                        TextEntry::make('class_name')
                            ->label('Class')
                            ->copyable()
                            ->extraAttributes(['class' => 'font-mono text-primary'])
                            ->icon('heroicon-o-cube'),

                        TextEntry::make('method_name')
                            ->label('Method')
                            ->copyable()
                            ->extraAttributes(['class' => 'font-mono'])
                            ->icon('heroicon-o-cog'),

                        TextEntry::make('line_number')
                            ->label('Line')
                            ->numeric()
                            ->color('primary')
                            ->weight('bold')
                            ->icon('heroicon-o-arrow-long-right'),
                    ])
                    ->columns(3)
                    ->collapsible(),


                Section::make('Timestamps')
                    ->icon('heroicon-o-calendar')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Created At')
                            ->dateTime('Y-m-d H:i:s')
                            ->icon('heroicon-o-calendar')
                            ->color('gray'),

                        TextEntry::make('updated_at')
                            ->label('Updated At')
                            ->dateTime('Y-m-d H:i:s')
                            ->icon('heroicon-o-arrow-path')
                            ->color('gray'),
                    ])
                    ->columns()
                    ->collapsible(),
            ]);
    }
}
