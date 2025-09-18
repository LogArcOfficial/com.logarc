<?php

namespace App\Enums\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

enum LevelEnum: string implements HasLabel, HasColor, HasIcon
{
    case Debug = 'debug';
    case Info = 'info';
    case Notice = 'notice';
    case Warning = 'warning';
    case Error = 'error';
    case Critical = 'critical';
    case Alert = 'alert';
    case Emergency = 'emergency';

    public static function toArray(): array
    {
        return array_column(self::cases(), 'name', 'value');
    }

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::Debug => 'Debug',
            self::Info => 'Info',
            self::Notice => 'Notice',
            self::Warning => 'Warning',
            self::Error => 'Error',
            self::Critical => 'Critical',
            self::Alert => 'Alert',
            self::Emergency => 'Emergency',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Debug => 'gray',
            self::Info => 'info',
            self::Notice => 'success',
            self::Warning => 'warning',
            self::Error, self::Critical, self::Alert, self::Emergency => 'danger',
        };
    }

    public function getIcon(): string|BackedEnum|null
    {
        return match ($this) {
            self::Debug => Heroicon::OutlinedCodeBracket,
            self::Info => Heroicon::OutlinedInformationCircle,
            self::Notice => Heroicon::OutlinedBell,
            self::Warning => Heroicon::OutlinedExclamationTriangle,
            self::Error => Heroicon::OutlinedXCircle,
            self::Critical => Heroicon::OutlinedBolt,
            self::Alert => Heroicon::OutlinedBellAlert,
            self::Emergency => Heroicon::OutlinedFire,
        };
    }
}
