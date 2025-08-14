<?php

namespace App\Filament\App\Widgets;

use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProjectKeyWidget extends StatsOverviewWidget
{
    protected int | array | null $columns = 1;

    protected function getStats(): array
    {
        $projectKey = Filament::getTenant()->uuid;

        return [
            Stat::make('Key', view('filament.widgets.copyable-key', [
                'key' => $projectKey,
            ]))
                ->icon('heroicon-o-key')
                ->description('This is the unique key for your project. Click the button to copy it.'),
        ];
    }

    public static function canView(): bool
    {
        return hasAccess();
    }
}
