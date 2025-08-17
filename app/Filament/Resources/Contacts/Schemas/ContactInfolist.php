<?php

namespace App\Filament\Resources\Contacts\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Contact Details')
                    ->schema([
                        TextEntry::make('name')->label('Full Name'),
                        TextEntry::make('email')->label('Email Address')->copyable(),
                        TextEntry::make('company')->label('Company')->default('N/A'),
                        TextEntry::make('subject')->label('Subject'),
                    ])
                    ->columns(2),

                Section::make('Message')
                    ->schema([
                        TextEntry::make('message')
                            ->label(false) // no label, just show content
                            ->markdown(),  // supports line breaks
                    ]),

                Section::make('Meta')
                    ->schema([
                        TextEntry::make('created_at')->label('Received At')->dateTime(),
                        TextEntry::make('updated_at')->label('Last Updated')->since(),
                    ])
                    ->columns(2),
            ]);

    }
}
