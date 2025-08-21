<?php

namespace App\View\Components\Sponsor\Landing;

use App\Models\Sponsor;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Community extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public Sponsor $sponsor)
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.sponsor.landing.community');
    }
}
