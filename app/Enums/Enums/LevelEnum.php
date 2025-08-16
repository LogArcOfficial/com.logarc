<?php

namespace App\Enums\Enums;

enum LevelEnum: string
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
}
