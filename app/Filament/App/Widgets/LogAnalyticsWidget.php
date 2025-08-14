<?php

namespace App\Filament\App\Widgets;

use App\Models\Log;
use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class LogAnalyticsWidget extends StatsOverviewWidget
{
    protected int|array|null $columns = 4;

    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $project = Filament::getTenant();
        $log = Log::where('project_id', $project->id);
        // Total logs
        $totalLogs = $log->clone()->count();

        // Logs by level
        $levels = $log->clone()->select('level', DB::raw('count(*) as total'))
            ->groupBy('level')
            ->pluck('total', 'level');

        // Logs by environment
        $envs = $log->clone()->select('app_env', DB::raw('count(*) as total'))
            ->groupBy('app_env')
            ->pluck('total', 'app_env');

        // Last 24h logs
        $last24h = $log->clone()->where('created_at', '>=', now()->subDay())->count();

        return [
            Stat::make('local', $envs['local'] ?? 0)
                ->label('Total Local Logs')
                ->description('Logs from local environment')
                ->icon('heroicon-o-computer-desktop')
                ->color('gray'),

            Stat::make('local', $envs['staging'] ?? 0)
                ->label('Total Staging Logs')
                ->description('Logs from staging environment')
                ->icon('heroicon-o-computer-desktop')
                ->color('gray'),

            Stat::make('production', $envs['production'] ?? 0)
                ->label('Total Production Logs')
                ->description('Logs from production')
                ->icon('heroicon-o-server')
                ->color('danger'),

            Stat::make('log', $totalLogs)
                ->label('Total Logs')
                ->description('All log entries')
                ->icon('heroicon-o-archive-box')
                ->color('primary'),

            Stat::make('logs_last_24h', $last24h)
                ->label('Logs in Last 24h')
                ->description('Logs in last 24 hours')
                ->icon('heroicon-o-clock')
                ->color('success'),

            Stat::make('errors', $levels['error'] ?? 0)
                ->label('Total Errors')
                ->description('Total error logs')
                ->icon('heroicon-o-exclamation-circle')
                ->color('danger'),

            Stat::make('warnings', $levels['warning'] ?? 0)
                ->label('Total Warnings')
                ->description('Total warning logs')
                ->icon('heroicon-o-exclamation-triangle')
                ->color('warning'),

            Stat::make('info', $levels['info'] ?? 0)
                ->label('Total Info Logs')
                ->description('Total info logs')
                ->icon('heroicon-o-information-circle')
                ->color('info'),
        ];
    }
}
