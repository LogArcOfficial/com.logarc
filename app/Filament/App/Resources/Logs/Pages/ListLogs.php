<?php

namespace App\Filament\App\Resources\Logs\Pages;

use App\Filament\App\Resources\Logs\LogResource;
use App\Models\Log;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListLogs extends ListRecords
{
    protected static string $resource = LogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('clear')
                ->label('Clear Logs')
                ->icon('heroicon-o-trash')
                ->color('danger')
                ->requiresConfirmation()
                ->action(function () {
                    $project = Filament::getTenant();
                    Log::where('project_id', $project->id)->delete();
                    Notification::make()
                        ->success()
                        ->title('Logs Cleared')
                        ->body('All logs have been cleared successfully.')
                        ->send();
                })->hidden(function () {
                    $project = Filament::getTenant();
                    return (!Log::where('project_id', $project->id)->exists()) || hasAccess();
                }),
        ];
    }
}
