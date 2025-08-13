<?php

namespace App\Filament\App\Resources\Logs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class LogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('log_timestamp'),
                TextEntry::make('app_env'),
                TextEntry::make('level'),
                TextEntry::make('class_name'),
                TextEntry::make('method_name'),
                TextEntry::make('line_number')
                    ->numeric(),
                TextEntry::make('project_id')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
