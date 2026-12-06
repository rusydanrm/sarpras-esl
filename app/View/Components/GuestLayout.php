<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    public bool $showHeaderLogo;
    public ?string $title;

    public function __construct(bool $showHeaderLogo = true, ?string $title = null)
    {
        $this->showHeaderLogo = $showHeaderLogo;
        $this->title = $title;
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.guest');
    }
}
