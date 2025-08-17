<?php

namespace App\View\Components\Sponsor;

use App\Models\Sponsor;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SponsorCard extends Component
{
    public string $color;
    /**
     * Create a new component instance.
     */
    public function __construct(public Sponsor $sponsor)
    {
        $this->color = match ($sponsor->tier) {
            'community' => 'green',
            'featured' => 'blue',
            'premium' => 'purple',
            default => 'red',
        };
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.sponsor.sponsor-card');
    }
}
