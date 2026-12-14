<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /**
     * @param  string  $width  Tailwind max-width class shared by the page header and content, so both align.
     */
    public function __construct(public string $width = 'max-w-7xl') {}

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.app');
    }
}
