<?php

namespace App\Filament\App\Resources\ProjectUsers\Pages;

use App\Filament\App\Resources\ProjectUsers\ProjectUserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProjectUser extends CreateRecord
{
    protected static string $resource = ProjectUserResource::class;
}
