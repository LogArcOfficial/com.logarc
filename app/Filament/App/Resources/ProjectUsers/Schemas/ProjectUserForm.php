<?php

namespace App\Filament\App\Resources\ProjectUsers\Schemas;

use Filament\Facades\Filament;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class ProjectUserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('project_id')
                    ->default(Filament::getTenant()->id)
                    ->required(),
                Select::make('user_id')
                    ->label('User')
                    ->helperText('Be careful when adding users to a project, as they will have access to all data within it.')
                    ->hint('Select a user to add to the project')
                    ->relationship(
                        name: 'user',
                        titleAttribute: 'email',
                        modifyQueryUsing: function ($query, $get) {
                            $projectId = $get('project_id') ?? $this->record->id ?? null;

                            if ($projectId) {
                                $query->whereDoesntHave('projects', function ($q) use ($projectId) {
                                    $q->where('projects.id', $projectId);
                                });
                            }
                        }
                    )
                    ->searchable()
                    ->required(),
                Select::make('role')
                    ->options([
                        'manager' => 'Manager - Can manage project settings and users',
                        'viewer' => 'Viewer - Can view project logs',
                    ])
                    ->searchable()
                    ->preload()
                    ->required()
            ]);
    }
}
