<?php

namespace App\Filament\App\Pages;

use App\Models\Project;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Tenancy\RegisterTenant;
use Filament\Schemas\Schema;

class RegisterProject extends RegisterTenant
{
    public static function getLabel(): string
    {
        return 'Register Project';
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Project Name')
                ->required()
                ->maxLength(255)
                ->unique('projects', 'name', ignorable: fn($record) => $record?->id)
                ->placeholder('Enter the name of your project'),
        ]);
    }

    protected function handleRegistration(array $data): Project
    {
        $project = Project::create([
            'name' => $data['name'],
            'uuid' => uuid_create()
        ]);
        $project->users()->attach(auth()->user(), [
            'role' => 'owner',
        ]);

        return $project;
    }
}
