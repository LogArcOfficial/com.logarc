<?php

use Filament\Facades\Filament;

if (!function_exists('hasAccess')) {
    function hasAccess(): bool
    {
        $user = auth()->user();
        $project = Filament::getTenant();

        if (!$user || !$project) {
            return false;
        }

        return $project->projectUsers()
            ->where('user_id', $user->id)
            ->whereIn('role', ['owner', 'manager'])
            ->exists();
    }
}
