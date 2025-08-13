<?php

namespace App\Filament\App\Resources\ProjectUsers;

use App\Filament\App\Resources\ProjectUsers\Pages\CreateProjectUser;
use App\Filament\App\Resources\ProjectUsers\Pages\ListProjectUsers;
use App\Filament\App\Resources\ProjectUsers\Schemas\ProjectUserForm;
use App\Filament\App\Resources\ProjectUsers\Tables\ProjectUsersTable;
use App\Models\ProjectUser;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ProjectUserResource extends Resource
{
    protected static ?string $model = ProjectUser::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::Cog8Tooth;

    protected static ?string $label = 'User';

    protected static ?string $slug = 'users';

    public static function form(Schema $schema): Schema
    {
        return ProjectUserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProjectUsersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProjectUsers::route('/'),
            'create' => CreateProjectUser::route('/create'),
        ];
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canViewAny(): bool
    {
        return hasAccess();
    }

    public static function canDeleteAny(): bool
    {
        return hasAccess();
    }
}
