<?php

namespace App\Filament\Resources\Sponsors\Pages;

use App\Filament\Concerns\RedirectToIndex;
use App\Filament\Resources\Sponsors\SponsorResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSponsor extends CreateRecord
{
    use RedirectToIndex;

    protected static string $resource = SponsorResource::class;
}
