<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1) // single column, full width
            ->components([
                Textarea::make('question')
                    ->label('Question')
                    ->placeholder('e.g. How do I reset my password?')
                    ->required()
                    ->rows(2)
                    ->autosize()
                    ->minLength(5)
                    ->maxLength(255)
                    ->columnSpanFull(),

                Textarea::make('answer')
                    ->label('Answer')
                    ->placeholder('Provide a clear and helpful answer...')
                    ->required()
                    ->rows(5)
                    ->autosize()
                    ->minLength(10)
                    ->maxLength(1000)
                    ->columnSpanFull(),
            ]);

    }
}
