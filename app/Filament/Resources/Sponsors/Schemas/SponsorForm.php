<?php

namespace App\Filament\Resources\Sponsors\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SponsorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2) // split form into 2 columns
            ->components([
                SpatieMediaLibraryFileUpload::make('logo')
                    ->collection('logo')
                    ->label('Company Logo')
                    ->image()
                    ->imageEditor() // allows cropping/resizing
                    ->imageResizeMode('contain')
                    ->maxSize(2048)
                    ->columnSpanFull()
                    ->helperText('Upload a square image (max 2MB) for best results.'),

                TextInput::make('name')
                    ->label('Organization Name')
                    ->placeholder('e.g. OpenAI')
                    ->required()
                    ->minLength(3)
                    ->maxLength(100)
                    ->columnSpan(1),

                TextInput::make('url')
                    ->label('Website URL')
                    ->placeholder('https://example.com')
                    ->url()
                    ->required()
                    ->suffixIcon('heroicon-o-link')
                    ->columnSpan(1),

                Select::make('tier')
                    ->label('Membership Tier')
                    ->options([
                        'community' => '🌱 Community',
                        'featured' => '⭐ Featured',
                        'premium' => '💎 Premium',
                    ])
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false) // nicer UI
                    ->columnSpan(1)
                    ->helperText('Choose the visibility & benefits for this organization.'),

                Textarea::make('description')
                    ->label('Description')
                    ->placeholder('Write a short description about the organization...')
                    ->rows(4)
                    ->autosize()
                    ->maxLength(500)
                    ->columnSpanFull(),
            ]);

    }
}
