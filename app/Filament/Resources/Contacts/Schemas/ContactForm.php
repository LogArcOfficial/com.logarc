<?php

namespace App\Filament\Resources\Contacts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2) // two-column layout
            ->components([
                TextInput::make('name')
                    ->label('Full Name')
                    ->placeholder('John Doe')
                    ->required()
                    ->columnSpan(1),

                TextInput::make('email')
                    ->label('Email Address')
                    ->email()
                    ->placeholder('john@example.com')
                    ->required()
                    ->columnSpan(1),

                TextInput::make('company')
                    ->label('Company')
                    ->placeholder('Acme Inc.')
                    ->columnSpan(1),

                TextInput::make('subject')
                    ->label('Subject')
                    ->placeholder('Regarding partnership...')
                    ->required()
                    ->columnSpan(1),

                Textarea::make('message')
                    ->label('Message')
                    ->placeholder('Write your message here...')
                    ->rows(6)
                    ->autosize()
                    ->required()
                    ->columnSpanFull(),
            ]);

    }
}
