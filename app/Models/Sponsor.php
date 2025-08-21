<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Sponsor extends Model implements HasMedia
{
    use InteractsWithMedia;

    public function logo(): ?string
    {
        return $this->getMedia('logo')->count()
            ? $this->getMedia('logo')
                ->last()
                ->getFullUrl() : null;
    }
}
