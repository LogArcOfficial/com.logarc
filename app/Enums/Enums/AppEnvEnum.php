<?php

namespace App\Enums\Enums;

enum AppEnvEnum: string
{
    case Local = 'local';
    case Development = 'development';
    case Staging = 'staging';
    case Production = 'production';

    public static function toArray(): array
    {
        return array_column(self::cases(), 'name', 'value');
    }
}
