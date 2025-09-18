<?php

namespace App\Enums\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

enum AppEnvEnum: string implements HasLabel, HasColor, HasIcon
{
    case Local = 'local';
    case Development = 'development';
    case Staging = 'staging';
    case Production = 'production';

    public static function toArray(): array
    {
        return array_column(self::cases(), 'name', 'value');
    }

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::Local => 'Local',
            self::Development => 'Development',
            self::Staging => 'Staging',
            self::Production => 'Production',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Production => 'danger',
            self::Staging => 'warning',
            self::Development => 'primary',
            self::Local => 'success',
        };
    }

    public function getIcon(): string|BackedEnum|null
    {
        return match ($this) {
            self::Production => Heroicon::OutlinedServer,
            self::Staging => Heroicon::OutlinedBeaker,
            self::Development => Heroicon::OutlinedCodeBracket,
            self::Local => Heroicon::OutlinedComputerDesktop,
        };
    }
}
