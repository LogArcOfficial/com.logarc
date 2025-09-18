<?php

namespace App\Models;

use App\Enums\Enums\AppEnvEnum;
use App\Enums\Enums\LevelEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Log extends Model
{

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

protected function casts(): array
    {
        return [
            'data' => 'array',
            'user' => 'array',
            'log_timestamp' => 'datetime',
            'level' => LevelEnum::class,
            'app_env' => AppEnvEnum::class
        ];
    }
}
