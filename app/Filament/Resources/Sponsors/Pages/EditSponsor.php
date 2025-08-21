<?php

namespace App\Filament\Resources\Sponsors\Pages;

use App\Filament\Concerns\RedirectToIndex;
use App\Filament\Resources\Sponsors\SponsorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSponsor extends EditRecord
{
    use RedirectToIndex;

    protected static string $resource = SponsorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
